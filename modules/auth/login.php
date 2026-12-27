<?php

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$csrfToken = htmlspecialchars(
    $_SESSION['csrf_token'],
    ENT_QUOTES,
    'UTF-8'
);

$baseUrl = '/projek-mrkadafi/projek/ebook-it';

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="theme-color" content="#10233F">

    <title>Login | EBook-IT</title>

    <!-- Bootstrap 5 -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet">

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        :root {
            --navy: #10233F;
            --navy-dark: #0A172A;
            --navy-light: #183B63;
            --navy-soft: #E8EDF4;
            --white: #FFFFFF;
            --text-dark: #263445;
            --text-muted: #7B8794;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            font-family: 'Segoe UI', Arial, sans-serif;
            background: var(--navy-dark);
            color: var(--text-dark);
        }

        /* =================================
           MAIN BACKGROUND
        ================================= */

        .login-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 20px;
            position: relative;
            overflow: hidden;

            background:
                radial-gradient(circle at 15% 15%,
                    rgba(42, 78, 120, .45),
                    transparent 35%),
                radial-gradient(circle at 85% 85%,
                    rgba(24, 59, 99, .45),
                    transparent 35%),
                linear-gradient(135deg,
                    #091526,
                    #10233F 55%,
                    #142F50);
        }

        /* Decorative background */

        .background-circle {
            position: absolute;
            border: 1px solid rgba(255, 255, 255, .07);
            border-radius: 50%;
            pointer-events: none;
        }

        .circle-one {
            width: 420px;
            height: 420px;
            top: -180px;
            right: -100px;
        }

        .circle-two {
            width: 600px;
            height: 600px;
            bottom: -350px;
            left: -180px;
        }

        /* =================================
           LOGIN BOX
        ================================= */

        .login-box {
            width: 100%;
            max-width: 430px;
            position: relative;
            z-index: 2;
        }

        /* Brand */

        .login-logo {
            text-align: center;
            margin-bottom: 25px;
            color: var(--white);
        }

        .brand-icon {
            width: 72px;
            height: 72px;
            background: rgba(255, 255, 255, .1);
            border: 1px solid rgba(255, 255, 255, .15);
            border-radius: 20px;

            display: flex;
            align-items: center;
            justify-content: center;

            margin: 0 auto 15px;
            font-size: 34px;
            color: white;
        }

        .login-logo h1 {
            font-size: 30px;
            font-weight: 800;
            letter-spacing: 1px;
            margin-bottom: 5px;
        }

        .login-logo h1 span {
            color: #A9BCD3;
        }

        .login-logo p {
            color: #B4C2D2;
            font-size: 13px;
            letter-spacing: .3px;
            margin: 0;
        }

        /* =================================
           ADMINLTE STYLE LOGIN CARD
        ================================= */

        .login-card {
            background: var(--white);
            border-radius: 12px;
            overflow: hidden;

            box-shadow:
                0 20px 60px rgba(0, 0, 0, .3);
        }

        .login-card-header {
            padding: 28px 32px 10px;
            text-align: center;
        }

        .login-card-header h4 {
            font-size: 21px;
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 7px;
        }

        .login-card-header p {
            color: var(--text-muted);
            font-size: 13px;
            margin: 0;
        }

        .login-card-body {
            padding: 25px 32px 30px;
        }

        /* =================================
           FORM
        ================================= */

        .form-label {
            color: #34445A;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .input-group {
            margin-bottom: 20px;
        }

        .input-group-text {
            background: #F5F7FA;
            border: 1px solid #DCE3EB;
            color: #66788D;
            padding: 12px 14px;
        }

        .form-control {
            background: #F5F7FA;
            border: 1px solid #DCE3EB;
            padding: 12px 14px;
            font-size: 13px;
            color: var(--text-dark);
        }

        .form-control:focus {
            background: white;
            border-color: var(--navy-light);
            box-shadow: 0 0 0 3px rgba(24, 59, 99, .1);
        }

        .form-control::placeholder {
            color: #A0AAB6;
        }

        .password-toggle {
            cursor: pointer;
            background: #F5F7FA;
            border: 1px solid #DCE3EB;
            border-left: 0;
            color: #66788D;
        }

        .password-toggle:hover {
            color: var(--navy);
        }

        /* =================================
           LOGIN BUTTON
        ================================= */

        .btn-login {
            width: 100%;
            padding: 12px;
            background: var(--navy);
            border: 1px solid var(--navy);
            border-radius: 7px;

            color: white;
            font-size: 14px;
            font-weight: 600;

            transition: .2s ease;
        }

        .btn-login:hover {
            background: var(--navy-light);
            border-color: var(--navy-light);
            color: white;
        }

        .btn-login:disabled {
            opacity: .7;
            cursor: not-allowed;
        }

        /* =================================
           CARD FOOTER
        ================================= */

        .login-card-footer {
            background: #F7F9FC;
            border-top: 1px solid #E8EDF3;
            padding: 16px;
            text-align: center;
        }

        .login-card-footer small {
            color: #8995A3;
            font-size: 11px;
        }

        .login-footer {
            text-align: center;
            margin-top: 25px;
            color: #9DAFC3;
            font-size: 11px;
        }

        /* =================================
           RESPONSIVE
        ================================= */

        @media (max-width: 480px) {

            .login-page {
                padding: 20px 15px;
            }

            .login-box {
                max-width: 100%;
            }

            .login-card-header {
                padding: 25px 22px 8px;
            }

            .login-card-body {
                padding: 22px;
            }

            .login-logo h1 {
                font-size: 27px;
            }

            .brand-icon {
                width: 62px;
                height: 62px;
                font-size: 29px;
            }

        }
    </style>
    <link href="<?= $baseUrl ?>/assets/css/appearance.css?v=2" rel="stylesheet">
    <script src="<?= $baseUrl ?>/assets/js/appearance-init.js"></script>

