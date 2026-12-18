@extends('layouts.app')
@section('title', 'Books')
@section('heading')<span class="books-heading-title"><i aria-hidden="true"></i>Books</span>@endsection
@section('heading-subtitle', 'Manage your library collection efficiently.')
@section('content')
    <section class="bookvault-books-page" aria-labelledby="books-table-title">
        <div class="books-toolbar">
            <a class="btn books-add-button" href="{{ route('books.create') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg><span>Add Book</span></a>
            <form class="books-search-form" method="GET" action="{{ route('books.index') }}">
                <label class="sr-only" for="book-search">Search title or author</label>
                <span class="books-search-field"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="6.5"/><path d="m16 16 5 5"/></svg><input id="book-search" type="text" name="search" value="{{ request('search') }}" placeholder="Search title or author..."></span>
                <button class="btn books-search-button" type="submit">Search</button>
            </form>
        </div>

        <div class="books-table-card">
            <div class="table-wrap">
                <table class="books-table">
                    <caption id="books-table-title" class="sr-only">Book collection</caption>
                    <thead>
                        <tr>
                            <th scope="col">Cover</th>
                            <th scope="col">Title</th>
                            <th scope="col">Author</th>
                            <th scope="col">Year</th>
                            <th scope="col">Availability</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($books as $book)
                            <tr>
                                <td>
                                    @if ($book->cover)
                                        <img class="books-cover" src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->title }} cover">
                                    @else
                                        <span class="books-cover-placeholder" aria-label="No cover available"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v16H6.5A2.5 2.5 0 0 0 4 21V5.5Z"/><path d="M4 5.5V21M8 7h8"/></svg></span>
                                    @endif
                                </td>
                                <td><a class="books-title" href="{{ route('books.show', $book) }}">{{ $book->title }}</a></td>
                                <td>{{ $book->author }}</td>
                                <td>{{ $book->year }}</td>
                                <td><span class="books-availability {{ $book->available_copies ? 'is-available' : 'is-unavailable' }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg>{{ $book->available_copies ? 'Yes' : 'No' }}</span></td>
                                <td>
                                    <div class="books-actions">
                                        <a class="books-edit-button" href="{{ route('books.edit', $book) }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m4 16-.8 4.8L8 20l11.5-11.5a2.1 2.1 0 0 0-3-3L5 17Z"/><path d="m14.5 7.5 2 2"/></svg><span>Edit</span></a>
                                        @if (auth()->user()->isAdmin())
                                            <form method="POST" action="{{ route('books.destroy', $book) }}" onsubmit="return confirm('Delete this book?');">
                                                @csrf
                                                @method('DELETE')
                                                <button class="books-delete-button" type="submit"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 14h10l1-14M9 7V4h6v3"/></svg><span>Delete</span></button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td class="books-empty-state" colspan="6">No books found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="books-pagination">{{ $books->links('pagination::bootstrap-4') }}</div>
    </section>
@endsection
