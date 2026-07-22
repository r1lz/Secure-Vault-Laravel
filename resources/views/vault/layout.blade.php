<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SecureVault') — SecureVault</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg: #0d1117;
            --bg2: #161b22;
            --bg3: #21262d;
            --border: #30363d;
            --txt: #e6edf3;
            --txt2: #8b949e;
            --green: #3fb950;
            --green-dim: rgba(63,185,80,0.12);
            --red: #f85149;
            --red-dim: rgba(248,81,73,0.1);
            --yellow: #d29922;
            --blue: #58a6ff;
            --radius: 10px;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--txt);
            min-height: 100vh;
        }

        /* NAV */
        nav {
            background: var(--bg2);
            border-bottom: 1px solid var(--border);
            padding: 0 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 60px;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .nav-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 700;
            font-size: 1.05rem;
            color: var(--txt);
            text-decoration: none;
        }

        .nav-brand-icon {
            width: 30px;
            height: 30px;
            background: var(--green-dim);
            border: 1px solid var(--green);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 20px;
            font-size: 0.875rem;
        }

        .nav-user {
            color: var(--txt2);
        }

        .nav-link {
            color: var(--txt2);
            text-decoration: none;
            transition: color .2s;
        }

        .nav-link:hover { color: var(--txt); }

        .btn-logout {
            background: none;
            border: 1px solid var(--border);
            color: var(--txt2);
            padding: 5px 14px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.82rem;
            font-family: inherit;
            transition: all .2s;
        }

        .btn-logout:hover {
            border-color: var(--red);
            color: var(--red);
        }

        /* MAIN */
        .container {
            max-width: 960px;
            margin: 0 auto;
            padding: 32px 24px;
        }

        /* ALERTS */
        .alert {
            padding: 12px 16px;
            border-radius: var(--radius);
            font-size: 0.875rem;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-success {
            background: var(--green-dim);
            border: 1px solid rgba(63,185,80,0.3);
            color: var(--green);
        }

        .alert-error {
            background: var(--red-dim);
            border: 1px solid rgba(248,81,73,0.3);
            color: var(--red);
        }

        /* BUTTONS */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 0.85rem;
            font-family: inherit;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
            border: 1px solid transparent;
            transition: all .2s;
        }

        .btn-primary {
            background: var(--green);
            color: #0d1117;
            border-color: var(--green);
        }

        .btn-primary:hover { opacity: 0.88; }

        .btn-secondary {
            background: var(--bg3);
            color: var(--txt2);
            border-color: var(--border);
        }

        .btn-secondary:hover { color: var(--txt); border-color: #484f57; }

        .btn-danger {
            background: var(--red-dim);
            color: var(--red);
            border-color: rgba(248,81,73,0.3);
        }

        .btn-danger:hover { background: rgba(248,81,73,0.2); }

        .btn-sm { padding: 5px 10px; font-size: 0.78rem; }

        /* FORM */
        .form-group { margin-bottom: 16px; }

        label {
            display: block;
            font-size: 0.82rem;
            font-weight: 500;
            color: var(--txt2);
            margin-bottom: 6px;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="number"],
        input[type="file"],
        textarea,
        select {
            width: 100%;
            background: var(--bg3);
            border: 1px solid var(--border);
            border-radius: 6px;
            color: var(--txt);
            padding: 9px 12px;
            font-size: 0.875rem;
            font-family: inherit;
            outline: none;
            transition: border-color .2s;
        }

        input::placeholder { color: var(--txt2); opacity: .6; }
        input:focus, textarea:focus, select:focus { border-color: var(--green); }

        .form-error {
            color: var(--red);
            font-size: 0.78rem;
            margin-top: 4px;
        }

        /* TABLE */
        .table-wrap { overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.875rem;
        }

        thead th {
            text-align: left;
            padding: 10px 14px;
            color: var(--txt2);
            font-weight: 500;
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: .05em;
            border-bottom: 1px solid var(--border);
        }

        tbody tr { border-bottom: 1px solid var(--border); transition: background .15s; }
        tbody tr:hover { background: var(--bg3); }
        tbody td { padding: 12px 14px; vertical-align: middle; }
        tbody tr:last-child { border-bottom: none; }

        .mono { font-family: 'JetBrains Mono', monospace; font-size: 0.82rem; }

        /* BADGE */
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 2px 8px;
            border-radius: 100px;
            font-size: 0.72rem;
            font-weight: 600;
            font-family: 'JetBrains Mono', monospace;
        }

        .badge-green { background: var(--green-dim); color: var(--green); border: 1px solid rgba(63,185,80,.2); }
        .badge-blue  { background: rgba(88,166,255,.1); color: var(--blue); border: 1px solid rgba(88,166,255,.2); }
        .badge-red   { background: var(--red-dim); color: var(--red); border: 1px solid rgba(248,81,73,.2); }

        /* CARD */
        .card {
            background: var(--bg2);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 24px;
        }

        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
        }

        .page-title { font-size: 1.35rem; font-weight: 700; }
        .page-subtitle { color: var(--txt2); font-size: 0.875rem; margin-top: 4px; }

        /* EMPTY STATE */
        .empty-state {
            text-align: center;
            padding: 48px 24px;
            color: var(--txt2);
        }

        .empty-state-icon { font-size: 3rem; margin-bottom: 16px; }
        .empty-state h3 { font-size: 1rem; color: var(--txt); margin-bottom: 8px; }

        /* SIGNED URL BOX */
        .url-box {
            background: var(--bg3);
            border: 1px solid var(--green);
            border-radius: 8px;
            padding: 14px 16px;
            margin-bottom: 20px;
        }

        .url-box-title {
            font-size: 0.78rem;
            color: var(--green);
            font-weight: 600;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .url-box-content {
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.75rem;
            color: var(--txt2);
            word-break: break-all;
            line-height: 1.5;
        }

        .url-box-note {
            font-size: 0.75rem;
            color: var(--yellow);
            margin-top: 8px;
        }

        /* MODAL OVERLAY — shared across pages */
        .link-modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,.65);
            z-index: 100;
            align-items: center;
            justify-content: center;
        }
        .link-modal-overlay.active { display: flex; }
        .link-modal {
            background: var(--bg2);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 28px;
            width: 420px;
            max-width: 90vw;
        }
        .link-modal-title { font-weight: 700; font-size: 1rem; margin-bottom: 6px; }
        .link-modal-sub   { font-size: .8rem; color: var(--txt2); margin-bottom: 18px; }
        .modal-actions    { display: flex; gap: 10px; margin-top: 18px; justify-content: flex-end; }
        
        .mobile-toggle {
            display: none;
            background: none;
            border: none;
            color: var(--txt);
            font-size: 1.5rem;
            cursor: pointer;
        }

        /* MOBILE RESPONSIVE */
        @media (max-width: 600px) {
            nav { padding: 0 16px; position: relative; }
            .mobile-toggle { display: block; }
            .nav-right {
                display: none;
                flex-direction: column;
                align-items: flex-start;
                position: absolute;
                top: 60px;
                left: 0;
                right: 0;
                background: var(--bg2);
                border-bottom: 1px solid var(--border);
                padding: 16px 24px;
                gap: 16px;
                box-shadow: 0 10px 15px -3px rgba(0,0,0,0.5);
            }
            .nav-right.active { display: flex; }
            .btn-logout { width: 100%; text-align: left; padding: 8px 14px; }
            .container { padding: 20px 16px; }
        }
    </style>
    @stack('styles')
</head>
<body>

<nav>
    <a href="{{ route('vault.index') }}" class="nav-brand">
        <div class="nav-brand-icon">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="var(--green)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
        </div>
        SecureVault
    </a>
    <button class="mobile-toggle" onclick="document.getElementById('navMenu').classList.toggle('active')">☰</button>
    <div class="nav-right" id="navMenu">
        <a href="{{ route('vault.index') }}" class="nav-link">🏠 Home</a>
        @if(auth()->user()->role === 'admin')
            <a href="{{ route('admin.dashboard') }}" class="nav-link" style="color: var(--yellow);">⚙️ Admin</a>
        @endif
        <a href="{{ route('profile.edit') }}" class="nav-link">👤 Profile</a>
        <form action="{{ route('logout') }}" method="POST" style="width: 100%;">
            @csrf
            <button type="submit" class="btn-logout">🚪 Logout</button>
        </form>
    </div>
</nav>

<div class="container">


    @if(session('success'))
        <div class="alert alert-success">✓ {{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">✕ {{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">
            <div>
                @foreach($errors->all() as $err)
                    <div>✕ {{ $err }}</div>
                @endforeach
            </div>
        </div>
    @endif

    @yield('content')
</div>

@stack('scripts')
</body>
</html>
