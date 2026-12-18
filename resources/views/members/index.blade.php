@extends('layouts.app')
@section('heading')<span class="books-heading-title"><i aria-hidden="true"></i>Members</span>@endsection
@section('title', 'Members')
@section('heading-subtitle', 'Manage your library members efficiently.')
@section('top-actions')<a class="btn members-add-button" href="{{ route('members.create') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg><span>Add Member</span></a>@endsection
@section('content')
<section class="members-page" aria-labelledby="members-table-title">
    <form class="members-search-form" method="GET" action="{{ route('members.index') }}">
        <label class="sr-only" for="member-search">Search members</label>
        <span class="members-search-field"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="6.5"/><path d="m16 16 5 5"/></svg><input id="member-search" type="text" name="search" value="{{ request('search') }}" placeholder="Search members..."></span>
        <button class="members-search-button" type="submit">Search</button>
    </form>

    <div class="members-table-card">
        <div class="table-wrap">
            <table class="members-table">
                <caption id="members-table-title" class="sr-only">Library members</caption>
                <thead>
                    <tr>
                        <th scope="col"><span><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="3"/><path d="M5 20c.8-3.5 3.1-5 7-5s6.2 1.5 7 5"/></svg>Member ID</span></th>
                        <th scope="col"><span><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="3"/><path d="M5 20c.8-3.5 3.1-5 7-5s6.2 1.5 7 5"/></svg>Full Name</span></th>
                        <th scope="col"><span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16v12H4z"/><path d="m4 7 8 6 8-6"/></svg>Email Address</span></th>
                        <th scope="col"><span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 4h3l2 5-2 1c1 2 2 3 4 4l1-2 5 2v3c0 1-1 2-2 2C11 19 5 13 5 6c0-1 1-2 2-2Z"/></svg>Phone Number</span></th>
                        <th scope="col"><span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s7-5.4 7-11a7 7 0 1 0-14 0c0 5.6 7 11 7 11Z"/><circle cx="12" cy="10" r="2.2"/></svg>Address</span></th>
                        <th scope="col"><span><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/></svg>Joined Date</span></th>
                        <th scope="col"><span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 19V9M10 19V5M16 19v-7M22 19V3"/></svg>Status</span></th>
                        <th scope="col"><span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v2M12 19v2M3 12h2M19 12h2M5.6 5.6 7 7M17 17l1.4 1.4M18.4 5.6 17 7M7 17l-1.4 1.4"/><circle cx="12" cy="12" r="4"/></svg>Actions</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($members as $member)
                        <tr>
                            <td><strong class="member-id">{{ $member->member_id }}</strong></td>
                            <td><div class="member-list-identity">@if($member->avatar_path)<img class="member-list-avatar" src="{{ asset('storage/'.$member->avatar_path) }}" alt="{{ $member->full_name }} profile picture">@else<span class="member-list-avatar member-list-avatar-fallback">{{ strtoupper(substr($member->full_name, 0, 1)) }}</span>@endif<strong class="member-name">{{ $member->full_name }}</strong></div></td>
                            <td>{{ $member->email ?: '—' }}</td>
                            <td>{{ $member->phone ?: '—' }}</td>
                            <td class="member-address">{{ $member->address ?: '—' }}</td>
                            <td>{{ $member->joined_date->format('M d, Y') }}</td>
                            <td><span class="member-status {{ $member->status === 'active' ? 'is-active' : 'is-inactive' }}"><i aria-hidden="true"></i>{{ ucfirst($member->status) }}</span></td>
                            <td><div class="member-actions"><a class="member-view-button" href="{{ route('members.show', $member) }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z"/><circle cx="12" cy="12" r="2.5"/></svg><span>View</span></a><a class="member-edit-button" href="{{ route('members.edit', $member) }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m4 16-.8 4.8L8 20l11.5-11.5a2.1 2.1 0 0 0-3-3L5 17Z"/><path d="m14.5 7.5 2 2"/></svg><span>Edit</span></a><form method="POST" action="{{ route('members.destroy', $member) }}" onsubmit="return confirm('Delete this member? This action cannot be undone.')">@csrf @method('DELETE')<button class="member-delete-button" type="submit"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 14h10l1-14M9 7V4h6v3"/></svg><span>Delete</span></button></form></div></td>
                        </tr>
                    @empty
                        <tr><td class="members-empty-state" colspan="8"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="8" r="3"/><circle cx="17" cy="9" r="2.5"/><path d="M2.5 20c.7-3.4 2.9-5 6.5-5s5.8 1.6 6.5 5M14 15.8c2.3.3 3.8 1.7 4.3 4.2M4 4.5a3 3 0 0 1 0 7"/></svg><strong>No members found.</strong><span>Add a new member to get started.</span></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="members-pagination">{{ $members->links() }}</div>
</section>
@endsection
