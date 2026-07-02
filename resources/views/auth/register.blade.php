<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register – StudyMatch</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/register.css') }}">
</head>

<body>

    <div class="register-wrap">

        <!-- Brand -->
        <div class="brand">

            <div class="brand-box"></div>

            <h1>StudyMatch</h1>

            <p>
                Set up your account to start collaborating.
            </p>

        </div>

        <!-- Register Card -->
        <div class="register-card">

            {{-- Session Error --}}
            @if (session('error'))
                <div class="alert alert-danger mb-4">
                    <i class="bi bi-exclamation-circle-fill me-2"></i>
                    {{ session('error') }}
                </div>
            @endif

            {{-- Validation Error --}}
            @if ($errors->any())
                <div class="alert alert-danger mb-4">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register.store') }}" method="POST">

                @csrf

                <!-- ===================== -->
                <!-- FULL NAME -->
                <!-- ===================== -->

                <label class="field-label" for="nameInput">
                    Full Name
                </label>

                <div class="input-group-custom">

                    <i class="bi bi-person inp-icon"></i>

                    <input type="text" id="nameInput" name="name" class="@error('name') is-invalid @enderror"
                        placeholder="John Doe" autocomplete="name" value="{{ old('name') }}">

                </div>

                @error('name')
                    <span class="field-error d-block">
                        {{ $message }}
                    </span>
                @enderror


                <!-- ===================== -->
                <!-- EMAIL -->
                <!-- ===================== -->

                <label class="field-label mt-3" for="emailInput">
                    Email Address
                </label>

                <div class="input-group-custom">

                    <i class="bi bi-envelope inp-icon"></i>

                    <input type="email" id="emailInput" name="email" class="@error('email') is-invalid @enderror"
                        placeholder="scholar@university.edu" autocomplete="email" value="{{ old('email') }}">

                </div>

                @error('email')
                    <span class="field-error d-block">
                        {{ $message }}
                    </span>
                @enderror
                <!-- ===================== -->
                <!-- PASSWORD -->
                <!-- ===================== -->

                <label class="field-label mt-3" for="passInput">
                    Password
                </label>

                <div class="input-group-custom">

                    <i class="bi bi-lock inp-icon"></i>

                    <input type="password" id="passInput" name="password"
                        class="@error('password') is-invalid @enderror" placeholder="••••••••"
                        autocomplete="new-password">

                    <button class="toggle-pass" type="button" id="togglePass1">

                        <i class="bi bi-eye" id="eye1"></i>

                    </button>

                </div>

                @error('password')
                    <span class="field-error d-block">
                        {{ $message }}
                    </span>
                @enderror

                <!-- Password Strength -->

                <div class="strength-wrap" id="strengthWrap" style="display:none;">

                    <div class="strength-bars">

                        <div class="strength-bar" id="bar1"></div>

                        <div class="strength-bar" id="bar2"></div>

                        <div class="strength-bar" id="bar3"></div>

                        <div class="strength-bar" id="bar4"></div>

                    </div>

                    <span class="strength-label" id="strengthLabel">

                    </span>

                </div>


                <!-- ===================== -->
                <!-- CONFIRM PASSWORD -->
                <!-- ===================== -->

                <label class="field-label mt-3" for="confirmInput">

                    Confirm Password

                </label>

                <div class="input-group-custom">

                    <i class="bi bi-lock inp-icon"></i>

                    <input type="password" id="confirmInput" name="password_confirmation" placeholder="••••••••"
                        autocomplete="new-password">

                    <button class="toggle-pass" type="button" id="togglePass2">

                        <i class="bi bi-eye" id="eye2"></i>

                    </button>

                </div>

                <span class="field-error" id="confirmError">

                </span>


                <!-- ===================== -->
                <!-- REGISTER BUTTON -->
                <!-- ===================== -->

                <button class="btn-register mt-4" type="submit">

                    Register

                    <i class="bi bi-arrow-right"></i>

                </button>

            </form>

            <!-- ===================== -->
            <!-- DIVIDER -->
            <!-- ===================== -->

            <div class="divider">

                <hr>

                <span>

                    OR

                </span>

                <hr>

            </div>


            <!-- ===================== -->
            <!-- GOOGLE LOGIN -->
            <!-- ===================== -->

            <a href="{{ route('google.login') }}" class="btn-google text-decoration-none">

                <svg class="google-g" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">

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

                Register with Google

            </a>

        </div>


        <!-- ===================== -->
        <!-- FOOTER -->
        <!-- ===================== -->

        <p class="register-footer">

            Already have an account?

            <a href="{{ route('login') }}">

                Login

            </a>

        </p>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script src="{{ asset('assets/js/register.js') }}"></script>

</body>

</html>
