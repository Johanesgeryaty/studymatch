@extends('admin.layouts.admin')

@section('title', 'Manajemen Pengguna – Study Match Admin')
@section('breadcrumb', 'Manajemen Pengguna')

@section('content')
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

@endsection
