<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lengkapi Profil – Study Match</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/css/mahasiswa/profile/create.css') }}">
</head>

<body>

    <div class="profile-wrap">

        <!-- Brand -->
        <div class="top-brand">
            <div class="brand-circle">
                <i class="bi bi-mortarboard-fill"></i>
            </div>

            <span>StudyMatch</span>
        </div>

        <!-- Heading -->
        <div class="page-heading">
            <h1>Lengkapi Profil Anda</h1>
            <p>Mari bangun profil profesional akademik Anda</p>
        </div>

        <!-- FORM -->
        <form action="{{ route('profile.store') }}" method="POST" enctype="multipart/form-data" class="profile-card">

            @csrf

            {{-- Error Validation --}}
            @if ($errors->any())

                <div class="alert alert-danger mb-4">

                    <strong>Terjadi Kesalahan</strong>

                    <ul class="mb-0 mt-2">

                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach

                    </ul>

                </div>

            @endif

            <!-- Avatar -->
            <div class="avatar-wrap">

                <div class="avatar-ring" id="avatarRing">

                    <i class="bi bi-camera cam" id="camIcon"></i>

                    <img id="avatarPreview" alt="Foto Profil">

                    <input type="file" id="avatarInput" name="foto" accept="image/*">

                    <div class="avatar-edit">
                        <i class="bi bi-pencil-fill"></i>
                    </div>

                </div>

                <span class="avatar-label">

                    Foto Profil

                </span>

                @error('foto')
                    <small class="text-danger d-block mt-2">

                        {{ $message }}

                    </small>
                @enderror

            </div>

            <!-- NIM -->
            <div class="field-group">

                <label class="field-label">

                    NIM (Nomor Induk Mahasiswa)

                </label>

                <input class="input-field @error('nim') is-invalid @enderror" type="text" id="nimInput"
                    name="nim" value="{{ old('nim') }}" placeholder="Masukkan NIM Anda" maxlength="20">

                @error('nim')
                    <div class="invalid-feedback d-block">

                        {{ $message }}

                    </div>
                @enderror

            </div>

            <!-- Universitas -->
            <div class="field-group">

                <label class="field-label">

                    Universitas

                </label>

                <input class="input-field @error('university') is-invalid @enderror" type="text" id="uniInput"
                    name="university" value="{{ old('university') }}" placeholder="Contoh: Universitas Indonesia">

                @error('university')
                    <div class="invalid-feedback d-block">

                        {{ $message }}

                    </div>
                @enderror

            </div>

            <!-- Jurusan & Semester -->
            <div class="field-group">

                <div class="two-col">

                    <div>

                        <label class="field-label">

                            Jurusan

                        </label>

                        <input class="input-field @error('major') is-invalid @enderror" type="text" id="jurusanInput"
                            name="major" value="{{ old('major') }}" placeholder="Contoh: Teknik Informatika">

                        @error('major')
                            <div class="invalid-feedback d-block">

                                {{ $message }}

                            </div>
                        @enderror

                    </div>

                    <div>

                        <label class="field-label">

                            Semester

                        </label>

                        <div class="select-wrap">

                            <select class="input-field @error('semester') is-invalid @enderror" id="semesterSelect"
                                name="semester">
                                <option value="">Pilih Semester</option>

                                @for ($i = 1; $i <= 8; $i++)
                                    <option value="{{ $i }}" {{ old('semester') == $i ? 'selected' : '' }}>
                                        Semester {{ $i }}
                                    </option>
                                @endfor

                                <option value="9" {{ old('semester') == 9 ? 'selected' : '' }}>
                                    Semester 9+
                                </option>

                            </select>

                            <div class="select-arrow">
                                <i class="bi bi-chevron-down"></i>
                            </div>

                        </div>

                        @error('semester')
                            <div class="invalid-feedback d-block">

                                {{ $message }}

                            </div>
                        @enderror

                    </div>

                </div>

            </div>

            <!-- Tanggal Lahir -->

            <div class="field-group">

                <label class="field-label">

                    Tanggal Lahir

                </label>

                <input class="input-field @error('birth_date') is-invalid @enderror" type="date" id="tglLahirInput"
                    name="birth_date" value="{{ old('birth_date') }}">

                @error('birth_date')
                    <div class="invalid-feedback d-block">

                        {{ $message }}

                    </div>
                @enderror

            </div>

            <!-- Bio -->

            <div class="field-group">

                <label class="field-label">

                    Bio Singkat

                </label>

                <textarea class="input-field textarea @error('bio') is-invalid @enderror" id="bioInput" name="bio" rows="4"
                    maxlength="300" placeholder="Ceritakan sedikit tentang minat akademik dan tujuan Anda...">{{ old('bio') }}</textarea>

                <div class="char-counter" id="bioCounter">

                    {{ strlen(old('bio', '')) }} / 300

                </div>

                @error('bio')
                    <div class="invalid-feedback d-block">

                        {{ $message }}

                    </div>
                @enderror

            </div>

            <hr class="section-divider">

            <!-- Link Portfolio -->

            <div class="field-group">

                <label class="field-label">

                    Link Portofolio

                    <span class="text-muted fw-normal">

                        (Opsional)

                    </span>

                </label>

                <input class="input-field @error('link') is-invalid @enderror" type="url" id="portfolioInput"
                    name="link" value="{{ old('link') }}" placeholder="https://github.com/username">

                @error('link')
                    <div class="invalid-feedback d-block">

                        {{ $message }}

                    </div>
                @enderror

            </div>
            <hr class="section-divider">

            <!-- Submit -->

            <button class="btn-submit" type="submit">

                Simpan & Mulai Mencari

                <i class="bi bi-arrow-right"></i>

            </button>

            <p class="submit-note">

                Informasi ini akan digunakan untuk mencocokkan Anda dengan partner belajar yang tepat.

            </p>

        </form>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script src="{{ asset('assets/js/mahasiswa/profile/create.js') }}"></script>

</body>

</html>
