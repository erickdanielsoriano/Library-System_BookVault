@extends('layouts.app')

@section('heading', 'Categories')
@section('title', 'Categories | BookVault')
@section('heading-subtitle', 'Organize your library collection by genre and subject.')

@section('top-actions')
    <button class="book-primary-button category-add-button" type="button" data-category-add-open>
        <span aria-hidden="true">+</span>
        Add Category
    </button>
@endsection

@section('content')
    <div class="categories-page">
        <section class="category-summary-row" aria-label="Category summary">
            <div class="category-summary-card">
                <span class="category-summary-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="M3.5 7.5h6l2 2h9v9.5a2 2 0 0 1-2 2h-13a2 2 0 0 1-2-2v-11.5Z"/><path d="M3.5 7.5v-2a2 2 0 0 1 2-2h4l2 2h5.5"/></svg>
                </span>
                <span><small>Total Categories</small><strong>{{ $categories->total() }}</strong></span>
            </div>
            <div class="category-summary-copy">Use categories to keep books easy to discover and manage.</div>
        </section>

        <section class="category-table-panel">
            <div class="category-toolbar">
                <form class="category-search-form" method="GET" action="{{ route('categories.index') }}">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="6.5"/><path d="m16 16 5 5"/></svg>
                    <input name="search" value="{{ request('search') }}" placeholder="Search categories..." aria-label="Search categories">
                    <button class="book-primary-button" type="submit">Search</button>
                </form>
                <span class="category-result-count">{{ $categories->total() }} {{ $categories->total() === 1 ? 'category' : 'categories' }}</span>
            </div>
            <div class="category-table-wrap">
                <table class="category-table">
                    <thead><tr><th>Category</th><th>Description</th><th>Books Assigned</th><th>Created</th><th class="category-actions-heading">Actions</th></tr></thead>
                    <tbody>
                        @forelse($categories as $category)
                            <tr>
                                <td><span class="category-name-cell"><span class="category-book-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M3.5 7.5h6l2 2h9v9.5a2 2 0 0 1-2 2h-13a2 2 0 0 1-2-2v-11.5Z"/><path d="M3.5 7.5v-2a2 2 0 0 1 2-2h4l2 2h5.5"/></svg></span><strong>{{ $category->name }}</strong></span></td>
                                <td><span class="category-description-cell">{{ $category->description ?: 'No description' }}</span></td>
                                <td><span class="category-count-badge">{{ $category->books_count }}</span></td>
                                <td>{{ $category->created_at?->format('M d, Y') ?? '—' }}</td>
                                <td><div class="category-actions"><a class="book-secondary-button category-action-button" href="{{ route('categories.edit', $category) }}">Edit</a><button class="book-danger-button category-action-button" type="button" data-category-delete-open data-delete-url="{{ route('categories.destroy', $category) }}">Delete</button></div></td>
                            </tr>
                        @empty
                            <tr><td class="category-empty-state" colspan="5"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3.5 7.5h6l2 2h9v9.5a2 2 0 0 1-2 2h-13a2 2 0 0 1-2-2v-11.5Z"/><path d="M3.5 7.5v-2a2 2 0 0 1 2-2h4l2 2h5.5"/></svg><strong>No categories found.</strong><span>Add a category to organize your books.</span></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($categories->hasPages())
                <nav class="category-pagination" aria-label="Category pages">
                    <div class="category-pagination-links">
                        @if($categories->onFirstPage())
                            <span class="category-page-disabled">« Previous</span>
                        @else
                            <a href="{{ $categories->previousPageUrl() }}">« Previous</a>
                        @endif
                        @foreach($categories->getUrlRange(1, $categories->lastPage()) as $page => $url)
                            @if($page === $categories->currentPage())
                                <span class="category-page-current">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}">{{ $page }}</a>
                            @endif
                        @endforeach
                        @if($categories->hasMorePages())
                            <a href="{{ $categories->nextPageUrl() }}">Next »</a>
                        @else
                            <span class="category-page-disabled">Next »</span>
                        @endif
                    </div>
                    <small>Showing {{ $categories->firstItem() }} to {{ $categories->lastItem() }} of {{ $categories->total() }} results</small>
                </nav>
            @endif
        </section>
    </div>

    <dialog class="category-delete-dialog" data-category-add-dialog>
        <form method="POST" action="{{ route('categories.store') }}">
            @csrf
            <button class="category-dialog-close" type="button" data-category-add-close aria-label="Close">&times;</button>
            <span class="category-dialog-icon category-dialog-icon-add" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M3.5 7.5h6l2 2h9v9.5a2 2 0 0 1-2 2h-13a2 2 0 0 1-2-2v-11.5Z"/><path d="M3.5 7.5v-2a2 2 0 0 1 2-2h4l2 2h5.5M15 12v6M12 15h6"/></svg></span>
            <h2>Add Category</h2>
            <p>Create a category to organize your library books.</p>
            <label class="category-dialog-label" for="category-name">Category Name <span>*</span></label>
            <input class="category-dialog-input" id="category-name" name="name" value="{{ old('name') }}" maxlength="100" required placeholder="e.g. Action">
            @error('name')<small class="category-dialog-error">{{ $message }}</small>@enderror
            <label class="category-dialog-label" for="category-description">Description <small>(optional)</small></label>
            <textarea class="category-dialog-input category-dialog-textarea" id="category-description" name="description" maxlength="500" placeholder="Briefly describe this category...">{{ old('description') }}</textarea>
            @error('description')<small class="category-dialog-error">{{ $message }}</small>@enderror
            <div class="category-dialog-actions"><button class="book-secondary-button" type="button" data-category-add-close>Cancel</button><button class="book-primary-button" type="submit">Add Category</button></div>
        </form>
    </dialog>

    <dialog class="category-delete-dialog" data-category-delete-dialog>
        <form method="POST" data-category-delete-form>
            @csrf
            @method('DELETE')
            <button class="category-dialog-close" type="button" data-category-delete-close aria-label="Close">&times;</button>
            <span class="category-dialog-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24"><path d="M12 3 2.8 20h18.4L12 3Z"/><path d="M12 9v5M12 17h.01"/></svg>
            </span>
            <h2>Delete Category?</h2>
            <p>Are you sure you want to delete this category? This action cannot be undone.</p>
            <small class="category-dialog-note">Books assigned to this category will be kept and marked as Unassigned.</small>
            <div class="category-dialog-actions">
                <button class="book-secondary-button" type="button" data-category-delete-close>Cancel</button>
                <button class="book-danger-button" type="submit">Delete Category</button>
            </div>
        </form>
    </dialog>
@endsection

@push('scripts')
    <script>
        const categoryDeleteDialog = document.querySelector('[data-category-delete-dialog]');
        const categoryDeleteForm = document.querySelector('[data-category-delete-form]');

        document.querySelectorAll('[data-category-delete-open]').forEach((button) => {
            button.addEventListener('click', () => {
                categoryDeleteForm.action = button.dataset.deleteUrl;
                categoryDeleteDialog?.showModal();
            });
        });

        document.querySelectorAll('[data-category-delete-close]').forEach((button) => {
            button.addEventListener('click', () => categoryDeleteDialog?.close());
        });

        const categoryAddDialog = document.querySelector('[data-category-add-dialog]');
        document.querySelectorAll('[data-category-add-open]').forEach((button) => {
            button.addEventListener('click', () => categoryAddDialog?.showModal());
        });
        document.querySelectorAll('[data-category-add-close]').forEach((button) => {
            button.addEventListener('click', () => categoryAddDialog?.close());
        });
        @if($errors->has('name') || $errors->has('description'))
            categoryAddDialog?.showModal();
        @endif
    </script>
@endpush
