@extends('layouts.app') @section('heading','Member details') @section('title','Member details')
@section('top-actions')<a class="btn book-details-top-action" href="{{ route('members.edit',$member) }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m4 16-.8 4.8L8 20l11.5-11.5a2.1 2.1 0 0 0-3-3L5 17Z"/><path d="m14.5 7.5 2 2"/></svg>Edit Member</a>@endsection
@section('content')
<section class="book-details-page">
    <div class="book-details-panel member-details-card">
        <div class="book-details-header member-details-heading">
            <div class="member-details-avatar">@if($member->avatar_path)<img src="{{ asset('storage/'.$member->avatar_path) }}" alt="{{ $member->full_name }} profile picture">@else<span>{{ strtoupper(substr($member->full_name,0,1)) }}</span>@endif</div>
            <div class="book-details-intro"><span class="book-details-kicker">Library member</span><h2>{{ $member->full_name }}</h2><span class="member-status {{ $member->status === 'active' ? 'is-active' : 'is-inactive' }}"><i aria-hidden="true"></i>{{ ucfirst($member->status) }}</span></div>
        </div>
        <div class="book-details-grid member-details-grid">
            <div><small>Member ID</small><strong>{{ $member->member_id }}</strong></div>
            <div><small>Email address</small><strong>{{ $member->email ?: '&mdash;' }}</strong></div>
            <div><small>Phone number</small><strong>{{ $member->phone ?: '&mdash;' }}</strong></div>
            <div><small>Joined date</small><strong>{{ $member->joined_date->format('M d, Y') }}</strong></div>
            <div class="member-details-address"><small>Address</small><strong>{{ $member->address ?: '&mdash;' }}</strong></div>
        </div>
        <div class="book-details-actions member-details-actions"><a class="book-secondary-button" href="{{ route('members.index') }}">Back to Members</a><form method="POST" action="{{ route('members.destroy',$member) }}" onsubmit="return confirm('Delete this member? This action cannot be undone.')">@csrf @method('DELETE')<button class="book-danger-button" type="submit">Delete Member</button></form></div>
    </div>
</section>
@endsection
