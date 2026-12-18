@extends('layouts.app')

@section('heading', $category->exists ? 'Edit Category' : 'Add Category')
@section('title', ($category->exists ? 'Edit Category' : 'Add Category').' | BookVault')
@section('heading-subtitle', 'Keep your library categories clear and consistent.')

@section('content')
    <div class="category-form-page">
        <section class="category-form-card">
            <div class="category-form-heading">
                <span class="category-summary-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M3.5 7.5h6l2 2h9v9.5a2 2 0 0 1-2 2h-13a2 2 0 0 1-2-2v-11.5Z"/><path d="M3.5 7.5v-2a2 2 0 0 1 2-2h4l2 2h5.5"/></svg></span>
                <div><h2>{{ $category->exists ? 'Update category' : 'Create a category' }}</h2><p>Use a distinct name so books are easy to find.</p></div>
            </div>
            <form class="category-form" method="POST" action="{{ $category->exists ? route('categories.update', $category) : route('categories.store') }}">
                @csrf
                @if($category->exists) @method('PUT') @endif
                <label for="category-name">Category name</label>
                <input id="category-name" name="name" value="{{ old('name', $category->name) }}" maxlength="100" required autofocus placeholder="e.g. Science Fiction">
                @error('name')<small class="book-form-error">{{ $message }}</small>@enderror
                <label for="category-description">Description <small>(optional)</small></label>
                <textarea id="category-description" name="description" maxlength="500" placeholder="Briefly describe this category...">{{ old('description', $category->description) }}</textarea>
                @error('description')<small class="book-form-error">{{ $message }}</small>@enderror
                <div class="category-form-actions"><button class="book-primary-button" type="submit">{{ $category->exists ? 'Save Changes' : 'Add Category' }}</button><a class="book-secondary-button" href="{{ route('categories.index') }}">Cancel</a></div>
            </form>
        </section>
    </div>
@endsection
