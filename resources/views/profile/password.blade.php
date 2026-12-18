@extends('layouts.app')
@section('title', 'Change Password')
@section('heading', 'Change Password')
@section('content')
<section class="account-panel"><h2>Change Password</h2><p class="account-muted">Use a password with at least 8 characters.</p><form class="account-form" method="POST" action="{{ route('password.update') }}">@csrf @method('PUT')<label>Current Password<input type="password" name="current_password" required></label>@error('current_password')<small class="account-error">{{ $message }}</small>@enderror<label>New Password<input type="password" name="password" minlength="8" required></label>@error('password')<small class="account-error">{{ $message }}</small>@enderror<label>Confirm New Password<input type="password" name="password_confirmation" minlength="8" required></label><button class="btn" type="submit">Update Password</button></form></section>
@endsection
