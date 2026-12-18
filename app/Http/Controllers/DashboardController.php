<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Member;
use Illuminate\Support\Collection;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBooks = (int) Book::sum('total_copies');
        $availableBooks = (int) Book::sum('available_copies');
        $borrowedBooks = max(0, $totalBooks - $availableBooks);

        $recentTransactions = Borrowing::query()
            ->with('book')
            ->latest('borrowed_at')
            ->latest('id')
            ->limit(6)
            ->get();

        $mostBorrowedBooks = Book::query()
            ->withCount('borrowings')
            ->has('borrowings')
            ->orderByDesc('borrowings_count')
            ->orderBy('title')
            ->limit(6)
            ->get();

        return view('dashboard', [
            'totalBooks' => $totalBooks,
            'availableBooks' => $availableBooks,
            'borrowedBooks' => $borrowedBooks,
            'totalMembers' => Member::count(),
            'recentTransactions' => $recentTransactions,
            'mostBorrowedBooks' => $mostBorrowedBooks,
            'availabilityTotal' => max(1, $totalBooks),
            'dashboardNotifications' => $this->notifications(),
        ]);
    }

    private function notifications(): Collection
    {
        $read = session('dashboard_read_notifications', []);
        $cleared = session('dashboard_cleared_notifications', []);
        $notifications = collect();

        foreach (Borrowing::query()->with('book')->latest('borrowed_at')->limit(12)->get() as $borrowing) {
            $type = $borrowing->returned_at ? 'returned' : ($borrowing->isOverdue() ? 'overdue' : 'borrowed');
            $labels = [
                'borrowed' => ['title' => 'Book Borrowed', 'message' => 'A book was borrowed.'],
                'returned' => ['title' => 'Book Returned', 'message' => 'A book was returned.'],
                'overdue' => ['title' => 'Overdue Books', 'message' => 'A borrowed book is overdue.'],
            ];
            $key = $type.':'.$borrowing->id;

            if (isset($cleared[$key])) {
                continue;
            }

            $notifications->push([
                'key' => $key,
                'type' => $type,
                'title' => $labels[$type]['title'],
                'message' => $borrowing->book?->title.' — '.$labels[$type]['message'],
                'date' => ($borrowing->returned_at ?? $borrowing->borrowed_at)->format('M d, Y'),
                'href' => route('notification.read', ['type' => $type, 'id' => $borrowing->id]),
                'is_read' => isset($read[$key]),
                'timestamp' => ($borrowing->returned_at ?? $borrowing->borrowed_at)?->timestamp ?? 0,
            ]);
        }

        foreach (Member::query()->latest()->limit(8)->get() as $member) {
            $key = 'member:'.$member->id;

            if (isset($cleared[$key])) {
                continue;
            }

            $notifications->push([
                'key' => $key,
                'type' => 'member',
                'title' => 'New Member Registered',
                'message' => $member->full_name.' joined the library.',
                'date' => $member->created_at?->format('M d, Y') ?? $member->joined_date?->format('M d, Y'),
                'href' => route('notification.read', ['type' => 'member', 'id' => $member->id]),
                'is_read' => isset($read[$key]),
                'timestamp' => $member->created_at?->timestamp ?? 0,
            ]);
        }

        return $notifications->sortByDesc('timestamp')->take(8)->values();
    }
}
