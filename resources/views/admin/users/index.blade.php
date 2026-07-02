@extends('admin.layouts.admin')

@section('title', 'Manajemen Pengguna – Study Match Admin')
@section('breadcrumb', 'Manajemen Pengguna')

@section('content')

    <!-- Page header -->
    <div class="page-header">
        <div>
            <h1>Manajemen Pengguna</h1>
            <p>

                {{ $users->total() }}

                pengguna terdaftar

            </p>
        </div>
        <button type="button" class="btn-add" onclick="openAddUserModal()">

            <i class="bi bi-plus-lg"></i>
            Tambah Pengguna

        </button>
    </div>

    <!-- Table card -->
    @if (session('success'))
        <div class="alert alert-success">

            {{ session('success') }}

        </div>
    @endif
    <div class="table-card">

        <!-- Search -->
        <form method="GET" action="{{ route('admin.users.index') }}">
            <div class="search-wrap">

                <div class="search-input-group">

                    <i class="bi bi-search"></i>

                    <input type="text" name="search" placeholder="Cari nama atau email..."
                        value="{{ request('search') }}">

                    <button type="submit" class="btn-search">

                        Cari

                    </button>

                </div>

            </div>
        </form>

        <!-- Table -->
        <div class="table-responsive">
            <table class="user-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>PENGGUNA</th>
                        <th>SKILLS</th>
                        <th>BERGABUNG</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>

                    @forelse($users as $user)

                        <tr>

                            <td>

                                USR-{{ str_pad($user->id, 3, '0', STR_PAD_LEFT) }}

                            </td>

                            <td>

                                <div class="user-cell">

                                    <div class="user-avatar av-{{ ($user->id % 7) + 1 }}">

                                        {{ strtoupper(substr($user->name, 0, 1)) }}

                                    </div>

                                    <div>

                                        <div class="user-name">

                                            {{ $user->name }}

                                        </div>

                                        <div class="user-email">

                                            {{ $user->email }}

                                        </div>

                                    </div>

                                </div>

                            </td>

                            <td>

                                @if ($user->role == 'mahasiswa')
                                    @forelse($user->mahasiswa?->userSkills->take(2) ?? [] as $skill)
                                        <span class="skill-chip">

                                            {{ $skill->skillCategory->skill_category_name }}

                                        </span>

                                    @empty

                                        -
                                    @endforelse
                                @else
                                    -
                                @endif

                            </td>

                            <td>

                                {{ $user->created_at->format('d M Y') }}

                            </td>

                            <td class="td-action" onclick="event.stopPropagation()">

                                {{-- Edit hanya admin --}}
                                @if ($user->role == 'admin')
                                    <button type="button" class="btn-action btn-edit" data-id="{{ $user->id }}"
                                        data-name="{{ $user->name }}" data-email="{{ $user->email }}">

                                        <i class="bi bi-pencil"></i>

                                    </button>
                                @endif

                                {{-- Delete untuk semua user --}}
                                <button class="btn-action danger" onclick="openDeleteModal(this)"
                                    data-id="{{ $user->id }}" data-name="{{ $user->name }}">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="5" class="text-center">

                                Tidak ada data.

                            </td>

                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>
        <!-- Footer -->
        <div class="table-footer">

    <span>
        Menampilkan
        {{ $users->firstItem() ?? 0 }}
        -
        {{ $users->lastItem() ?? 0 }}
        dari
        {{ $users->total() }}
        pengguna
    </span>

    @if ($users->hasPages())

        <nav class="custom-pagination">

            {{-- Previous --}}
            @if ($users->onFirstPage())

                <span class="page-btn disabled">
                    <i class="bi bi-chevron-left"></i>
                </span>

            @else

                <a href="{{ $users->previousPageUrl() }}"
                   class="page-btn">

                    <i class="bi bi-chevron-left"></i>

                </a>

            @endif


            {{-- Nomor Halaman --}}
            @for ($i = 1; $i <= $users->lastPage(); $i++)

                <a href="{{ $users->url($i) }}"
                   class="page-number {{ $users->currentPage() == $i ? 'active' : '' }}">

                    {{ $i }}

                </a>

            @endfor


            {{-- Next --}}
            @if ($users->hasMorePages())

                <a href="{{ $users->nextPageUrl() }}"
                   class="page-btn">

                    <i class="bi bi-chevron-right"></i>

                </a>

            @else

                <span class="page-btn disabled">
                    <i class="bi bi-chevron-right"></i>
                </span>

            @endif

        </nav>

    @endif

</div>
    </div>

@endsection

@push('modals')
    @include('admin.partials.user-modal')
@endpush


@push('scripts')
    <script src="{{ asset('assets/js/admin/admin-users.js') }}"></script>
@endpush
