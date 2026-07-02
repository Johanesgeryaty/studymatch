@extends('mahasiswa.layouts.mahasiswa')

@section('title', 'Detail Profil – StudyMatch')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/mahasiswa/discover/detail.css') }}">
@endpush

@section('content')
    <div class="detail-area">

        <!-- Back button -->
        <div class="detail-header">
            <a href="{{ route('discover') }}" class="detail-back">
                <i class="bi bi-arrow-left"></i>
            </a>
            <h4 class="detail-heading">Detail Profil</h4>
        </div>

        <div class="detail-body">

            <!-- Left: Photo + Buttons -->
            <div class="detail-left">
                <div class="detail-photo">
                    @if($targetUser->mahasiswa && $targetUser->mahasiswa->foto)
                        <img src="{{ asset('storage/' . $targetUser->mahasiswa->foto) }}" alt="{{ $targetUser->name }}" />
                    @else
                        <div class="detail-photo-placeholder">
                            <i class="bi bi-person-fill"></i>
                        </div>
                    @endif
                </div>

                <div class="detail-action-buttons">
                    <button class="btn-detail-skip" onclick="detailSwipePass({{ $targetUser->id }})">
                        <i class="bi bi-x-lg"></i> Skip
                    </button>
                    <button class="btn-detail-like" onclick="detailSwipeLike({{ $targetUser->id }})">
                        <i class="bi bi-heart-fill"></i> Like
                    </button>
                </div>
            </div>

            <!-- Right: Info -->
            <div class="detail-right">

                <!-- Name & Compatibility -->
                <div class="detail-card">
                    <h2 class="detail-name">{{ $targetUser->name }}</h2>
                    <span class="detail-compat-badge">
                        <i class="bi bi-star-fill"></i> {{ $compatibilityScore }}% Compatibility
                    </span>
                </div>

                <!-- Informasi -->
                <div class="detail-card">
                    <div class="detail-section-label">INFORMASI</div>

                    <div class="detail-info-row">
                        <div class="detail-info-icon"><i class="bi bi-geo-alt"></i></div>
                        <div>
                            <small class="text-muted">Universitas</small>
                            <div class="detail-info-value">{{ $targetUser->mahasiswa->university ?? '-' }}</div>
                        </div>
                    </div>

                    <div class="detail-info-row">
                        <div class="detail-info-icon"><i class="bi bi-mortarboard"></i></div>
                        <div>
                            <small class="text-muted">Jurusan</small>
                            <div class="detail-info-value">{{ $targetUser->mahasiswa->major ?? '-' }}</div>
                        </div>
                    </div>

                    <div class="detail-info-row">
                        <div class="detail-info-icon"><i class="bi bi-book"></i></div>
                        <div>
                            <small class="text-muted">Semester</small>
                            <div class="detail-info-value">Semester {{ $targetUser->mahasiswa->semester ?? '-' }}</div>
                        </div>
                    </div>
                </div>

                <!-- Bio -->
                <div class="detail-card">
                    <div class="detail-section-label">BIO</div>
                    <p class="detail-bio">{{ $targetUser->mahasiswa->bio ?? 'Belum ada bio.' }}</p>
                </div>

                <!-- Skills -->
                <div class="detail-card">
                    <div class="detail-section-label">SKILLS</div>

                    @if($masterySkills->count() > 0)
                        <div class="detail-skill-group">
                            <div class="detail-skill-level">
                                <span class="skill-dot skill-dot-mastery"></span>
                                <strong>MASTERY</strong>
                            </div>
                            <div class="detail-skill-tags">
                                @foreach($masterySkills as $skill)
                                    <span class="skill-tag skill-tag-mastery">
                                        <i class="bi bi-star-fill"></i> {{ $skill->skillCategory->skill_category_name }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if($beginnerSkills->count() > 0)
                        <div class="detail-skill-group">
                            <div class="detail-skill-level">
                                <span class="skill-dot skill-dot-beginner"></span>
                                <strong>BEGINNER</strong>
                            </div>
                            <div class="detail-skill-tags">
                                @foreach($beginnerSkills as $skill)
                                    <span class="skill-tag skill-tag-beginner">
                                        <i class="bi bi-lightning-fill"></i> {{ $skill->skillCategory->skill_category_name }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if($masterySkills->count() == 0 && $beginnerSkills->count() == 0)
                        <p class="text-muted">Belum ada skill yang ditambahkan.</p>
                    @endif
                </div>

                <!-- Video & Link (optional) -->
                @if($targetUser->mahasiswa->video || $targetUser->mahasiswa->link)
                    <div class="detail-card">
                        <div class="detail-section-label">LINKS</div>

                        @if($targetUser->mahasiswa->video)
                            <div class="detail-link-row">
                                <i class="bi bi-play-circle"></i>
                                <a href="{{ $targetUser->mahasiswa->video }}" target="_blank" rel="noopener">Video Perkenalan</a>
                            </div>
                        @endif

                        @if($targetUser->mahasiswa->link)
                            <div class="detail-link-row">
                                <i class="bi bi-link-45deg"></i>
                                <a href="{{ $targetUser->mahasiswa->link }}" target="_blank" rel="noopener">Portfolio</a>
                            </div>
                        @endif
                    </div>
                @endif

            </div>
        </div>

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
                    <button class="btn btn-match-close" onclick="window.location.href='{{ route('discover') }}'">Lanjutkan</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/mahasiswa/discover/discover.js') }}"></script>
@endpush
