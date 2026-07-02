@extends('admin.layouts.admin')

@section('title', 'Manajemen Pengguna – Study Match Admin')
@section('breadcrumb', 'Manajemen Pengguna')

@section('content')

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="page-header">
        <div>
            <h1>Skill Category</h1>
            <p class="sub">
                {{ $skillCategories->total() }} skill terdaftar
            </p>
        </div>

        <button type="button" class="btn-add" onclick="openAddSkillModal()">

            <i class="bi bi-plus-lg"></i>
            Tambah Skill

        </button>

    </div>

    <div class="table-card">

        <form method="GET" action="{{ route('admin.skill-category.index') }}">

            <div class="search-wrap">

                <div class="search-input-group">

                    <i class="bi bi-search"></i>

                    <input type="text" name="search" placeholder="Cari skill..." value="{{ request('search') }}">

                    <button class="btn-search" type="submit">

                        Cari

                    </button>

                </div>

            </div>

        </form>

        <div class="table-responsive">

            <table class="user-table">

                <thead>

                    <tr>

                        <th>ID</th>

                        <th>Nama Skill</th>

                        <th>Deskripsi</th>

                        <th></th>

                    </tr>

                </thead>

                <tbody>

                    @php
                        $colors = ['sk-1', 'sk-2', 'sk-3', 'sk-4', 'sk-5', 'sk-6'];
                    @endphp

                    @forelse($skillCategories as $skill)
                        <tr>

                            <td>

                                CAT-{{ str_pad($skill->id, 3, '0', STR_PAD_LEFT) }}

                            </td>

                            <td>

                                <div class="skill-row-cell">

                                    <div class="skill-icon {{ $colors[$loop->index % count($colors)] }}">

                                        <i class="bi bi-layers"></i>

                                    </div>

                                    <span class="skill-name">

                                        {{ $skill->skill_category_name }}

                                    </span>

                                </div>

                            </td>

                            <td>

                                {{ $skill->deskripsi }}

                            </td>

                            <td class="text-end">
                                <button type="button" class="btn-action btn-edit" data-id="{{ $skill->id }}"
                                    data-name="{{ $skill->skill_category_name }}" data-deskripsi="{{ $skill->deskripsi }}">

                                    <i class="bi bi-pencil"></i>

                                </button>

                                <button type="button" class="btn-action danger btn-delete" data-id="{{ $skill->id }}"
                                    data-name="{{ $skill->skill_category_name }}">

                                    <i class="bi bi-trash3"></i>

                                </button>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="4" class="text-center py-5">

                                Belum ada Skill Category.

                            </td>

                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="table-footer">

            <span>

                Menampilkan

                {{ $skillCategories->firstItem() ?? 0 }}

                -

                {{ $skillCategories->lastItem() ?? 0 }}

                dari

                {{ $skillCategories->total() }}

                skill

            </span>

            @if ($skillCategories->hasPages())

                <div class="pagination-wrap">

                    {{-- Previous --}}
                    @if ($skillCategories->onFirstPage())
                        <span class="page-btn disabled">
                            <i class="bi bi-chevron-left"></i>
                        </span>
                    @else
                        <a href="{{ $skillCategories->previousPageUrl() }}" class="page-btn">
                            <i class="bi bi-chevron-left"></i>
                        </a>
                    @endif


                    {{-- Nomor Halaman --}}
                    @foreach ($skillCategories->getUrlRange(1, $skillCategories->lastPage()) as $page => $url)
                        <a href="{{ $url }}"
                            class="page-number {{ $page == $skillCategories->currentPage() ? 'active' : '' }}">

                            {{ $page }}

                        </a>
                    @endforeach


                    {{-- Next --}}
                    @if ($skillCategories->hasMorePages())
                        <a href="{{ $skillCategories->nextPageUrl() }}" class="page-btn">
                            <i class="bi bi-chevron-right"></i>
                        </a>
                    @else
                        <span class="page-btn disabled">
                            <i class="bi bi-chevron-right"></i>
                        </span>
                    @endif

                </div>

            @endif

        </div>
        <form id="skillForm" method="POST" action="{{ route('admin.skill-category.store') }}"
            data-store-url="{{ route('admin.skill-category.store') }}"
            data-update-url="{{ url('admin/skill-categories') }}">

            @csrf

            <div class="modal fade" id="skillModal" tabindex="-1">

                <div class="modal-dialog modal-dialog-centered">

                    <div class="modal-content border-0 shadow" style="border-radius:16px;">

                        <div class="modal-header">

                            <h5 class="modal-title" id="skillModalTitle">

                                Tambah Skill

                            </h5>

                            <button type="button" class="btn-close" data-bs-dismiss="modal">

                            </button>

                        </div>

                        <div class="modal-body">

                            <div class="mb-3">

                                <label class="form-label">

                                    Nama Skill

                                </label>

                                <input type="text" id="skillModalName" name="skill_category_name" class="form-control"
                                    required>

                            </div>

                            <div class="mb-3">

                                <label class="form-label">

                                    Deskripsi

                                </label>

                                <textarea id="skillModalDesc" name="deskripsi" rows="3" class="form-control"></textarea>

                            </div>

                        </div>

                        <div class="modal-footer">

                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">

                                Batal

                            </button>

                            <button id="skillModalSaveBtn" type="submit" class="btn btn-primary">

                                Simpan

                            </button>

                        </div>

                    </div>

                </div>

            </div>

        </form>
        <form id="deleteSkillForm" method="POST">

            @csrf

            @method('DELETE')

            <div class="modal fade" id="skillDeleteModal" tabindex="-1">

                <div class="modal-dialog modal-dialog-centered modal-sm">

                    <div class="modal-content border-0 shadow" style="border-radius:16px;">

                        <div class="modal-body text-center">

                            <div
                                style="width:52px;
                        height:52px;
                        background:#fef2f2;
                        border-radius:50%;
                        display:flex;
                        align-items:center;
                        justify-content:center;
                        margin:auto;">

                                <i class="bi bi-trash3" style="font-size:22px;color:#dc2626;">

                                </i>

                            </div>

                            <h5 class="mt-3">

                                Hapus Skill?

                            </h5>

                            <p>

                                Skill

                                <strong id="skillDeleteName"></strong>

                                akan dihapus permanen.

                            </p>

                            <div class="d-flex justify-content-center gap-2">

                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">

                                    Batal

                                </button>

                                <button type="submit" class="btn btn-danger">

                                    Ya, Hapus

                                </button>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </form>

    @endsection
    @if ($errors->any())
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const modal = new bootstrap.Modal(
                    document.getElementById('skillModal')
                );

                modal.show();
            });
        </script>
    @endif

    @push('styles')
        <link href="{{ asset('assets/css/admin/admin-skills.css') }}" rel="stylesheet">
    @endpush

    @push('scripts')
        <script src="{{ asset('assets/js/admin/admin-skills.js') }}"></script>
    @endpush
