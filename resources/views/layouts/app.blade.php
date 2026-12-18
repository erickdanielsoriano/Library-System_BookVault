<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title','BookVault')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/bookvault-dashboard.css') }}">
</head>
<body>
@auth
@php($dashboardNotifications = $dashboardNotifications ?? collect())
<div class="app-shell bookvault-dashboard-shell">
    <aside class="sidebar bookvault-sidebar">
        <a class="brand bookvault-dashboard-brand" href="{{ route('dashboard') }}">
            <svg class="dashboard-brand-mark" viewBox="0 0 64 46" aria-hidden="true"><path d="M32 39C24 32 17 29 7 29V7c10 0 18 3 25 10v22Z"/><path d="M32 39c8-7 15-10 25-10V7c-10 0-18 3-25 10v22Z"/><path d="M32 17v22"/></svg>
            <span class="dashboard-brand-copy"><strong>Book<span>Vault</span></strong><small>Your Knowledge. Your Vault.</small></span>
        </a>
        <nav class="dashboard-nav">
            <div class="nav-label">Workspace</div>
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg><span>Dashboard</span></a>
            <a class="nav-link {{ request()->routeIs('books.*') ? 'active' : '' }}" href="{{ route('books.index') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v16H6.5A2.5 2.5 0 0 0 4 21V5.5Z"/><path d="M4 5.5V21M8 7h8"/></svg><span>Books</span></a>
            <a class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3.5 7.5h6l2 2h9v9.5a2 2 0 0 1-2 2h-13a2 2 0 0 1-2-2v-11.5Z"/><path d="M3.5 7.5v-2a2 2 0 0 1 2-2h4l2 2h5.5"/></svg><span>Categories</span></a>
            <a class="nav-link {{ request()->routeIs('members.*') ? 'active' : '' }}" href="{{ route('members.index') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="8" r="3"/><path d="M3 20c.7-3.3 2.7-5 6-5s5.3 1.7 6 5M16 5.5a3 3 0 0 1 0 5.8M17 15c2.3.5 3.5 2.1 4 5"/></svg><span>Members</span></a>
            <a class="nav-link {{ request()->routeIs('borrowings.*') ? 'active' : '' }}" href="{{ route('borrowings.index') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 7h11l-3-3M17 17H6l3 3M18 7a7 7 0 0 1 1 8M6 17a7 7 0 0 1-1-8"/></svg><span>Transactions</span></a>
        </nav>
        <div class="sidebar-footer">
            <form class="sidebar-logout" method="POST" action="{{ route('logout') }}">@csrf<button class="sidebar-logout-button" type="submit"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 4H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h5"/><path d="M14 8l4 4-4 4M8 12h10"/></svg><span>Logout</span></button></form>
        </div>
    </aside>
    <main class="main-content bookvault-dashboard-content">
        <header class="topbar bookvault-dashboard-topbar">
            <div class="dashboard-heading"><span class="dashboard-date"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/></svg>{{ now()->format('l, F j, Y') }}</span><h1>@yield('heading', 'Dashboard')</h1><p>@yield('heading-subtitle', 'Welcome back, ' . auth()->user()->name . '!')</p></div>
            <div class="top-actions dashboard-actions">
                <div class="dashboard-utility">
                    <div class="dashboard-dropdown">
                        <button class="dashboard-notification dashboard-dropdown-toggle" type="button" aria-label="Notifications" aria-expanded="false" data-dropdown-toggle="notifications"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4"/></svg>@if($dashboardNotifications->where('is_read', false)->count())<b>{{ $dashboardNotifications->where('is_read', false)->count() }}</b>@endif</button>
                        <div class="dashboard-dropdown-panel notification-panel" data-dropdown-panel="notifications">
                            <div class="dropdown-panel-heading"><strong>Notifications</strong><span class="notification-actions"><form method="POST" action="{{ route('notifications.read-all') }}">@csrf<button type="submit">Mark All as Read</button></form><form method="POST" action="{{ route('notifications.clear-all') }}">@csrf<button type="submit">Clear All</button></form></span></div>
                            @forelse($dashboardNotifications as $notification)
                                <a class="notification-item {{ $notification['is_read'] ? 'is-read' : '' }}" href="{{ $notification['href'] }}"><span class="notification-icon notification-{{ $notification['type'] }}"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="8"/><path d="M12 8v5l3 2"/></svg></span><span><strong>{{ $notification['title'] }}</strong><small>{{ $notification['message'] }}</small><time>{{ $notification['date'] }}</time></span></a>
                            @empty
                                <p class="dropdown-empty">No notifications yet.</p>
                            @endforelse
                        </div>
                    </div>
                    <div class="dashboard-dropdown">
                        <button class="dashboard-user dashboard-profile-toggle dashboard-dropdown-toggle" type="button" aria-expanded="false" data-dropdown-toggle="profile">@if(auth()->user()->avatar_path)<img class="dashboard-user-avatar" src="{{ asset('storage/'.auth()->user()->avatar_path) }}" alt="{{ auth()->user()->name }}">@else<span class="dashboard-user-avatar">{{ strtoupper(substr(auth()->user()->name,0,1)) }}</span>@endif<strong>{{ auth()->user()->name }}</strong><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m7 10 5 5 5-5"/></svg></button>
                        <div class="dashboard-dropdown-panel profile-panel" data-dropdown-panel="profile"><div class="profile-panel-summary">@if(auth()->user()->avatar_path)<img class="dashboard-user-avatar" src="{{ asset('storage/'.auth()->user()->avatar_path) }}" alt="{{ auth()->user()->name }}">@else<span class="dashboard-user-avatar">{{ strtoupper(substr(auth()->user()->name,0,1)) }}</span>@endif<span><strong>{{ auth()->user()->name }}</strong><small>{{ auth()->user()->email }}</small><em>{{ ucfirst(auth()->user()->role) }}</em></span></div><a href="{{ route('profile') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="3"/><path d="M5 20c.8-3.5 3.1-5 7-5s6.2 1.5 7 5"/></svg>My Profile</a><a href="{{ route('settings') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v2M12 19v2M3 12h2M19 12h2M5.6 5.6 7 7M17 17l1.4 1.4M18.4 5.6 17 7M7 17l-1.4 1.4"/><circle cx="12" cy="12" r="4"/></svg>Account Settings</a><a href="{{ route('password.edit') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="5" y="10" width="14" height="10" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3M12 14v3"/></svg>Change Password</a><button class="profile-delete-account" type="button" data-delete-account-open><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 14h10l1-14M9 7V4h6v3"/></svg>Delete Account</button><form method="POST" action="{{ route('logout') }}">@csrf<button type="submit"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 4H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h5"/><path d="M14 8l4 4-4 4M8 12h10"/></svg>Logout</button></form></div>
                    </div>
                </div>
                <div class="dashboard-heading-action">@yield('top-actions')</div>
            </div>
        </header>
        <dialog class="delete-account-dialog" data-delete-account-dialog><form method="POST" action="{{ route('account.destroy') }}">@csrf @method('DELETE')<button class="dialog-close-button" type="button" data-delete-account-close aria-label="Close">&times;</button><span class="book-details-kicker">Destructive action</span><h2>Delete Account</h2><p>Are you sure you want to delete your account? This action is permanent and cannot be undone. Your account information will be removed from the system.</p><label for="delete-account-password">Current password<input id="delete-account-password" type="password" name="current_password" required autocomplete="current-password"></label>@error('current_password')<small class="account-error">{{ $message }}</small>@enderror<div class="dialog-actions"><button class="profile-delete-confirm" type="submit">Confirm Delete Account</button><button class="book-secondary-button" type="button" data-delete-account-close>Cancel</button></div></form></dialog>
@else
<main class="guest-page"><a class="brand" href="{{ route('login') }}"><span class="brand-mark">L</span><span>Library<span class="brand-muted">Hub</span></span></a>
@endauth
@if(session('success'))<div class="alert success">{{ session('success') }}</div>@endif @if(session('error'))<div class="alert error">{{ session('error') }}</div>@endif @if($errors->any())<div class="alert error">Please check the highlighted fields.</div>@endif @yield('content')
@auth</main></div>@else</main>@endauth
<script>
    document.querySelectorAll('[data-dropdown-toggle]').forEach((toggle) => {
        toggle.addEventListener('click', () => {
            const name = toggle.dataset.dropdownToggle;
            const panel = document.querySelector(`[data-dropdown-panel="${name}"]`);
            const isOpen = panel.classList.toggle('is-open');
            toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            document.querySelectorAll('.dashboard-dropdown-panel.is-open').forEach((other) => {
                if (other !== panel) other.classList.remove('is-open');
            });
        });
    });
    document.addEventListener('click', (event) => {
        if (!event.target.closest('.dashboard-dropdown')) {
            document.querySelectorAll('.dashboard-dropdown-panel.is-open').forEach((panel) => panel.classList.remove('is-open'));
        }
    });
    const deleteAccountDialog = document.querySelector('[data-delete-account-dialog]');
    document.querySelectorAll('[data-delete-account-open]').forEach((button) => button.addEventListener('click', () => deleteAccountDialog?.showModal()));
    document.querySelectorAll('[data-delete-account-close]').forEach((button) => button.addEventListener('click', () => deleteAccountDialog?.close()));
    @if($errors->has('current_password')) deleteAccountDialog?.showModal(); @endif
</script>
@stack('scripts')
</body>
</html>
