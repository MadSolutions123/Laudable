
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | Laudable International</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background: #f3f6f4;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            background: white;
            border-radius: 18px;
            padding: 38px;
            box-shadow: 0 15px 50px rgba(0,0,0,.08);
        }

        .brand-icon {
            width: 65px;
            height: 65px;
            background: #083419;
            color: white;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 30px;
        }

        .btn-login {
            background: #083419;
            color: white;
            border: none;
            padding: 13px;
            font-weight: 600;
        }

        .btn-login:hover {
            background: #0d4a23;
            color: white;
        }

        .form-control {
            padding: 12px;
        }
    </style>
</head>

<body>

<div class="login-card">

    <div class="brand-icon">
        <i class="bi bi-shield-lock"></i>
    </div>

    <h4 class="text-center fw-bold mb-1">
        LAUDABLE INTERNATIONAL
    </h4>

    <p class="text-center text-muted mb-4">
        Sign in to your management system
    </p>

    @if($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login.submit') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-semibold">
                Email Address
            </label>

            <input
                type="email"
                name="email"
                class="form-control"
                value="{{ old('email') }}"
                placeholder="Enter your email"
                autocomplete="username"
                required
                autofocus
            >
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">
                Password
            </label>

            <input
                type="password"
                name="password"
                class="form-control"
                placeholder="Enter your password"
                autocomplete="current-password"
                required
            >
        </div>

        <button type="submit" class="btn btn-login w-100">
            <i class="bi bi-box-arrow-in-right me-2"></i>
            Sign In
        </button>
    </form>

    <p class="text-center text-muted small mt-4 mb-0">
        Authorized personnel only
    </p>

</div>

</body>
</html>
