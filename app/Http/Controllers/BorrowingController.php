<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\DueDateExtension;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BorrowingController extends Controller
{
    public function index(Request $request)
    {
        $borrowings = Borrowing::with(['book', 'member'])
            ->when($request->search, fn ($q, $search) => $q->where(function ($query) use ($search) {
                $query->where('borrower_name', 'like', "%{$search}%")
                    ->orWhere('borrower_email', 'like', "%{$search}%")
                    ->orWhereHas('book', fn ($bookQuery) => $bookQuery->where('title', 'like', "%{$search}%")->orWhere('author', 'like', "%{$search}%"));
            }))
            ->when($request->status === 'returned', fn ($q) => $q->whereNotNull('returned_at'))
            ->when($request->status === 'borrowed', fn ($q) => $q->whereNull('returned_at'))
            ->when($request->status === 'overdue', fn ($q) => $q->whereNull('returned_at')->whereDate('due_at', '<', today()))
            ->latest()->paginate(12)->withQueryString();

        return view('borrowings.index', compact('borrowings'));
    }

    public function create()
    {
        return view('borrowings.create', [
            'books' => Book::where('available_copies', '>', 0)->orderBy('title')->get(),
            'members' => Member::where('status', 'active')->orderBy('full_name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'book_id' => 'required|exists:books,id',
            'member_id' => 'required|exists:members,id',
            'quantity' => 'required|integer|min:1',
            'borrowed_at' => 'required|date',
            'due_at' => 'required|date|after_or_equal:borrowed_at',
        ]);

        DB::transaction(function () use ($data, $request): void {
            $member = Member::whereKey($data['member_id'])->where('status', 'active')->first();
            if (! $member) {
                throw ValidationException::withMessages([
                    'member_id' => 'The selected member does not exist or is inactive.',
                ]);
            }

            $book = Book::whereKey($data['book_id'])->lockForUpdate()->firstOrFail();
            if ($book->available_copies < $data['quantity']) {
                throw ValidationException::withMessages([
                    'quantity' => "Only {$book->available_copies} cop".($book->available_copies === 1 ? 'y' : 'ies').' available for this book.',
                ]);
            }

            Borrowing::create([
                'book_id' => $book->id,
                'member_id' => $member->id,
                'user_id' => $request->user()->id,
                'quantity' => $data['quantity'],
                'borrower_name' => $member->full_name,
                'borrower_email' => $member->email,
                'borrower_phone' => $member->phone,
                'borrowed_at' => $data['borrowed_at'],
                'due_at' => $data['due_at'],
            ]);
            $book->decrement('available_copies', $data['quantity']);
        });

        return redirect()->route('borrowings.index')->with('success', 'Book borrowed successfully.');
    }

    public function return(Borrowing $borrowing)
    {
        DB::transaction(function () use ($borrowing): void {
            $lockedBorrowing = Borrowing::whereKey($borrowing->id)->lockForUpdate()->firstOrFail();
            if ($lockedBorrowing->returned_at) {
                throw ValidationException::withMessages([
                    'borrowing' => 'This book has already been returned.',
                ]);
            }

            $book = Book::whereKey($lockedBorrowing->book_id)->lockForUpdate()->firstOrFail();
            $lockedBorrowing->update(['returned_at' => today()]);
            $book->increment('available_copies', $lockedBorrowing->quantity);
        });

        return back()->with('success', 'Book returned successfully.');
    }

    public function extendDueDate(Request $request, Borrowing $borrowing)
    {
        if ($borrowing->returned_at) {
            return back()->with('error', 'Returned transactions cannot be extended.');
        }

        $validated = $request->validate([
            'new_due_date' => 'required|date',
        ]);
        $newDueDate = Carbon::parse($validated['new_due_date']);
        if ($newDueDate->lessThanOrEqualTo($borrowing->due_at)) {
            return back()->withErrors(['new_due_date' => 'The new due date must be later than the current due date.'])->withInput();
        }

        DB::transaction(function () use ($borrowing, $newDueDate, $request): void {
            $originalDueDate = $borrowing->dueDateExtensions()->first()?->original_due_date ?? $borrowing->due_at;
            DueDateExtension::create([
                'borrowing_id' => $borrowing->id,
                'original_due_date' => $originalDueDate,
                'previous_due_date' => $borrowing->due_at,
                'new_due_date' => $newDueDate,
                'extended_by' => $request->user()->id,
                'extended_at' => now(),
            ]);
            $borrowing->update(['due_at' => $newDueDate]);
        });

        return back()->with('success', 'Due date extended successfully.');
    }
}
