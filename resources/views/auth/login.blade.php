<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login – StudyMatch</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/login.css') }}">
</head>

<body>

    <div class="login-wrap">

        <!-- Brand -->
        <div class="brand">

            <div class="brand-icon">

                <svg viewBox="0 0 72 72" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <ellipse cx="36" cy="54" rx="24" ry="8" fill="#3730d4"
                        opacity=".25" />
                    <path d="M12 36l24-10 24 10-24 10L12 36z" fill="#3730d4" opacity=".55" />
                    <path d="M12 24l24-10 24 10-24 10L12 24z" fill="#3730d4" />
                    <path d="M28 20l8-3.3 8 3.3-8 3.3-8-3.3z" fill="white" opacity=".35" />
                </svg>

            </div>

            <h1>StudyMatch</h1>

        </div>

        <form class="login-card" action="{{ route('login.process') }}" method="POST">

            @csrf

            {{-- Error Login --}}
            @if (session('error'))
                <div class="alert alert-danger">

                    <i class="bi bi-exclamation-circle-fill me-2"></i>

                    {{ session('error') }}

                </div>
            @endif

            <!-- Email -->
            <label class="field-label" for="emailInput">

                Email Address

            </label>

            <div class="input-group-custom">

                <i class="bi bi-at inp-icon"></i>

                <input type="email" id="emailInput" name="email" value="{{ old('email') }}"
                    placeholder="name@university.edu" autocomplete="email" class="@error('email') is-invalid @enderror">

            </div>

            @error('email')
                <small class="text-danger d-block mt-1">

                    {{ $message }}

                </small>
            @enderror

            <!-- Password -->
            <div class="field-row mt-3">

                <label class="field-label mb-0" for="passInput">

                    Password

                </label>

                <a href="#" class="forgot-link">

                    Forgot Password?

                </a>

            </div>

            <div class="input-group-custom">

                <i class="bi bi-lock inp-icon"></i>

                <input type="password" id="passInput" name="password" placeholder="••••••••"
                    autocomplete="current-password" class="@error('password') is-invalid @enderror">

                <button class="toggle-pass" id="togglePass" type="button">

                    <i class="bi bi-eye" id="eyeIcon"></i>

                </button>

            </div>

            @error('password')
                <small class="text-danger d-block mt-1">

                    {{ $message }}

                </small>
            @enderror

            <button class="btn-login" id="loginBtn" type="submit">

                Login to Account

                <i class="bi bi-arrow-right"></i>

            </button>

            <div class="divider">

                <hr>

                <span>

                    OR CONTINUE WITH

                </span>

                <hr>

            </div>

            <a href="{{ route('google.login') }}" class="btn-google text-decoration-none">

                <svg class="google-g" viewBox="0 0 24 24">

                    <path
                        d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"
                        fill="#4285F4" />

                    <path
                        d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"
                        fill="#34A853" />

                    <path
                        d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l3.66-2.84z"
                        fill="#FBBC05" />

                    <path
                        d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"
                        fill="#EA4335" />

                </svg>

                <span>Masuk dengan Google</span>

            </a>

        </form>

        <p class="login-footer">

            Don't have an account yet?

            <a href="{{ route('register') }}">

                Create an account

            </a>

        </p>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script src="{{ asset('assets/js/login.js') }}"></script>

</body>

</html>
