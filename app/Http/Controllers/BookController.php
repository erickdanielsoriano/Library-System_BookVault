<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookRequest;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $books = Book::with('category')
            ->when($request->search, function ($query, $search) {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('author', 'like', "%{$search}%");
            })
            ->orderBy('title')
            ->paginate(10)
            ->withQueryString();

        return view('books.index', compact('books'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('books.create', compact('categories'));
    }

    public function store(StoreBookRequest $request)
    {
        $data = $request->validated();
        $data['total_copies'] = $request->integer('total_copies', 1);
        $data['available_copies'] = $data['total_copies'];
        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }
        Book::create($data);

        // Book::create($request->validated());
        return redirect()->route('books.index')
            ->with('success', 'Book added.');
    }

    public function show(Book $book)
    {
        return view('books.show', compact('book'));
    }

    public function edit(Book $book)
    {
        $categories = Category::orderBy('name')->get();

        return view('books.edit', compact('book', 'categories'));
    }

    public function update(StoreBookRequest $request, Book $book)
    {
        $data = $request->validated();
        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        } else {
            unset($data['cover']);    // no new photo: keep the old one
        }
        $newTotal = $request->integer('total_copies', $book->total_copies);
        $borrowed = $book->total_copies - $book->available_copies;
        if ($newTotal < $borrowed) {
            return back()->withErrors(['total_copies' => 'Total copies cannot be less than copies currently borrowed.'])->withInput();
        }
        $data['total_copies'] = $newTotal;
        $data['available_copies'] = $newTotal - $borrowed;
        $book->update($data);

        return redirect()->route('books.index')
            ->with('success', 'Book updated.');
    }

    public function destroy(Book $book)
    {
        if ($book->borrowings()->exists()) {
            return back()->with('error', 'Books with transaction history cannot be deleted.');
        }

        $book->delete();

        return redirect()->route('books.index')
            ->with('success', 'Book deleted.');
    }
}