</head>

<body>

    <div class="login-page">

        <div class="appearance-toolbar" role="group" aria-label="Pengaturan tampilan">
            <button class="appearance-control"
                type="button"
                data-theme-toggle
                aria-label="Ubah tema">
                <i class="bi bi-moon-stars" aria-hidden="true"></i>
            </button>
            <button class="appearance-control"
                type="button"
                data-language-toggle
                aria-label="Ganti bahasa">
                ID
            </button>
        </div>

        <!-- Background Decoration -->
        <div class="background-circle circle-one"></div>
        <div class="background-circle circle-two"></div>

        <div class="login-box">

            <!-- BRAND -->
            <div class="login-logo">

                <h1>EBook-<span>IT</span></h1>

            </div>


            <!-- LOGIN CARD -->
            <div class="login-card">

                <div class="login-card-header">

                    <h4>Welcome Back!</h4>

                    <p>
                        Silakan masuk untuk mengakses koleksi
                        buku Teknologi Informasi.
                    </p>

                </div>


                <div class="login-card-body">

                    <form id="loginForm">

                        <!-- CSRF TOKEN -->
                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= $csrfToken ?>">


                        <!-- USERNAME -->
                        <div class="mb-3">

                            <label class="form-label">
                                Username atau Email
                            </label>

                            <div class="input-group">

                                <span class="input-group-text">
                                    <i class="bi bi-person"></i>
                                </span>

                                <input
                                    type="text"
                                    name="login"
                                    class="form-control"
                                    placeholder="Masukkan username atau email"
                                    autocomplete="username"
                                    required
                                    autofocus>

                            </div>

                        </div>


                        <!-- PASSWORD -->
                        <div class="mb-4">

                            <label class="form-label">
                                Password
                            </label>

                            <div class="input-group mb-0">

                                <span class="input-group-text">
                                    <i class="bi bi-lock"></i>
                                </span>

                                <input
                                    type="password"
                                    name="password"
                                    id="password"
                                    class="form-control"
                                    placeholder="Masukkan password"
                                    autocomplete="current-password"
                                    required>

                                <button
                                    class="input-group-text password-toggle"
                                    type="button"
                                    id="togglePassword"
                                    aria-label="Tampilkan password">
                                    <i class="bi bi-eye"></i>
                                </button>

                            </div>

                        </div>


                        <!-- LOGIN BUTTON -->
                        <button
                            type="submit"
                            id="btnLogin"
                            class="btn btn-login">

                            <i class="bi bi-box-arrow-in-right me-2"></i>

                            Sign In

                        </button>

                    </form>

                </div>


                <!-- CARD FOOTER -->
                <div class="login-card-footer">

                    <small>
                        <i class="bi bi-shield-check me-1"></i>
                        Secure Authentication System
                    </small>

                </div>

            </div>


            <!-- PAGE FOOTER -->
            <div class="login-footer">

                &copy; <?= date('Y') ?> EBook-IT.
                <span>All Rights Reserved.</span>

                <br>

                <span>Information Technology E-Book Collection.</span>

                <br>

                <span>Created by <strong>Mu'ammar Kadafi</strong>.</span>

            </div>

        </div>

    </div>


    <!-- CONFIGURATION -->
    <script>
        const BASE_URL = <?= json_encode($baseUrl) ?>;
    </script>


    <!-- AUTH JAVASCRIPT -->
    <script src="<?= $baseUrl ?>/assets/js/auth.js?v=2"></script>
    <script src="<?= $baseUrl ?>/assets/js/appearance.js?v=2"></script>
    <script src="<?= $baseUrl ?>/assets/js/i18n.js?v=4"></script>

</body>

</html>