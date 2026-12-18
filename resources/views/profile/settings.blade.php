@extends('layouts.app')
@section('title', 'Account Settings')
@section('heading', 'Account Settings')
@section('content')
<section class="account-panel"><h2>Account Settings</h2><p class="account-muted">Update your BookVault account details.</p><form class="account-form" method="POST" action="{{ route('settings.update') }}">@csrf @method('PUT')<label>Name<input type="text" name="name" value="{{ old('name', $user->name) }}" required></label>@error('name')<small class="account-error">{{ $message }}</small>@enderror<label>Email<input type="email" name="email" value="{{ old('email', $user->email) }}" required></label>@error('email')<small class="account-error">{{ $message }}</small>@enderror<button class="btn" type="submit">Save Changes</button></form><div class="account-danger-zone"><div><h3>Delete Account</h3><p>This permanently removes your account and cannot be undone.</p></div><button class="profile-delete-account account-delete-button" type="button" data-delete-account-open><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 14h10l1-14M9 7V4h6v3"/></svg>Delete Account</button></div></section>
@endsection
