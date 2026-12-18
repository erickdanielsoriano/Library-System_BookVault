@extends('layouts.app')
@section('heading')<span class="books-heading-title"><i aria-hidden="true"></i>Add Member</span>@endsection
@section('title', 'Add Member')
@section('heading-subtitle', 'Register a new member in your library.')
@section('content')
<section class="member-create-page">
    <div class="member-create-card">
        <div class="book-edit-card-heading"><div><span class="book-details-kicker">Member record</span><h2>New Member</h2><p>Add member details to make them eligible for book borrowing.</p></div><a class="book-secondary-button" href="{{ route('members.index') }}">Back to Members</a></div>
        @include('members._form', ['member' => $member])
    </div>
</section>
@endsection
