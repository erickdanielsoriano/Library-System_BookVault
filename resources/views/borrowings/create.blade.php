@extends('layouts.app')
@section('title', 'Issue Book')
@section('heading')<span class="books-heading-title"><i aria-hidden="true"></i>Issue Book</span>@endsection
@section('heading-subtitle', 'Record a new library borrowing transaction.')
@section('content')
@php
    $memberOptions = $members->map(fn ($member) => [
        'id' => $member->id,
        'name' => $member->full_name,
        'memberId' => $member->member_id,
        'phone' => $member->phone,
    ])->values();
    $bookOptions = $books->map(fn ($book) => [
        'id' => $book->id,
        'title' => $book->title,
        'author' => $book->author,
        'available' => $book->available_copies,
    ])->values();
@endphp
<section class="transaction-create-page">
    <div class="transaction-create-card">
        <div class="book-edit-card-heading"><div><span class="book-details-kicker">New transaction</span><h2>Issue a Book</h2><p>Only active registered members can borrow available books.</p></div><a class="book-secondary-button" href="{{ route('borrowings.index') }}">Back to Transactions</a></div>
        <form class="transaction-create-form" method="POST" action="{{ route('borrowings.store') }}">
            @csrf
            <div class="transaction-form-section">
                <div class="transaction-form-section-heading"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v16H6.5A2.5 2.5 0 0 0 4 21V5.5Z"/><path d="M4 5.5V21M8 7h8"/></svg><span>Book and member details</span></div>
                <div class="transaction-form-grid">
                    <div class="autocomplete-field" data-autocomplete="member"><label for="member-search">Search member</label><div class="autocomplete-input-wrap"><input id="member-search" type="search" placeholder="Search by name or Member ID..." autocomplete="off" aria-controls="member-results" aria-expanded="false"><button type="button" class="autocomplete-clear" data-autocomplete-clear aria-label="Clear selected member">&times;</button></div><div class="autocomplete-results" id="member-results" role="listbox" hidden></div><input id="member_id" type="hidden" name="member_id" value="{{ old('member_id') }}" required>@if($members->isEmpty())<small class="book-form-error">No active members are available. Add or activate a member first.</small>@endif @error('member_id')<small class="book-form-error">{{ $message }}</small>@enderror</div>
                    <label for="member_id_display">Member ID<input id="member_id_display" type="text" value="{{ old('member_id_display') }}" placeholder="Automatically filled" readonly></label>
                    <label for="borrower_phone">Contact number<input id="borrower_phone" type="text" value="{{ old('borrower_phone') }}" placeholder="Automatically filled" readonly></label>
                    <div class="autocomplete-field" data-autocomplete="book"><label for="book-search">Search book</label><div class="autocomplete-input-wrap"><input id="book-search" type="search" placeholder="Search by title or author..." autocomplete="off" aria-controls="book-results" aria-expanded="false"><button type="button" class="autocomplete-clear" data-autocomplete-clear aria-label="Clear selected book">&times;</button></div><div class="autocomplete-results" id="book-results" role="listbox" hidden></div><input id="book_id" type="hidden" name="book_id" value="{{ old('book_id') }}" required>@if($books->isEmpty())<small class="book-form-error">No books with available copies were found.</small>@endif @error('book_id')<small class="book-form-error">{{ $message }}</small>@enderror</div>
                    <label for="quantity">Book quantity<input id="quantity" type="number" name="quantity" min="1" step="1" value="{{ old('quantity', 1) }}" required><small class="transaction-availability" data-book-availability>Select a book to see available copies.</small>@error('quantity')<small class="book-form-error">{{ $message }}</small>@enderror</label>
                    <label for="borrower_name">Full name<input id="borrower_name" type="text" value="{{ old('borrower_name') }}" placeholder="Automatically filled" readonly></label>
                </div>
            </div>
            <div class="transaction-form-section"><div class="transaction-form-section-heading"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/></svg><span>Transaction dates</span></div><div class="transaction-form-grid transaction-date-grid"><label for="borrowed_at">Borrow date<input id="borrowed_at" type="date" name="borrowed_at" value="{{ old('borrowed_at', today()->format('Y-m-d')) }}" required>@error('borrowed_at')<small class="book-form-error">{{ $message }}</small>@enderror</label><label for="due_at">Due date<input id="due_at" type="date" name="due_at" value="{{ old('due_at', today()->addDays(14)->format('Y-m-d')) }}" required>@error('due_at')<small class="book-form-error">{{ $message }}</small>@enderror</label></div></div>
            <div class="book-edit-form-actions"><button class="books-add-button" type="submit" @disabled($members->isEmpty() || $books->isEmpty())>Issue Book</button><a class="book-secondary-button" href="{{ route('borrowings.index') }}">Cancel</a></div>
        </form>
    </div>
