/* ── Avatar preview ──────────────────────── */
document.getElementById('avatarInput').addEventListener('change', function () {
const file = this.files[0];
if (!file) return;
const reader = new FileReader();
reader.onload = e => {
const img = document.getElementById('avatarPreview');
img.src = e.target.result;
img.style.display = 'block';
document.getElementById('camIcon').style.display = 'none';
};
reader.readAsDataURL(file);
});

/* ── Bio char counter ────────────────────── */
const bioInput = document.getElementById('bioInput');
const bioCounter = document.getElementById('bioCounter');
bioInput.addEventListener('input', () => {
const len = bioInput.value.length;
bioCounter.textContent = len + ' / 300';
bioCounter.className = 'char-counter' +
(len >= 300 ? ' over' : len >= 250 ? ' warn' : '');
});

/* ── Helpers ─────────────────────────────── */
function setErr(inputId, errorId, msg) {
document.getElementById(inputId).classList.add('is-error');
const el = document.getElementById(errorId);
el.textContent = msg;
el.classList.add('show');
}
function clrErr(inputId, errorId) {
document.getElementById(inputId).classList.remove('is-error');
document.getElementById(errorId).classList.remove('show');
}

const watchFields = [
['nimInput', 'nimError'],
['uniInput', 'uniError'],
['jurusanInput', 'jurusanError'],
['semesterSelect', 'semesterError'],
['tglLahirInput', 'tglError'],
['portfolioInput', 'portfolioError'],
];
watchFields.forEach(([inp, err]) => {
document.getElementById(inp).addEventListener('input', () => {
clrErr(inp, err);
document.getElementById('alertBox').classList.remove('show');
});
document.getElementById(inp).addEventListener('change', () => {
clrErr(inp, err);
});
});

/* ── Submit ──────────────────────────────── */
document.getElementById('submitBtn').addEventListener('click', () => {
const nim = document.getElementById('nimInput').value.trim();
const uni = document.getElementById('uniInput').value.trim();
const jurusan = document.getElementById('jurusanInput').value.trim();
const semester = document.getElementById('semesterSelect').value;
const tgl = document.getElementById('tglLahirInput').value;
const portfolio = document.getElementById('portfolioInput').value.trim();
const alertBox = document.getElementById('alertBox');

// Reset
watchFields.forEach(([inp, err]) => clrErr(inp, err));
alertBox.classList.remove('show');

let valid = true;

if (!nim) { setErr('nimInput', 'nimError', 'NIM wajib diisi.'); valid = false; }
if (!uni) { setErr('uniInput', 'uniError', 'Universitas wajib diisi.'); valid = false; }
if (!jurusan) { setErr('jurusanInput', 'jurusanError', 'Jurusan wajib diisi.'); valid = false; }
if (!semester) { setErr('semesterSelect', 'semesterError', 'Pilih semester Anda.'); valid = false; }
if (!tgl) { setErr('tglLahirInput', 'tglError', 'Tanggal lahir wajib diisi.'); valid = false; }

// Optional URL validation
if (portfolio && !/^https?:\/\/.+/.test(portfolio)) {
setErr('portfolioInput', 'portfolioError', 'Masukkan URL yang valid (mulai dengan https://).'); valid = false;
}

if (!valid) {
alertBox.className = 'alert-box error show';
document.getElementById('alertMsg').textContent = 'Harap lengkapi semua field yang wajib diisi.';
alertBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
return;
}

// Loading state
const btn = document.getElementById('submitBtn');
btn.disabled = true;
btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Menyimpan…';

// Simulate save — replace with real form submit / fetch in Laravel
setTimeout(() => {
btn.disabled = false;
btn.innerHTML = 'Simpan &amp; Mulai Mencari <i class="bi bi-arrow-right"></i>';
alertBox.className = 'alert-box success show';
document.getElementById('alertMsg').textContent = 'Profil berhasil disimpan! Mengarahkan ke dashboard…';
alertBox.querySelector('i').className = 'bi bi-check-circle-fill';
alertBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
}, 1800);
});
