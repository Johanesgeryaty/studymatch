<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lengkapi Skill - StudyMatch</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <link rel="stylesheet"
        href="{{ asset('assets/css/mahasiswa/skill/create.css') }}">
</head>

<body>

<div class="skill-wrap">

    <!-- Brand -->
    <div class="top-brand">
        <div class="brand-circle">
            <i class="bi bi-book-fill"></i>
        </div>

        <div class="brand-name">
            StudyMatch
        </div>
    </div>

    <!-- Heading -->
    <div class="page-heading">
        <h1>Lengkapi Skill</h1>

        <p>
            Pilih skill yang kamu kuasai dan yang ingin kamu pelajari
        </p>
    </div>

    <form
        action="{{ route('skill.store') }}"
        method="POST"
        id="skillForm">

        @csrf

        <div class="skill-card">

            {{-- Success --}}
            @if(session('success'))

                <div class="alert-box success show">

                    <i class="bi bi-check-circle-fill"></i>

                    <span>{{ session('success') }}</span>

                </div>

            @endif


            {{-- Validation Error Laravel --}}
            @if($errors->any())

                <div class="alert-box error show">

                    <i class="bi bi-exclamation-circle-fill"></i>

                    <div>

                        @foreach($errors->all() as $error)

                            <div>{{ $error }}</div>

                        @endforeach

                    </div>

                </div>

            @endif


            {{-- Alert Javascript --}}
            <div
                class="alert-box error"
                id="alertBox">

                <i
                    class="bi bi-exclamation-circle-fill"
                    id="alertIcon"></i>

                <span id="alertMsg">

                    Pilih minimal satu skill.

                </span>

            </div>

            <!-- ================================= -->
            <!-- SKILL MASTERY -->
            <!-- ================================= -->

            <div class="section-header">

                <div class="section-icon green">

                    <i class="bi bi-lightning-charge-fill"></i>

                </div>

                <div class="info">

                    <h3>Skill Mastery</h3>

                    <p>
                        Skill yang sudah kamu kuasai
                    </p>

                </div>

            </div>

            <div class="counter-row">

                <span
                    style="font-size:.75rem;color:var(--sub);">

                    Terpilih:

                </span>

                <span class="counter-badge">

                    <i class="bi bi-check2"></i>

                    <span id="masteryNum">0</span>

                    Skill

                </span>

            </div>

            <div class="chip-grid">

                @foreach($skills as $skill)

                    <div
                        class="chip mastery-chip {{ in_array($skill->id, old('mastery', [])) ? 'selected' : '' }}"
                        data-id="{{ $skill->id }}"
                        onclick="toggleMastery(this)">

                        <i class="bi bi-check2 chip-check"></i>

                        {{ $skill->skill_category_name }}

                    </div>

                @endforeach

            </div>

            <!-- Hidden Input -->
            <div id="masteryInputs">

                @foreach(old('mastery', []) as $id)

                    <input
                        type="hidden"
                        name="mastery[]"
                        value="{{ $id }}">

                @endforeach

            </div>

            <hr class="section-divider">

            <!-- ================================= -->
            <!-- SKILL BEGINNER -->
            <!-- ================================= -->
                        <div class="section-header">

                <div class="section-icon blue">

                    <i class="bi bi-mortarboard-fill"></i>

                </div>

                <div class="info">

                    <h3>Skill Beginner</h3>

                    <p>
                        Skill yang ingin kamu pelajari
                    </p>

                </div>

            </div>

            <div class="counter-row">

                <span
                    style="font-size:.75rem;color:var(--sub);">

                    Terpilih:

                </span>

                <span class="counter-badge">

                    <i class="bi bi-check2"></i>

                    <span id="beginnerNum">0</span>

                    Skill

                </span>

            </div>

            <div class="chip-grid">

                @foreach($skills as $skill)

                    <div
                        class="chip beginner-chip {{ in_array($skill->id, old('beginner', [])) ? 'selected' : '' }}"
                        data-id="{{ $skill->id }}"
                        onclick="toggleBeginner(this)">

                        <i class="bi bi-check2 chip-check"></i>

                        {{ $skill->skill_category_name }}

                    </div>

                @endforeach

            </div>

            <!-- Hidden Input -->
            <div id="beginnerInputs">

                @foreach(old('beginner', []) as $id)

                    <input
                        type="hidden"
                        name="beginner[]"
                        value="{{ $id }}">

                @endforeach

            </div>

            <hr class="section-divider">

            <!-- Submit -->
            <button
                type="button"
                id="submitBtn"
                class="btn-submit">

                Simpan Skill

                <i class="bi bi-arrow-right"></i>

            </button>

            <p class="submit-note">

                Informasi ini akan digunakan untuk
                mencocokkan Anda dengan partner belajar
                yang tepat.

            </p>

        </div>

    </form>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="{{ asset('assets/js/mahasiswa/skill/create.js') }}"></script>

</body>
</html>
