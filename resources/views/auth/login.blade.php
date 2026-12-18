<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign in | BookVault</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="bookvault-login">
    <header class="bookvault-header">
        <a class="bookvault-brand" href="{{ route('login') }}" aria-label="BookVault home">
            <svg class="bookvault-brand-mark" viewBox="0 0 64 46" aria-hidden="true">
                <path d="M32 39C24 32 17 29 7 29V7c10 0 18 3 25 10v22Z" />
                <path d="M32 39c8-7 15-10 25-10V7c-10 0-18 3-25 10v22Z" />
                <path d="M32 17v22" />
            </svg>
            <span>Book<span>Vault</span></span>
        </a>
    </header>

    <main class="bookvault-main">
        <section class="bookvault-intro" aria-labelledby="bookvault-title">
            <svg class="bookvault-hero-mark" viewBox="0 0 280 150" aria-hidden="true">
                <defs>
                    <linearGradient id="bookvault-book-gradient" x1="0" y1="0" x2="1" y2="1">
                        <stop offset="0" stop-color="#ff5b4d" />
                        <stop offset="1" stop-color="#b40025" />
                    </linearGradient>
                </defs>
                <path fill="url(#bookvault-book-gradient)" d="M140 119c-27-24-54-34-91-34V30c36 0 67 12 91 36v53Z" />
                <path fill="url(#bookvault-book-gradient)" d="M140 119c27-24 54-34 91-34V30c-36 0-67 12-91 36v53Z" />
                <path d="M140 66v53M44 86c38 0 68 12 96 33 28-21 58-33 96-33" fill="none" stroke="#ff314b" stroke-width="4" stroke-linecap="round" />
                <ellipse cx="140" cy="83" rx="128" ry="28" fill="none" stroke="#f01b3c" stroke-width="3" transform="rotate(-15 140 83)" />
            </svg>
            <h1 id="bookvault-title"><span>Book</span>Vault</h1>
            <p class="bookvault-tagline">YOUR KNOWLEDGE. YOUR VAULT.</p>
            <div class="bookvault-features">
                <div>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 19V5M4 6c3 0 5 1 8 3v10c-3-2-5-3-8-3V6Zm16 0c-3 0-5 1-8 3v10c3-2 5-3 8-3V6Z" /></svg>
                    <span>Browse<br>Books</span>
                </div>
                <div>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="3" /><path d="M5 20c.8-3.4 3.1-5 7-5s6.2 1.6 7 5" /></svg>
                    <span>Manage<br>Your Account</span>
                </div>
                <div>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 19V10M10 19V5M16 19v-7M22 19H2" /></svg>
                    <span>Track<br>Your Progress</span>
                </div>
            </div>
        </section>

        <section class="bookvault-card" aria-labelledby="sign-in-title">
            <svg class="bookvault-user-icon" viewBox="0 0 48 48" aria-hidden="true"><circle cx="24" cy="24" r="21" /><circle cx="24" cy="18" r="5" /><path d="M14 35c1.3-5 4.6-7.5 10-7.5S32.7 30 34 35" /></svg>
            <h2 id="sign-in-title">Sign In</h2>
            <p class="bookvault-lead">Access your library account</p>

            @if(session('success'))
                <div class="bookvault-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="bookvault-alert">{{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="bookvault-alert">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login.store') }}">
                @csrf
                <label class="bookvault-field">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2" /><path d="m4 7 8 6 8-6" /></svg>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="Email Address" autocomplete="email" required>
                </label>
                <label class="bookvault-field">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="5" y="10" width="14" height="10" rx="2" /><path d="M8 10V7a4 4 0 0 1 8 0v3M12 14v3" /></svg>
                    <input id="login-password" type="password" name="password" placeholder="Password" autocomplete="current-password" required>
                    <button type="button" class="bookvault-toggle" onclick="toggleBookVaultPassword()" aria-label="Show password">
                        <svg class="eye-show" viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 12s3.2-5 9.5-5 9.5 5 9.5 5-3.2 5-9.5 5-9.5-5-9.5-5Z" /><circle cx="12" cy="12" r="2.5" /></svg>
                        <svg class="eye-hide" viewBox="0 0 24 24" aria-hidden="true"><path d="m3 3 18 18M10.6 6.2C11.1 6.1 11.5 6 12 6c6.3 0 9.5 6 9.5 6a16 16 0 0 1-3.2 3.6M6.3 6.8C3.8 8.3 2.5 12 2.5 12s3.2 6 9.5 6c1 0 1.9-.2 2.7-.4" /><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2" /></svg>
                    </button>
                </label>
                <button class="bookvault-submit" type="submit"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M13 5h6v14h-6M3 12h13M10 8l4 4-4 4" /></svg> Sign In</button>
            </form>

            <div class="bookvault-or"><span></span><b>or</b><span></span></div>
            <a class="bookvault-create" href="{{ route('register') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="8" r="3" /><path d="M3 19c.7-3 2.7-5 6-5s5.3 2 6 5M18 11v6M15 14h6" /></svg> Create an Account</a>
            <p class="bookvault-register-prompt">Don&rsquo;t have an account? <a href="{{ route('register') }}">Create an Account</a></p>
        </section>
    </main>

    <footer class="bookvault-footer">
        <span>&copy; 2026 BookVault. All rights reserved.</span>
        <strong>DISCOVER <b>&bull;</b> READ <b>&bull;</b> MANAGE</strong>
    </footer>

    <script>
        function toggleBookVaultPassword() {
            const field = document.getElementById('login-password');
            const button = document.querySelector('.bookvault-toggle');
            const isHidden = field.type === 'password';

            field.type = isHidden ? 'text' : 'password';
            button.classList.toggle('is-visible', isHidden);
            button.setAttribute('aria-label', isHidden ? 'Hide password' : 'Show password');
        }
    </script>
</body>
</html>
