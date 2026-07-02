<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>@yield('title', 'StudyMatch')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('assets/css/mahasiswa/discover/discover.css') }}">

    @stack('styles')
</head>

<body>

    <!-- Navbar -->
    <nav class="sm-navbar">
        <div class="sm-navbar-left">
            <div class="sm-brand">
                <div class="sm-brand-icon">
                    <i class="bi bi-mortarboard-fill"></i>
                </div>
                <span class="sm-brand-text">StudyMatch</span>
            </div>
        </div>

        <div class="sm-navbar-center">
            <a href="{{ route('discover') }}"
                class="sm-nav-link {{ request()->routeIs('discover') || request()->routeIs('discover.*') ? 'active' : '' }}">Discover</a>
            <a href="{{ route('profile.create') }}" class="sm-nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">Profile</a>
        </div>

        <div class="sm-navbar-right">
            <div class="sm-nav-notif">
                <i class="bi bi-bell"></i>
                <span class="sm-notif-badge" id="notifBadge" style="display:none;"></span>
            </div>
            
            <div class="dropdown">
                <div class="sm-nav-avatar dropdown-toggle" id="avatarDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                    @php
                        $initials = collect(explode(' ', Auth::user()->name))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->join('');
                    @endphp
                    @if(Auth::user()->mahasiswa && Auth::user()->mahasiswa->foto)
                        <img src="{{ asset('storage/' . Auth::user()->mahasiswa->foto) }}" alt="Avatar" />
                    @else
                        <span>{{ $initials }}</span>
                    @endif
                </div>
                <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="avatarDropdown" style="border: 1px solid #e8e8e8; border-radius: 12px;">
                    <li><h6 class="dropdown-header" style="font-weight: 700; color: #1a1a2e;">{{ Auth::user()->name }}</h6></li>
                    <li><a class="dropdown-item" href="{{ route('profile.create') }}" style="font-size: 14px; color: #555;"><i class="bi bi-person me-2"></i> Profile</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST" style="margin: 0;" class="px-2">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-sm w-100 d-flex align-items-center justify-content-center gap-2" style="border-radius: 8px;">
                                <i class="bi bi-box-arrow-right"></i> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="sm-main">

        <!-- Sidebar -->
        <aside class="sm-sidebar" id="sidebarPanel">

            <div class="sm-sidebar-tabs">
                <button class="sm-tab active" id="tabMatches" onclick="switchTab('matches')">Matches</button>
                <button class="sm-tab" id="tabRequests" onclick="switchTab('requests')">
                    Requests <span class="sm-tab-badge" id="requestBadge" style="display:none;">0</span>
                </button>
            </div>

            <!-- Matches List -->
            <div class="sm-sidebar-content" id="matchesList">
                <div class="sm-sidebar-label" id="matchesCount">0 MUTUAL</div>
                <div id="matchesContainer">
                    <div class="sm-sidebar-empty">Belum ada match</div>
                </div>
            </div>

            <!-- Requests List -->
            <div class="sm-sidebar-content" id="requestsList" style="display:none;">
                <div class="sm-sidebar-label">AWAITING YOUR APPROVAL</div>
                <div id="requestsContainer">
                    <div class="sm-sidebar-empty">Tidak ada request</div>
                </div>
            </div>

        </aside>

        <!-- Content Area -->
        <div class="sm-content">
            @yield('content')
        </div>

    </div>

    @stack('modals')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')
</body>

</html>
