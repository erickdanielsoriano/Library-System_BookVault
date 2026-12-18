@extends('layouts.app')
@section('heading', 'Dashboard')
@section('title', 'Dashboard')
@section('top-actions')
    <a class="btn dashboard-issue-button" href="{{ route('borrowings.create') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 4h11a2 2 0 0 1 2 2v14H7a2 2 0 0 1-2-2V4Z"/><path d="M8 8h6M8 12h6M8 16h4M18 8h3v12"/></svg>Issue Book</a>
@endsection
@section('content')
<div class="stats-grid dashboard-stats-grid">
    <div class="stat-card dashboard-stat-card stat-books"><span class="stat-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 19V5M4 6c3 0 5 1 8 3v10c-3-2-5-3-8-3V6Zm16 0c-3 0-5 1-8 3v10c3-2 5-3 8-3V6Z"/></svg></span><h3>Total Books</h3><strong>{{ number_format($totalBooks) }}</strong></div>
    <div class="stat-card dashboard-stat-card stat-available"><span class="stat-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg></span><h3>Available Books</h3><strong>{{ number_format($availableBooks) }}</strong></div>
    <div class="stat-card dashboard-stat-card stat-borrowed"><span class="stat-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="5" width="16" height="16" rx="2"/><path d="M8 3v4M16 3v4M4 10h16M8 14h3M8 18h5"/></svg></span><h3>Books Borrowed</h3><strong>{{ number_format($borrowedBooks) }}</strong></div>
    <div class="stat-card dashboard-stat-card stat-members"><span class="stat-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="8" r="3"/><path d="M3 20c.7-3.3 2.7-5 6-5s5.3 1.7 6 5M16 5.5a3 3 0 0 1 0 5.8M17 15c2.3.5 3.5 2.1 4 5"/></svg></span><h3>Total Members</h3><strong>{{ number_format($totalMembers) }}</strong></div>
</div>

<div class="grid-2 dashboard-middle">
    <section class="panel dashboard-panel"><div class="panel-heading"><h2><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 6v6l4 2"/><circle cx="12" cy="12" r="9"/></svg>Recent Transactions</h2><a class="panel-link" href="{{ route('borrowings.index') }}">View all <span aria-hidden="true">&rarr;</span></a></div>
        <div class="table-wrap"><table><thead><tr><th>Transaction ID</th><th>Member</th><th>Book</th><th>Date</th><th>Status</th></tr></thead><tbody>
        @forelse($recentTransactions as $transaction)
            <tr><td><strong>#{{ $transaction->id }}</strong></td><td>{{ $transaction->borrower_name }}</td><td>{{ $transaction->book->title }}</td><td>{{ $transaction->borrowed_at->format('M d, Y') }}</td><td>@if($transaction->returned_at)<span class="badge gray">Returned</span>@elseif($transaction->isOverdue())<span class="badge warn">Overdue</span>@else<span class="badge">Borrowed</span>@endif</td></tr>
        @empty
            <tr><td colspan="5" class="empty-state">No transactions yet.</td></tr>
        @endforelse
        </tbody></table></div>
    </section>

    <section class="panel dashboard-panel"><div class="panel-heading"><h2><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 4h12v17l-6-4-6 4V4Z"/></svg>Most Borrowed Books</h2><a class="panel-link" href="{{ route('books.index') }}">View books <span aria-hidden="true">&rarr;</span></a></div>
        <div class="table-wrap"><table><thead><tr><th>Book</th><th>Author</th><th>Times Borrowed</th></tr></thead><tbody>
        @forelse($mostBorrowedBooks as $book)
            <tr><td><div class="dashboard-book-cell">@if($book->cover)<img src="{{ asset('storage/'.$book->cover) }}" alt="{{ $book->title }}">@else<span class="dashboard-book-placeholder"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 19V5M4 6c3 0 5 1 8 3v10c-3-2-5-3-8-3V6Zm16 0c-3 0-5 1-8 3v10c3-2 5-3 8-3V6Z"/></svg></span>@endif<strong>{{ $book->title }}</strong></div></td><td>{{ $book->author }}</td><td><span class="count-pill">{{ $book->borrowings_count }}</span></td></tr>
        @empty
            <tr><td colspan="3" class="empty-state">No borrowing records yet.</td></tr>
        @endforelse
        </tbody></table></div>
    </section>
</div>

<section class="panel overview-panel dashboard-panel"><div class="panel-heading"><h2><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 19V10M10 19V5M16 19v-7M22 19H2"/></svg>Library Overview</h2><span class="panel-muted"><i class="overview-dot"></i>Current book availability</span></div>
    @php($availablePercent = round(($availableBooks / $availabilityTotal) * 100))
    <div class="overview-content">
        <div class="donut-chart" style="--available: {{ $availablePercent }}%"><div><strong>{{ number_format($totalBooks) }}</strong><small>Total Books</small></div></div>
        <div class="chart-legend"><div><i class="legend-dot available-dot"></i><span>Available Books</span><strong>{{ number_format($availableBooks) }}</strong></div><div><i class="legend-dot borrowed-dot"></i><span>Borrowed Books</span><strong>{{ number_format($borrowedBooks) }}</strong></div></div>
    </div>
</section>
@endsection
