<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'Study Match Admin')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />

    <link href="{{ asset('assets/css/admin/admin-users.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/css/admin/topbar.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/css/admin/sidebar.css') }}" rel="stylesheet" />


    @stack('styles')
</head>

<body>

    @include('admin.partials.sidebar')

    <!-- Overlay (mobile) -->
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

    <div class="main">

        @include('admin.partials.topbar')

        <div class="content">
            @yield('content')
        </div><!-- /content -->

    </div><!-- /main -->

    @stack('modals')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('assets/js/admin/sidebar.js') }}"></script>

    @stack('scripts')
</body>

</html>
