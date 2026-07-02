<!DOCTYPE html>
<html>

<head>
    <title>Dashboard Admin</title>
</head>

<body>

    <h1>Dashboard Admin</h1>

    <p>Selamat datang, {{ auth()->user()->name }}</p>

    <p>Email : {{ auth()->user()->email }}</p>

    <p>Role : {{ auth()->user()->role }}</p>

    <form action="{{ route('logout') }}" method="POST">

        @csrf

        <button>

            Logout

        </button>

    </form>

</body>

</html>
