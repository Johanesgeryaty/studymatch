        /* ── Toggle password visibility ─────────────── */
        function makeToggle(btnId, inputId, iconId) {
            document.getElementById(btnId).addEventListener('click', () => {
                const inp = document.getElementById(inputId);
                const icon = document.getElementById(iconId);
                const show = inp.type === 'password';
                inp.type = show ? 'text' : 'password';
                icon.className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
            });
        }
        makeToggle('togglePass1', 'passInput', 'eye1');
        makeToggle('togglePass2', 'confirmInput', 'eye2');

        /* ── Password strength ───────────────────────── */
        const bars = [1, 2, 3, 4].map(n => document.getElementById('bar' + n));
        const sLabel = document.getElementById('strengthLabel');
        const sWrap = document.getElementById('strengthWrap');

        function getStrength(val) {
            let score = 0;
            if (val.length >= 8) score++;
            if (/[A-Z]/.test(val)) score++;
            if (/[0-9]/.test(val)) score++;
            if (/[^A-Za-z0-9]/.test(val)) score++;
            return score;
        }

        const levels = [{
                cls: 'weak',
                label: 'Lemah',
                color: '#ef4444'
            },
            {
                cls: 'fair',
                label: 'Cukup',
                color: '#f59e0b'
            },
            {
                cls: 'good',
                label: 'Baik',
                color: '#3b82f6'
            },
            {
                cls: 'strong',
                label: 'Kuat',
                color: '#22c55e'
            },
        ];

        document.getElementById('passInput').addEventListener('input', function() {
            const val = this.value;
            sWrap.style.display = val ? 'block' : 'none';
            if (!val) return;
            const score = getStrength(val);
            bars.forEach((b, i) => {
                b.className = 'strength-bar';
                if (i < score) b.classList.add(levels[score - 1].cls);
            });
            sLabel.textContent = 'Kekuatan: ' + levels[score - 1].label;
            sLabel.style.color = levels[score - 1].color;
        });

        /* ── Validation helpers ──────────────────────── */
        function setError(groupId, errorId, msg) {
            document.getElementById(groupId).classList.add('is-error');
            const el = document.getElementById(errorId);
            el.textContent = msg;
            el.classList.add('show');
        }

        function clearError(groupId, errorId) {
            document.getElementById(groupId).classList.remove('is-error');
            document.getElementById(errorId).classList.remove('show');
        }

        /* Clear error on input */
        const fields = [
            ['nameInput', 'nameGroup', 'nameError'],
            ['emailInput', 'emailGroup', 'emailError'],
            ['passInput', 'passGroup', 'passError'],
            ['confirmInput', 'confirmGroup', 'confirmError'],
        ];
        fields.forEach(([inp, grp, err]) => {
            document.getElementById(inp).addEventListener('input', () => {
                clearError(grp, err);
                document.getElementById('alertBox').classList.remove('show');
            });
        });

        /* ── Register button ─────────────────────────── */
        document.getElementById('registerBtn').addEventListener('click', () => {
            const name = document.getElementById('nameInput').value.trim();
            const email = document.getElementById('emailInput').value.trim();
            const pass = document.getElementById('passInput').value;
            const confirm = document.getElementById('confirmInput').value;
            let valid = true;

            // Reset all
            fields.forEach(([, grp, err]) => clearError(grp, err));
            document.getElementById('alertBox').classList.remove('show');

            if (!name) {
                setError('nameGroup', 'nameError', 'Nama lengkap wajib diisi.');
                valid = false;
            }
            if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                setError('emailGroup', 'emailError', 'Masukkan email yang valid.');
                valid = false;
            }
            if (pass.length < 8) {
                setError('passGroup', 'passError', 'Password minimal 8 karakter.');
                valid = false;
            }
            if (pass !== confirm || !confirm) {
                setError('confirmGroup', 'confirmError', 'Password tidak cocok.');
                valid = false;
            }

            if (!valid) return;

            // Loading state
            const btn = document.getElementById('registerBtn');
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Mendaftarkan…';

            // Simulate submit — replace with real form submit / fetch in Laravel
            setTimeout(() => {
                btn.disabled = false;
                btn.innerHTML = 'Register <i class="bi bi-arrow-right"></i>';
                // Demo: show success (remove in production)
                document.getElementById('alertMsg').textContent =
                    'Registrasi berhasil! Silakan cek email Anda.';
                const ab = document.getElementById('alertBox');
                ab.className = 'alert-box show';
                ab.style.background = '#f0fdf4';
                ab.style.border = '1px solid #bbf7d0';
                ab.style.color = '#16a34a';
                ab.querySelector('i').className = 'bi bi-check-circle-fill';
            }, 1800);
        });

        // Enter key submit
        document.querySelectorAll('input').forEach(inp =>
            inp.addEventListener('keydown', e => {
                if (e.key === 'Enter') document.getElementById('registerBtn').click();
            })
        );