</section>
<script>
    (() => {
        const nameInput = document.getElementById('borrower_name');
        const memberIdInput = document.getElementById('member_id_display');
        const phoneInput = document.getElementById('borrower_phone');
        const quantityInput = document.getElementById('quantity');
        const availabilityText = document.querySelector('[data-book-availability]');
        const members = @json($memberOptions);
        const books = @json($bookOptions);
        const setupAutocomplete = (type, records, onSelect) => {
            const field = document.querySelector(`[data-autocomplete="${type}"]`);
            const input = field.querySelector('input[type="search"]'); const hidden = field.querySelector('input[type="hidden"]');
            const results = field.querySelector('.autocomplete-results'); const clear = field.querySelector('[data-autocomplete-clear]');
            let selected = null; const label = type === 'member' ? 'members' : 'books';
            const escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g, (character) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' })[character]);
            const render = () => {
                const search = input.value.trim().toLowerCase();
                if (selected && hidden.value === String(selected.id)) return;
                const matches = records.filter((record) => (type === 'member' ? `${record.name} ${record.memberId}` : `${record.title} ${record.author}`).toLowerCase().includes(search));
                results.innerHTML = matches.length ? matches.map((record) => type === 'member' ? `<button type="button" class="autocomplete-result" data-result-id="${record.id}" role="option"><strong>${escapeHtml(record.name)}</strong><span>${escapeHtml(record.memberId || 'No Member ID')}${record.phone ? ` &middot; ${escapeHtml(record.phone)}` : ''}</span></button>` : `<button type="button" class="autocomplete-result" data-result-id="${record.id}" role="option"><strong>${escapeHtml(record.title)}</strong><span>${escapeHtml(record.author)} &middot; ${record.available} available</span></button>`).join('') : `<p class="autocomplete-empty">No ${label} found</p>`;
                results.hidden = false; input.setAttribute('aria-expanded', 'true');
            };
            const choose = (record) => { selected = record; hidden.value = record.id; input.value = type === 'member' ? `${record.name} (${record.memberId})` : record.title; results.hidden = true; input.setAttribute('aria-expanded', 'false'); onSelect(record); };
            input.addEventListener('focus', render); input.addEventListener('input', () => { selected = null; hidden.value = ''; onSelect(null); render(); });
            results.addEventListener('click', (event) => { const button = event.target.closest('[data-result-id]'); if (button) choose(records.find((record) => String(record.id) === button.dataset.resultId)); });
            clear.addEventListener('click', () => { selected = null; hidden.value = ''; input.value = ''; results.hidden = true; input.setAttribute('aria-expanded', 'false'); onSelect(null); input.focus(); });
            document.addEventListener('click', (event) => { if (!field.contains(event.target)) { results.hidden = true; input.setAttribute('aria-expanded', 'false'); } });
            const oldRecord = records.find((record) => String(record.id) === hidden.value); if (oldRecord) choose(oldRecord);
        };
        setupAutocomplete('member', members, (member) => { nameInput.value = member?.name ?? ''; memberIdInput.value = member?.memberId ?? ''; phoneInput.value = member?.phone ?? ''; });
        setupAutocomplete('book', books, (book) => { const available = Number(book?.available ?? 0); quantityInput.max = available > 0 ? String(available) : ''; availabilityText.textContent = available > 0 ? `Available copies: ${available}${book ? ` · ${book.author}` : ''}` : 'Select a book to see available copies.'; if (available > 0 && Number(quantityInput.value) > available) quantityInput.value = available; });
        quantityInput.addEventListener('input', () => { if (quantityInput.max && Number(quantityInput.value) > Number(quantityInput.max)) quantityInput.value = quantityInput.max; });
    })();
</script>
@endsection
