@extends('layouts.app')
@section('title', $book->title)
@section('heading')<span class="books-heading-title"><i aria-hidden="true"></i>Book Details</span>@endsection
@section('heading-subtitle', 'View your library collection details.')
@section('top-actions')<a class="btn book-details-top-action" href="{{ route('books.edit', $book) }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m4 16-.8 4.8L8 20l11.5-11.5a2.1 2.1 0 0 0-3-3L5 17Z"/><path d="m14.5 7.5 2 2"/></svg>Edit Book</a>@endsection
@section('content')
<section class="book-details-page">
    <div class="book-details-panel">
        <div class="book-details-header">
            @if ($book->cover)
                <img class="book-details-cover" src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->title }} cover">
            @else
                <div class="book-details-cover placeholder-cover" aria-label="No cover available"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v16H6.5A2.5 2.5 0 0 0 4 21V5.5Z"/><path d="M4 5.5V21M8 7h8"/></svg></div>
            @endif
            <div class="book-details-intro"><span class="book-details-kicker">Library collection</span><h2>{{ $book->title }}</h2><p>{{ $book->author }}</p><span class="books-availability {{ $book->available_copies ? 'is-available' : 'is-unavailable' }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg>{{ $book->available_copies }}/{{ $book->total_copies }} available</span></div>
        </div>
        <div class="book-details-grid">
            <div><small>Book title</small><strong>{{ $book->title }}</strong></div>
            <div><small>Author</small><strong>{{ $book->author }}</strong></div>
            <div><small>Publication year</small><strong>{{ $book->year ?: '—' }}</strong></div>
            <div><small>Category</small><strong>{{ $book->category?->name ?? 'Uncategorized' }}</strong></div>
            <div><small>Total copies</small><strong>{{ $book->total_copies }}</strong></div>
            <div><small>Available copies</small><strong>{{ $book->available_copies }}</strong></div>
        </div>
        <div class="book-details-actions"><a class="books-edit-button" href="{{ route('books.edit', $book) }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m4 16-.8 4.8L8 20l11.5-11.5a2.1 2.1 0 0 0-3-3L5 17Z"/><path d="m14.5 7.5 2 2"/></svg>Edit Book</a><a class="book-secondary-button" href="{{ route('books.index') }}">Back to Books</a></div>
    </div>
</section>
@endsection
