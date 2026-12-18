<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create account | BookVault</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/bookvault-register.css') }}">
</head>
<body class="register-page bookvault-register">
    <main class="register-card">
        <div class="register-header">
            <a class="register-brand" href="{{ route('login') }}" aria-label="BookVault home">
                <svg class="register-brand-mark" viewBox="0 0 64 46" aria-hidden="true">
                    <path d="M32 39C24 32 17 29 7 29V7c10 0 18 3 25 10v22Z" />
                    <path d="M32 39c8-7 15-10 25-10V7c-10 0-18 3-25 10v22Z" />
                    <path d="M32 17v22" />
                </svg>
                <span>Book<span>Vault</span></span>
            </a>
            <svg class="register-icon" viewBox="0 0 48 48" aria-hidden="true"><circle cx="24" cy="24" r="21" /><circle cx="24" cy="18" r="5" /><path d="M14 35c1.3-5 4.6-7.5 10-7.5S32.7 30 34 35" /></svg>
            <h1>Create an Account</h1>
            <p>Join our library community</p>
        </div>

        @if($errors->any())
            <div class="register-alert">Please check the highlighted fields.</div>
        @endif

        <form method="POST" action="{{ route('register.store') }}" id="register-form" novalidate>
            @csrf
            <label class="register-input">
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="7" r="3.5" /><path d="M5 20a7 7 0 0 1 14 0" /></svg>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Full Name" autocomplete="name" required>
            </label>
            @error('name')<small class="field-error">{{ $message }}</small>@enderror

            <label class="register-input">
                <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2" /><path d="m4 7 8 6 8-6" /></svg>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="Email Address" autocomplete="email" required>
            </label>
            @error('email')<small class="field-error">{{ $message }}</small>@enderror

            <label class="register-input">
                <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="5" y="10" width="14" height="10" rx="2" /><path d="M8 10V7a4 4 0 0 1 8 0v3M12 14v3" /></svg>
                <input id="register-password" type="password" name="password" placeholder="Password" autocomplete="new-password" minlength="8" required>
                <button type="button" class="register-toggle" onclick="toggleRegisterPassword('register-password', this)" aria-label="Show password"><svg class="eye-show" viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 12s3.2-5 9.5-5 9.5 5 9.5 5-3.2 5-9.5 5-9.5-5-9.5-5Z" /><circle cx="12" cy="12" r="2.5" /></svg><svg class="eye-hide" viewBox="0 0 24 24" aria-hidden="true"><path d="m3 3 18 18M10.6 6.2C11.1 6.1 11.5 6 12 6c6.3 0 9.5 6 9.5 6a16 16 0 0 1-3.2 3.6M6.3 6.8C3.8 8.3 2.5 12 2.5 12s3.2 6 9.5 6c1 0 1.9-.2 2.7-.4" /><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2" /></svg></button>
            </label>
            <small class="field-error" id="register-password-error" hidden>Password must contain at least 8 characters.</small>

            <label class="register-input">
                <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="5" y="10" width="14" height="10" rx="2" /><path d="M8 10V7a4 4 0 0 1 8 0v3M12 14v3" /></svg>
                <input id="register-password-confirmation" type="password" name="password_confirmation" placeholder="Confirm Password" autocomplete="new-password" minlength="8" required>
                <button type="button" class="register-toggle" onclick="toggleRegisterPassword('register-password-confirmation', this)" aria-label="Show password"><svg class="eye-show" viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 12s3.2-5 9.5-5 9.5 5 9.5 5-3.2 5-9.5 5-9.5-5-9.5-5Z" /><circle cx="12" cy="12" r="2.5" /></svg><svg class="eye-hide" viewBox="0 0 24 24" aria-hidden="true"><path d="m3 3 18 18M10.6 6.2C11.1 6.1 11.5 6 12 6c6.3 0 9.5 6 9.5 6a16 16 0 0 1-3.2 3.6M6.3 6.8C3.8 8.3 2.5 12 2.5 12s3.2 6 9.5 6c1 0 1.9-.2 2.7-.4" /><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2" /></svg></button>
            </label>
            <small class="field-error" id="register-confirmation-error" hidden>Passwords must match.</small>

            <button class="register-submit" type="submit"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="8" r="3" /><path d="M3 19c.7-3 2.7-5 6-5s5.3 2 6 5M18 11v6M15 14h6" /></svg> Create Account</button>
        </form>
        <p class="register-footer">Already have an account? <a href="{{ route('login') }}">Sign In</a></p>
    </main>

    <script>
        function toggleRegisterPassword(fieldId, button) {
            const field = document.getElementById(fieldId);
            const isHidden = field.type === 'password';

            field.type = isHidden ? 'text' : 'password';
            button.classList.toggle('is-visible', isHidden);
            button.setAttribute('aria-label', isHidden ? 'Hide password' : 'Show password');
        }

        document.getElementById('register-form').addEventListener('submit', function (event) {
            const password = document.getElementById('register-password');
            const confirmation = document.getElementById('register-password-confirmation');
            const passwordError = document.getElementById('register-password-error');
            const confirmationError = document.getElementById('register-confirmation-error');
            const passwordTooShort = password.value.length < 8;
            const passwordsDiffer = password.value !== confirmation.value;

            passwordError.hidden = !passwordTooShort;
            confirmationError.hidden = !passwordsDiffer;
            password.setAttribute('aria-invalid', passwordTooShort ? 'true' : 'false');
            confirmation.setAttribute('aria-invalid', passwordsDiffer ? 'true' : 'false');

            if (passwordTooShort || passwordsDiffer) {
                event.preventDefault();
                (passwordTooShort ? password : confirmation).focus();
            }
        });
    </script>
</body>
</html>
