<div class="topbar">
  <div class="d-flex align-items-center">
    <button class="hamburger" id="hamburgerBtn" onclick="openSidebar()">
      <i class="bi bi-list"></i>
    </button>
    <div class="breadcrumb-row">
      <i class="bi bi-book"></i>
      <span>/</span>
      <span class="current">@yield('breadcrumb', 'Halaman')</span>
    </div>
  </div>
  <div class="admin-pill">
    <div class="admin-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</div>
    <span>{{ auth()->user()->name ?? 'Admin' }}</span>
  </div>
</div>
