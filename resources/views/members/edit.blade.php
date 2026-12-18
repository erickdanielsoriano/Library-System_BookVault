@extends('layouts.app')

@section('heading')<span class="books-heading-title"><i aria-hidden="true"></i>Edit Member</span>@endsection
@section('title', 'Edit Member')
@section('heading-subtitle', 'Update member details and account status.')

@section('content')
    <section class="member-create-page">
        <div class="member-create-card">
            <div class="book-edit-card-heading">
                <div>
                    <span class="book-details-kicker">Member record</span>
                    <h2>Edit {{ $member->full_name }}</h2>
                    <p>Keep this member information accurate and up to date.</p>
                </div>
                <a class="book-secondary-button" href="{{ route('members.show', $member) }}">View Details</a>
            </div>
            @include('members._form', ['member' => $member])
        </div>
    </section>
@endsection
