@extends('layouts.app')
@section('title', 'Edit Book')
@section('heading')<span class="books-heading-title"><i aria-hidden="true"></i>Edit Book</span>@endsection
@section('heading-subtitle', 'Update your library collection details.')
@section('content')
    <section class="book-edit-page">
        <div class="book-edit-card">
            <div class="book-edit-card-heading"><div><span class="book-details-kicker">Collection record</span><h2>Edit {{ $book->title }}</h2><p>Keep the book information accurate and up to date.</p></div><a class="book-secondary-button" href="{{ route('books.show', $book) }}">View Details</a></div>
            <form class="book-edit-form" method="POST" action="{{ route('books.update', $book) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="book-edit-cover-field">
                    <div class="book-edit-cover-preview" data-book-cover-preview>
                        @if ($book->cover)
                            <img data-book-cover-image src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->title }} cover">
                        @else
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v16H6.5A2.5 2.5 0 0 0 4 21V5.5Z"/><path d="M4 5.5V21M8 7h8"/></svg>
                        @endif
                    </div>
                    <div class="book-edit-upload"><label for="cover">New cover photo</label><p>Leave this empty to keep the current cover.</p><label class="book-cover-upload-button" for="cover">Choose Cover</label><input class="book-cover-file" id="cover" type="file" name="cover" accept="image/jpeg,image/png">@error('cover')<small class="book-form-error">{{ $message }}</small>@enderror</div>
                </div>
                <div class="book-form-grid">
                    <label for="title">Title<input id="title" type="text" name="title" value="{{ old('title', $book->title) }}" @error('title') aria-invalid="true" @enderror>@error('title')<small class="book-form-error">{{ $message }}</small>@enderror</label>
                    <label for="author">Author<input id="author" type="text" name="author" value="{{ old('author', $book->author) }}" @error('author') aria-invalid="true" @enderror>@error('author')<small class="book-form-error">{{ $message }}</small>@enderror</label>
                    <label for="year">Publication year<input id="year" type="number" min="1000" name="year" value="{{ old('year', $book->year) }}" @error('year') aria-invalid="true" @enderror>@error('year')<small class="book-form-error">{{ $message }}</small>@enderror</label>
                    <label for="total_copies">Total copies<input id="total_copies" type="number" min="1" name="total_copies" value="{{ old('total_copies', $book->total_copies) }}" required>@error('total_copies')<small class="book-form-error">{{ $message }}</small>@enderror</label>
                    <label for="category_id">Category<select id="category_id" name="category_id"><option value="">-- Choose a category --</option>@foreach ($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id', $book->category_id) == $category->id)>{{ $category->name }}</option>@endforeach</select>@error('category_id')<small class="book-form-error">{{ $message }}</small>@enderror</label>
                </div>
                <div class="book-edit-form-actions"><button class="books-add-button" type="submit"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12.5 9.5 17 19 7.5"/></svg>Save Changes</button><a class="book-secondary-button" href="{{ route('books.show', $book) }}">Cancel</a></div>
            </form>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        const editCoverInput = document.querySelector('#cover');
        const editCoverPreview = document.querySelector('[data-book-cover-preview]');
        let editCoverObjectUrl;

        editCoverInput?.addEventListener('change', (event) => {
            const file = event.target.files?.[0];
            if (!file || !file.type.startsWith('image/')) {
                return;
            }

            if (editCoverObjectUrl) {
                URL.revokeObjectURL(editCoverObjectUrl);
            }

            editCoverObjectUrl = URL.createObjectURL(file);
            let image = editCoverPreview?.querySelector('[data-book-cover-image]');

            if (!image && editCoverPreview) {
                editCoverPreview.innerHTML = '';
                image = document.createElement('img');
                image.dataset.bookCoverImage = '';
                image.alt = 'Selected book cover preview';
                editCoverPreview.appendChild(image);
            }

            if (image) {
                image.src = editCoverObjectUrl;
            }
        });
    </script>
@endpush
