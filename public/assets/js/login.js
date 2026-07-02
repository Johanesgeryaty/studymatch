// Toggle password visibility
const toggleBtn = document.getElementById('togglePass');
const passInput = document.getElementById('passInput');
const eyeIcon = document.getElementById('eyeIcon');

toggleBtn.addEventListener('click', () => {
    const isHidden = passInput.type === 'password';
    passInput.type = isHidden ? 'text' : 'password';
    eyeIcon.className = isHidden ? 'bi bi-eye-slash' : 'bi bi-eye';
});

// Basic client-side validation + loading state
const loginBtn = document.getElementById('loginBtn');
const alertBox = document.getElementById('alertBox');
const alertMsg = document.getElementById('alertMsg');
const emailInput = document.getElementById('emailInput');

loginBtn.addEventListener('click', () => {

    const email = emailInput.value.trim();
    const pass = passInput.value.trim();

    alertBox.classList.remove('show');

    if (!email || !pass) {
        alertMsg.textContent = 'Email dan password wajib diisi.';
        alertBox.classList.add('show');
        return;
    }

    loginBtn.disabled = true;
    loginBtn.innerHTML =
        '<span class="spinner-border spinner-border-sm me-2"></span> Logging in…';

    setTimeout(() => {

        loginBtn.disabled = false;

        loginBtn.innerHTML =
            'Login to Account <i class="bi bi-arrow-right"></i>';

        alertMsg.textContent = 'Email atau password salah.';
        alertBox.classList.add('show');

    }, 1800);

});

[emailInput, passInput].forEach(el =>

    el.addEventListener('input', () => {
        alertBox.classList.remove('show');
    })

);

[emailInput, passInput].forEach(el =>

    el.addEventListener('keydown', e => {

        if (e.key === 'Enter') {
            loginBtn.click();
        }

    })

);
