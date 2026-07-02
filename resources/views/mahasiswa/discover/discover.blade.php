@extends('mahasiswa.layouts.mahasiswa')

@section('title', 'Discover – StudyMatch')

@section('content')
    <div class="discover-area" id="discoverArea">

        @if($recommendation)
            @php
                $recUser = $recommendation->recommendedUser;
                $recMahasiswa = $recUser->mahasiswa;
            @endphp

            <div class="discover-card" id="discoverCard" data-user-id="{{ $recUser->id }}">

                <!-- Foto -->
                <div class="dc-photo">
                    @if($recMahasiswa && $recMahasiswa->foto)
                        <img src="{{ asset('storage/' . $recMahasiswa->foto) }}" alt="{{ $recUser->name }}" />
                    @else
                        <div class="dc-photo-placeholder">
                            <i class="bi bi-person-fill"></i>
                        </div>
                    @endif
                </div>

                <!-- Info -->
                <div class="dc-info">
                    <h3 class="dc-name">{{ $recUser->name }}</h3>
                    <p class="dc-compat">{{ $recommendation->compatibility_score }}% Compatibility</p>

                    <div class="dc-detail-row">
                        <i class="bi bi-geo-alt"></i>
                        <span>{{ $recMahasiswa->university ?? '-' }}</span>
                    </div>
                    <div class="dc-detail-row">
                        <i class="bi bi-mortarboard"></i>
                        <span>{{ $recMahasiswa->major ?? '-' }} · Semester {{ $recMahasiswa->semester ?? '-' }}</span>
                    </div>
                </div>

                <!-- Buttons -->
                <div class="dc-actions">
                    <button class="dc-btn dc-btn-pass" onclick="swipePass({{ $recUser->id }})" title="Pass">
                        <i class="bi bi-x-lg"></i>
                    </button>
                    <button class="dc-btn dc-btn-detail" onclick="window.location.href='{{ route('discover.detail', $recUser->id) }}'" title="Detail">
                        <i class="bi bi-person"></i>
                    </button>
                    <button class="dc-btn dc-btn-like" onclick="swipeLike({{ $recUser->id }})" title="Like">
                        <i class="bi bi-heart-fill"></i>
                    </button>
                </div>

            </div>

            <!-- Progress dots -->
            <div class="dc-progress">
                <span class="dc-dot active"></span>
                <span class="dc-dot"></span>
                <span class="dc-dot"></span>
            </div>

        @else
            <div class="discover-empty" id="discoverEmpty">
                <div class="de-icon">
                    <i class="bi bi-search-heart"></i>
                </div>
                <h4>Belum Ada Rekomendasi</h4>
                <p>Tidak ada rekomendasi partner belajar saat ini. Coba lagi nanti!</p>
            </div>
        @endif

    </div>

    <!-- Match Modal -->
    <div class="modal fade" id="matchModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content match-modal-content">
                <div class="modal-body text-center">
                    <div class="match-icon">
                        <i class="bi bi-heart-fill"></i>
                    </div>
                    <h3 class="match-title">It's a Match! 🎉</h3>
                    <p class="match-text">Kalian saling tertarik! Sekarang kalian bisa mulai belajar bersama.</p>
                    <button class="btn btn-match-close" data-bs-dismiss="modal">Lanjutkan</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/mahasiswa/discover/discover.js') }}"></script>
@endpush
