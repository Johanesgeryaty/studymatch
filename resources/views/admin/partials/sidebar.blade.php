<aside class="sidebar" id="sidebar">
  <div class="sidebar-brand">
    <div class="brand-circle"><i class="bi bi-book-fill"></i></div>
    <span>Admin Panel</span>
  </div>

  <nav class="sidebar-nav">
    <a href="{{route('admin.dashboard')}}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
      <i class="bi bi-grid-1x2"></i> Dashboard
    </a>
    <a href="{{route('admin.users.index')}}" class="nav-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
      <i class="bi bi-people"></i> Manajemen Pengguna
    </a>
    <a href="{{route('admin.skill-category.index')}}" class="nav-item {{ request()->routeIs('admin.skill-category.*') ? 'active' : '' }}">
      <i class="bi bi-layers"></i> Skill
    </a>
    <a href="#" class="nav-item {{ request()->routeIs('admin.matching.*') ? 'active' : '' }}">
      <i class="bi bi-shuffle"></i> Matching
    </a>
  </nav>

  <div class="sidebar-footer">
    <a href="{{ route('logout') }}"
       class="nav-item"
       style="color:#ef4444;"
       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
      <i class="bi bi-box-arrow-left"></i> Logout
    </a>
    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
      @csrf
    </form>
  </div>
</aside>
