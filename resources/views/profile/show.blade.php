@extends('layouts.app')
@section('title', 'My Profile')
@section('heading', 'My Profile')
@section('content')
@php($isEditing = $errors->any())
<section class="account-panel profile-page-panel {{ $isEditing ? 'is-editing' : '' }}">
    <div class="profile-page-heading"><div><h2>My Profile</h2><p class="account-muted">Manage your BookVault identity and profile picture.</p></div><button class="btn profile-edit-button" type="button">Edit Profile</button></div>
    <form class="profile-form" id="profile-form" method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="profile-photo-section"><div class="profile-photo-frame">@if($user->avatar_path)<img id="profile-photo-preview" src="{{ asset('storage/'.$user->avatar_path) }}" alt="{{ $user->name }}">@else<span id="profile-photo-preview" class="profile-photo-initial">{{ strtoupper(substr($user->name, 0, 1)) }}</span>@endif</div><div class="profile-photo-actions"><strong>Profile Picture</strong><small>JPG, JPEG or PNG up to 2 MB.</small><label class="btn profile-photo-button">Choose Profile<input id="profile-photo-input" type="file" name="profile_photo" accept=".jpg,.jpeg,.png,image/jpeg,image/png"></label><button class="profile-remove-button" type="button">Remove Photo</button><input id="remove-photo" type="hidden" name="remove_photo" value="0"></div></div>
        <div class="account-details profile-details"><div><small>Full Name</small><input type="text" name="name" value="{{ old('name', $user->name) }}" disabled required></div><div><small>Email Address</small><input type="email" name="email" value="{{ old('email', $user->email) }}" disabled required></div><div><small>Account Role</small><strong>{{ ucfirst($user->role) }}</strong></div><div><small>Account Created</small><strong>{{ $user->created_at->format('F j, Y') }}</strong></div></div>
        @error('name')<small class="account-error">{{ $message }}</small>@enderror
        @error('email')<small class="account-error">{{ $message }}</small>@enderror
        @error('profile_photo')<small class="account-error">{{ $message }}</small>@enderror
        <div class="profile-form-actions"><button class="btn profile-save-button" type="submit" disabled>Save Changes</button><button class="profile-cancel-button" type="button" disabled>Cancel</button></div>
    </form>
</section>
<script>
    (() => {
        const panel = document.querySelector('.profile-page-panel');
        const form = document.getElementById('profile-form');
        const editButton = document.querySelector('.profile-edit-button');
        const cancelButton = document.querySelector('.profile-cancel-button');
        const saveButton = document.querySelector('.profile-save-button');
        const inputs = form.querySelectorAll('input[name="name"], input[name="email"]');
        const photoInput = document.getElementById('profile-photo-input');
        const photoPreview = document.getElementById('profile-photo-preview');
        const removePhoto = document.getElementById('remove-photo');

        const setEditing = (editing) => {
            panel.classList.toggle('is-editing', editing);
            inputs.forEach((input) => { input.disabled = !editing; });
            photoInput.disabled = !editing;
            editButton.disabled = editing;
            cancelButton.disabled = !editing;
            saveButton.disabled = !editing;
        };

        editButton.addEventListener('click', () => setEditing(true));
        cancelButton.addEventListener('click', () => window.location.reload());
        document.querySelector('.profile-remove-button').addEventListener('click', () => {
            removePhoto.value = '1';
            photoInput.value = '';
            photoPreview.replaceWith(Object.assign(document.createElement('span'), { id: 'profile-photo-preview', className: 'profile-photo-initial', textContent: '{{ strtoupper(substr($user->name, 0, 1)) }}' }));
        });
        photoInput.addEventListener('change', (event) => {
            const file = event.target.files[0];
            if (!file) return;
            removePhoto.value = '0';
            const image = document.createElement('img');
            image.id = 'profile-photo-preview';
            image.alt = 'Profile photo preview';
            image.src = URL.createObjectURL(file);
            document.getElementById('profile-photo-preview').replaceWith(image);
        });

        setEditing({{ $isEditing ? 'true' : 'false' }});
    })();
</script>
@endsection
