<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In — SecureVault</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --bg: #0d1117; --bg2: #161b22; --bg3: #21262d;
            --border: #30363d; --txt: #e6edf3; --txt2: #8b949e;
            --green: #3fb950; --green-dim: rgba(63,185,80,0.1);
            --red: #f85149; --red-dim: rgba(248,81,73,0.1);
        }
        body {
            background: var(--bg);
            color: var(--txt);
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }
        .auth-wrap {
            width: 100%;
            max-width: 400px;
        }
        .auth-brand {
            text-align: center;
            margin-bottom: 32px;
        }
        .auth-brand-icon {
            width: 52px; height: 52px;
            background: var(--green-dim);
            border: 1px solid var(--green);
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 12px;
        }
        .auth-brand-name {
            font-size: 1.3rem;
            font-weight: 700;
            letter-spacing: -0.02em;
        }
        .auth-brand-sub {
            font-size: 0.8rem;
            color: var(--txt2);
            margin-top: 4px;
        }
        .auth-card {
            background: var(--bg2);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 28px;
        }
        .auth-title {
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 20px;
            color: var(--txt2);
        }
        .form-group { margin-bottom: 16px; }
        label {
            display: block;
            font-size: 0.78rem;
            font-weight: 500;
            color: var(--txt2);
            margin-bottom: 6px;
        }
        input[type="email"], input[type="password"], input[type="text"] {
            width: 100%;
            background: var(--bg3);
            border: 1px solid var(--border);
            color: var(--txt);
            border-radius: 8px;
            padding: 9px 14px;
            font-size: 0.88rem;
            font-family: inherit;
            outline: none;
            transition: border-color .2s;
        }
        input:focus { border-color: var(--green); }
        input::placeholder { color: var(--txt2); opacity: .6; }
        .remember-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
        }
        .remember-row input[type="checkbox"] { accent-color: var(--green); width: 14px; height: 14px; }
        .remember-row label { margin-bottom: 0; font-size: 0.82rem; }
        .btn-primary {
            width: 100%;
            background: var(--green);
            color: #0d1117;
            border: none;
            border-radius: 8px;
            padding: 10px;
            font-weight: 700;
            font-size: 0.88rem;
            font-family: inherit;
            cursor: pointer;
            transition: opacity .2s;
        }
        .btn-primary:hover { opacity: .85; }
        .auth-footer {
            text-align: center;
            margin-top: 20px;
            font-size: 0.8rem;
            color: var(--txt2);
        }
        .auth-footer a { color: var(--green); text-decoration: none; }
        .auth-footer a:hover { text-decoration: underline; }
        .alert-error {
            background: var(--red-dim);
            border: 1px solid var(--red);
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 0.8rem;
            color: var(--red);
            margin-bottom: 16px;
        }
        .forgot-link {
            display: block;
            text-align: right;
            font-size: 0.75rem;
            color: var(--txt2);
            text-decoration: none;
            margin-top: -10px;
            margin-bottom: 16px;
        }
        .forgot-link:hover { color: var(--txt); }
    </style>
</head>
<body>
<div class="auth-wrap">
    <div class="auth-brand">
        <div class="auth-brand-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--green)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
        </div>
        <div class="auth-brand-name">SecureVault</div>
        <div class="auth-brand-sub">Enterprise private cloud storage with multi-layered security</div>
    </div>

    <div class="auth-card">
        <div class="auth-title">Sign in to your account</div>



        @if($errors->any())
        <div class="alert-error">
            @foreach($errors->all() as $err)
            <div>{{ $err }}</div>
            @endforeach
        </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="form-group">
                <label for="email">Email Address</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="name@example.com">
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" required placeholder="••••••••">
            </div>
            @if (Route::has('password.request'))
            <a href="{{ route('password.request') }}" class="forgot-link">Forgot your password?</a>
            @endif
            <div class="remember-row">
                <input type="checkbox" id="remember_me" name="remember">
                <label for="remember_me">Remember me on this device</label>
            </div>
            <button type="submit" class="btn-primary">Sign In</button>
        </form>
    </div>

    @if (Route::has('register'))
    <div class="auth-footer">
        Don't have an account? <a href="{{ route('register') }}">Register now</a>
    </div>
    @endif
</div>
</body>
</html>
