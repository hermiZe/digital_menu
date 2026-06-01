<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Yene Digital Menu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f5f5f5;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .card {
            background: white;
            border-radius: 24px;
            box-shadow: 0 8px 40px rgba(0, 0, 0, 0.08);
            width: 100%;
            max-width: 420px;
            padding: 40px;
        }

        .brand {
            text-align: center;
            margin-bottom: 32px;
        }

        .brand-icon {
            width: 64px;
            height: 64px;
            background: #fee2e2;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
            font-size: 28px;
        }

        .brand h1 {
            font-size: 22px;
            font-weight: 800;
            color: #1f2937;
            margin-bottom: 4px;
        }

        .brand p {
            font-size: 13px;
            color: #9ca3af;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 6px;
        }

        .form-input {
            width: 100%;
            padding: 11px 14px;
            border: 1.5px solid #e5e7eb;
            border-radius: 12px;
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s;
            background: #f9fafb;
            color: #1f2937;
        }

        .form-input:focus {
            border-color: #dc2626;
            background: white;
        }

        .form-input.error {
            border-color: #dc2626;
        }

        .error-msg {
            font-size: 12px;
            color: #dc2626;
            margin-top: 4px;
        }

        .remember-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .remember-label {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 13px;
            color: #6b7280;
            cursor: pointer;
        }

        .remember-label input {
            accent-color: #dc2626;
            width: 15px;
            height: 15px;
        }

        .forgot-link {
            font-size: 13px;
            color: #dc2626;
            text-decoration: none;
            font-weight: 500;
        }

        .forgot-link:hover {
            text-decoration: underline;
        }

        .submit-btn {
            width: 100%;
            padding: 13px;
            background: #dc2626;
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.2s;
            margin-bottom: 16px;
        }

        .submit-btn:hover {
            background: #b91c1c;
        }

        .divider {
            text-align: center;
            font-size: 13px;
            color: #9ca3af;
            margin-bottom: 16px;
            position: relative;
        }

        .divider::before,
        .divider::after {
            content: '';
            position: absolute;
            top: 50%;
            width: 42%;
            height: 1px;
            background: #f3f4f6;
        }

        .divider::before {
            left: 0;
        }

        .divider::after {
            right: 0;
        }

        .register-link {
            text-align: center;
            font-size: 13px;
            color: #6b7280;
        }

        .register-link a {
            color: #dc2626;
            font-weight: 600;
            text-decoration: none;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        .alert-error {
            background: #fee2e2;
            border: 1px solid #fca5a5;
            color: #991b1b;
            padding: 12px 14px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 16px;
        }
    </style>
</head>

<body>

    <div class="card">

        {{-- BRAND --}}
        <div class="brand">
            <div class="brand-icon">🍽️</div>
            <h1>Yene Digital Menu</h1>
            <p>Sign in to manage your restaurant</p>
        </div>

        {{-- SESSION ERROR --}}
        @if (session('status'))
            <div class="alert-error">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            {{-- EMAIL --}}
            <div class="form-group">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}"
                    class="form-input {{ $errors->has('email') ? 'error' : '' }}" placeholder="you@example.com" required
                    autofocus>
                @error('email')
                    <p class="error-msg">{{ $message }}</p>
                @enderror
            </div>

            {{-- PASSWORD --}}
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-input {{ $errors->has('password') ? 'error' : '' }}"
                    placeholder="••••••••" required>
                @error('password')
                    <p class="error-msg">{{ $message }}</p>
                @enderror
            </div>

            {{-- REMEMBER + FORGOT --}}
            <div class="remember-row">
                <label class="remember-label">
                    <input type="checkbox" name="remember">
                    Remember me
                </label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="forgot-link">
                        Forgot password?
                    </a>
                @endif
            </div>

            {{-- SUBMIT --}}
            <button type="submit" class="submit-btn">
                Sign In
            </button>

            <div class="divider">or</div>

            <div class="register-link">
                Don't have an account?
                <a href="{{ route('register') }}">Create one</a>
            </div>

        </form>

    </div>

</body>

</html>
