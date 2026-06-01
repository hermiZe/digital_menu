<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register — Yene Digital Menu</title>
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
            margin-top: 4px;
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

        .login-link {
            text-align: center;
            font-size: 13px;
            color: #6b7280;
        }

        .login-link a {
            color: #dc2626;
            font-weight: 600;
            text-decoration: none;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        .hint {
            font-size: 11px;
            color: #9ca3af;
            margin-top: 4px;
        }
    </style>
</head>

<body>

    <div class="card">

        {{-- BRAND --}}
        <div class="brand">
            <div class="brand-icon">🍽️</div>
            <h1>Yene Digital Menu</h1>
            <p>Create your restaurant owner account</p>
        </div>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            {{-- NAME --}}
            <div class="form-group">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" value="{{ old('name') }}"
                    class="form-input {{ $errors->has('name') ? 'error' : '' }}" placeholder="Your full name" required
                    autofocus>
                @error('name')
                    <p class="error-msg">{{ $message }}</p>
                @enderror
            </div>

            {{-- EMAIL --}}
            <div class="form-group">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}"
                    class="form-input {{ $errors->has('email') ? 'error' : '' }}" placeholder="you@example.com"
                    required>
                @error('email')
                    <p class="error-msg">{{ $message }}</p>
                @enderror
            </div>

            {{-- PASSWORD --}}
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-input {{ $errors->has('password') ? 'error' : '' }}"
                    placeholder="Min. 8 characters" required>
                <p class="hint">At least 8 characters</p>
                @error('password')
                    <p class="error-msg">{{ $message }}</p>
                @enderror
            </div>

            {{-- CONFIRM PASSWORD --}}
            <div class="form-group">
                <label class="form-label">Confirm Password</label>
                <input type="password" name="password_confirmation" class="form-input"
                    placeholder="Repeat your password" required>
            </div>

            {{-- SUBMIT --}}
            <button type="submit" class="submit-btn">
                Create Account
            </button>

            <div class="divider">or</div>

            <div class="login-link">
                Already have an account?
                <a href="{{ route('login') }}">Sign in</a>
            </div>

        </form>

    </div>

</body>

</html>
