@extends('layouts.app')
@section('title', 'Add Book')
@section('heading')<span class="books-heading-title"><i aria-hidden="true"></i>Add Book</span>@endsection
@section('heading-subtitle', 'Add a new title to your library collection.')
@section('content')
<section class="book-create-page">
    <div class="book-create-card">
        <div class="book-edit-card-heading"><div><span class="book-details-kicker">Collection record</span><h2>New Book</h2><p>Enter the details below to add a book to BookVault.</p></div><a class="book-secondary-button" href="{{ route('books.index') }}">Back to Books</a></div>
        <form class="book-edit-form" method="POST" action="{{ route('books.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="book-edit-cover-field">
                <div class="book-edit-cover-preview" data-book-cover-preview><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v16H6.5A2.5 2.5 0 0 0 4 21V5.5Z"/><path d="M4 5.5V21M8 7h8"/></svg></div>
                <div class="book-edit-upload"><label for="cover">Cover photo</label><p>Upload a JPG or PNG cover image up to 2 MB.</p><label class="book-cover-upload-button" for="cover">Choose Cover</label><input class="book-cover-file" id="cover" type="file" name="cover" accept="image/jpeg,image/png">@error('cover')<small class="book-form-error">{{ $message }}</small>@enderror</div>
            </div>
            <div class="book-form-grid">
                <label for="title">Title<input id="title" type="text" name="title" value="{{ old('title') }}" required @error('title') aria-invalid="true" @enderror>@error('title')<small class="book-form-error">{{ $message }}</small>@enderror</label>
                <label for="author">Author<input id="author" type="text" name="author" value="{{ old('author') }}" required @error('author') aria-invalid="true" @enderror>@error('author')<small class="book-form-error">{{ $message }}</small>@enderror</label>
                <label for="year">Publication year<input id="year" type="number" min="1000" name="year" value="{{ old('year') }}" @error('year') aria-invalid="true" @enderror>@error('year')<small class="book-form-error">{{ $message }}</small>@enderror</label>
                <label for="total_copies">Total copies<input id="total_copies" type="number" min="1" name="total_copies" value="{{ old('total_copies', 1) }}" required>@error('total_copies')<small class="book-form-error">{{ $message }}</small>@enderror</label>
                <label for="category_id">Category<select id="category_id" name="category_id"><option value="">-- Choose a category --</option>@foreach ($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>@endforeach</select>@error('category_id')<small class="book-form-error">{{ $message }}</small>@enderror</label>
            </div>
            <div class="book-edit-form-actions"><button class="books-add-button" type="submit"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12.5 9.5 17 19 7.5"/></svg>Save Book</button><a class="book-secondary-button" href="{{ route('books.index') }}">Cancel</a></div>
        </form>
    </div>
</section>
@endsection

@push('scripts')
    <script>
        const createCoverInput = document.querySelector('#cover');
        const createCoverPreview = document.querySelector('[data-book-cover-preview]');
        let createCoverObjectUrl;

        createCoverInput?.addEventListener('change', (event) => {
            const file = event.target.files?.[0];
            if (!file || !file.type.startsWith('image/')) {
                return;
            }

            if (createCoverObjectUrl) {
                URL.revokeObjectURL(createCoverObjectUrl);
            }

            createCoverObjectUrl = URL.createObjectURL(file);
            if (createCoverPreview) {
                createCoverPreview.innerHTML = '<img data-book-cover-image alt="Selected book cover preview">';
                createCoverPreview.querySelector('[data-book-cover-image]').src = createCoverObjectUrl;
            }
        });
    </script>
@endpush
