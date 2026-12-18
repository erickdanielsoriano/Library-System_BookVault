@php($memberIdPreview = $memberIdPreview ?? $member->member_id)
<form class="member-form" method="POST" action="{{ $member->exists ? route('members.update', $member) : route('members.store') }}" enctype="multipart/form-data">
    @csrf
    @if($member->exists) @method('PUT') @endif
    <div class="member-profile-upload">
        <div class="member-avatar-preview" data-member-avatar-preview>
            @if($member->avatar_path)
                <img src="{{ asset('storage/'.$member->avatar_path) }}" alt="{{ $member->full_name }} profile picture" data-member-avatar-image>
            @else
                <span data-member-avatar-fallback>{{ strtoupper(substr($member->full_name ?: 'M', 0, 1)) }}</span>
            @endif
        </div>
        <div class="member-profile-upload-copy">
            <label for="avatar">Profile picture</label>
            <p>Optional JPG, JPEG, or PNG image up to 2 MB.</p>
            <div class="member-profile-upload-actions">
                <label class="book-cover-upload-button" for="avatar">Choose Picture</label>
                @if($member->exists && $member->avatar_path)
                    <button class="book-secondary-button member-avatar-remove-button" type="button" data-member-avatar-remove>Remove</button>
                @endif
            </div>
            <input class="book-cover-file" id="avatar" type="file" name="avatar" accept="image/jpeg,image/png">
            <input type="hidden" name="remove_avatar" value="0" data-member-remove-avatar>
            @error('avatar')<small class="book-form-error">{{ $message }}</small>@enderror
        </div>
    </div>
    <div class="member-form-grid">
        <label for="member_id_preview">Member ID<input id="member_id_preview" name="member_id_preview" value="{{ $memberIdPreview }}" readonly></label>
        <label for="full_name">Full name<input id="full_name" name="full_name" value="{{ old('full_name', $member->full_name) }}" placeholder="Enter full name" required></label>
        <label for="email">Email address<input id="email" type="email" name="email" value="{{ old('email', $member->email) }}" placeholder="Optional"></label>
        <label for="phone">Phone number<input id="phone" name="phone" value="{{ old('phone', $member->phone) }}" placeholder="Optional"></label>
        <label for="joined_date">Join date<input id="joined_date" type="date" name="joined_date" value="{{ old('joined_date', $member->joined_date?->format('Y-m-d') ?? today()->format('Y-m-d')) }}" readonly></label>
        <label class="member-full-width" for="address">Address<textarea id="address" name="address" rows="1" placeholder="Optional">{{ old('address', $member->address) }}</textarea></label>
        <label for="status">Status<select id="status" name="status" required><option value="active" @selected(old('status', $member->status ?: 'active') === 'active')>Active</option><option value="inactive" @selected(old('status', $member->status) === 'inactive')>Inactive</option></select></label>
    </div>
    @foreach(['full_name','email','phone','address','status'] as $field)
        @error($field)<small class="member-form-error">{{ $message }}</small>@enderror
    @endforeach
    <div class="member-form-actions"><button class="members-add-button" type="submit"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12.5 9.5 17 19 7.5"/></svg>{{ $member->exists ? 'Save Changes' : 'Save Member' }}</button><a class="book-secondary-button" href="{{ $member->exists ? route('members.show',$member) : route('members.index') }}">Cancel</a></div>
</form>

@push('scripts')
    <script>
        (() => {
            const input = document.querySelector('#avatar');
            const preview = document.querySelector('[data-member-avatar-preview]');
            const removeButton = document.querySelector('[data-member-avatar-remove]');
            const removeInput = document.querySelector('[data-member-remove-avatar]');
            const fallback = @json(strtoupper(substr($member->full_name ?: 'M', 0, 1)));
            let objectUrl;

            input?.addEventListener('change', (event) => {
                const file = event.target.files?.[0];
                if (!file) {
                    return;
                }

                if (objectUrl) {
                    URL.revokeObjectURL(objectUrl);
                }

                objectUrl = URL.createObjectURL(file);
                preview.innerHTML = '<img data-member-avatar-image alt="Selected profile picture preview">';
                preview.querySelector('[data-member-avatar-image]').src = objectUrl;
                if (removeInput) {
                    removeInput.value = '0';
                }
            });

            removeButton?.addEventListener('click', () => {
                if (input) {
                    input.value = '';
                }
                if (removeInput) {
                    removeInput.value = '1';
                }
                if (preview) {
                    preview.innerHTML = '<span data-member-avatar-fallback>' + fallback + '</span>';
                }
            });
        })();
    </script>
@endpush
