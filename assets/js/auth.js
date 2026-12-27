
document.addEventListener('DOMContentLoaded', function () {

    const loginForm = document.getElementById('loginForm');
    const btnLogin = document.getElementById('btnLogin');

    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');

    const updatePasswordToggleLabel = () => {
        const isVisible = passwordInput.type === 'text';
        const isEnglish = document.documentElement.lang === 'en';
        togglePassword.setAttribute(
            'aria-label',
            isEnglish
                ? (isVisible ? 'Hide password' : 'Show password')
                : (isVisible ? 'Sembunyikan password' : 'Tampilkan password')
        );
    };

    window.addEventListener('ebook-it-language-change', updatePasswordToggleLabel);

    // =====================================
    // TOGGLE PASSWORD
    // =====================================

    togglePassword.addEventListener('click', function () {

        const isPassword = passwordInput.type === 'password';

        passwordInput.type = isPassword ? 'text' : 'password';

        togglePassword.innerHTML = isPassword
            ? '<i class="bi bi-eye-slash"></i>'
            : '<i class="bi bi-eye"></i>';

        updatePasswordToggleLabel();

    });


    // =====================================
    // LOGIN FETCH API
    // =====================================

    loginForm.addEventListener('submit', async function (event) {

        event.preventDefault();

        // Disable button
        btnLogin.disabled = true;

        btnLogin.innerHTML = `
            <span class="spinner-border spinner-border-sm me-2"></span>
            Memproses...
        `;


        // Loading SweetAlert2
        Swal.fire({
            title: 'Memverifikasi Akun',
            text: 'Mohon tunggu sebentar...',
            allowOutsideClick: false,
            allowEscapeKey: false,
            showConfirmButton: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });


        try {

            const response = await fetch(BASE_URL + '/login', {

                method: 'POST',

                body: new FormData(loginForm),

                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },

                credentials: 'same-origin'

            });


            const responseText = await response.text();
            let result;

            try {
                result = JSON.parse(responseText);
            } catch (parseError) {
                console.error(
                    'Login endpoint returned a non-JSON response.',
                    response.status,
                    parseError
                );
                throw new Error(
                    `Server gagal memproses login (HTTP ${response.status}). Silakan coba lagi.`
                );
            }


            // =====================================
            // VALIDASI RESPONSE
            // =====================================

            if (!response.ok || !result.success) {

                throw new Error(
                    result.message || 'Username atau password salah.'
                );

            }


            // =====================================
            // LOGIN BERHASIL
            // =====================================

            await Swal.fire({

                icon: 'success',

                title: 'Login Berhasil!',

                text: result.message,

                confirmButtonText: 'Lanjutkan',

                confirmButtonColor: '#10233F',

                allowOutsideClick: false,

                timer: 1800,

                timerProgressBar: true

            });


            // Redirect sesuai role
            window.location.href = BASE_URL + result.redirect;


        } catch (error) {


            // =====================================
            // LOGIN GAGAL
            // =====================================

            Swal.fire({

                icon: 'error',

                title: 'Login Gagal!',

                text: error.message,

                confirmButtonText: 'Coba Lagi',

                confirmButtonColor: '#10233F'

            });


            // Aktifkan kembali tombol
            btnLogin.disabled = false;

            btnLogin.innerHTML = `
                <i class="bi bi-box-arrow-in-right me-2"></i>
                Sign In
            `;

        }

    });

});
