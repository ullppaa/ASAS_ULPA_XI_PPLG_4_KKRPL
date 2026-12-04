
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Profil Jurusan PPLG</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 25px;
            background: linear-gradient(135deg, #071a36, #123d78, #2563eb);
            position: relative;
            overflow-x: hidden;
        }

        body::before,
        body::after {
            content: "";
            position: fixed;
            border-radius: 50%;
            background: rgba(255,255,255,.06);
            pointer-events: none;
        }

        body::before {
            width: 350px;
            height: 350px;
            top: -120px;
            right: -100px;
        }

        body::after {
            width: 280px;
            height: 280px;
            bottom: -100px;
            left: -80px;
        }

        .login-wrapper {
            width: 100%;
            max-width: 430px;
            position: relative;
            z-index: 1;
        }

        .login-box {
            background: white;
            padding: 38px 40px;
            border-radius: 25px;
            box-shadow: 0 20px 60px rgba(0,0,0,.25);
        }

        /* LOGO SEKOLAH DAN JURUSAN */
        .logo-container {
            display: flex;
            flex-direction: row;
            justify-content: center;
            align-items: center;
            gap: 25px;
            margin-bottom: 20px;
        }

        .logo-box {
            width: 75px;
            height: 75px;
            background: transparent;
            border: none;
            border-radius: 0;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: none;
        }

        .logo-box img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .school-name {
            text-align: center;
            color: #64748b;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 2px;
            margin-bottom: 25px;
        }

        .divider {
            width: 55px;
            height: 4px;
            background: linear-gradient(90deg, #1e40af, #60a5fa);
            border-radius: 10px;
            margin: 0 auto 20px;
        }

        h2 {
            text-align: center;
            color: #173765;
            font-size: 25px;
            font-weight: 800;
            margin-bottom: 7px;
        }

        .subtitle {
            text-align: center;
            color: #94a3b8;
            font-size: 12px;
            margin-bottom: 28px;
        }

        .form-group {
            margin-bottom: 19px;
        }

        label {
            display: block;
            color: #334155;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            padding: 14px 15px;
            border: 1px solid #dbe3ef;
            border-radius: 12px;
            outline: none;
            font-size: 12px;
            background: #f8fafc;
            transition: .3s;
        }

        input:focus {
            border-color: #2563eb;
            background: white;
            box-shadow: 0 0 0 4px rgba(37,99,235,.10);
        }

        input::placeholder {
            color: #a0aec0;
        }

        button {
            width: 100%;
            padding: 14px;
            margin-top: 10px;
            background: linear-gradient(100deg, #173765, #2563eb);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 1px;
            cursor: pointer;
            transition: .3s;
            box-shadow: 0 7px 18px rgba(37,99,235,.22);
        }

        button:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 22px rgba(37,99,235,.3);
        }

        .error {
            color: #dc2626;
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 10px;
            padding: 11px;
            font-size: 11px;
            margin-bottom: 18px;
            text-align: center;
        }

        .footer {
            text-align: center;
            color: #94a3b8;
            font-size: 10px;
            margin-top: 23px;
            line-height: 1.8;
        }

        @media(max-width: 480px) {
            .login-box {
                padding: 30px 23px;
            }

            .logo-box {
                width: 65px;
                height: 65px;
            }

            h2 {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>

    <div class="login-wrapper">
        <div class="login-box">

            <div class="logo-container">
                <!-- Logo Sekolah di Kiri -->
                <div class="logo-box">
                    <img src="<?php echo e(asset('images/logosekolah.jpg')); ?>"
                         alt="Logo SMKN 4 Tasikmalaya">
                </div>

              
            </div>

            <div class="school-name">
                SMKN 4 TASIKMALAYA
            </div>

            <div class="divider"></div>

            <h2>LOGIN</h2>

            <p class="subtitle">
                Web Profil & Informasi Jurusan
            </p>

            <?php if($errors->any()): ?>
                <div class="error">
                    <?php echo e($errors->first()); ?>

                </div>
            <?php endif; ?>

            <form action="<?php echo e(route('proses.login')); ?>" method="POST">
                <?php echo csrf_field(); ?>

                <div class="form-group">
                    <label>Email</label>
                    <input
                        type="email"
                        name="email"
                        placeholder="Masukkan email kamu"
                        value="<?php echo e(old('email')); ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input
                        type="password"
                        name="password"
                        placeholder="Masukkan password"
                        required
                    >
                </div>

                <button type="submit">
                    MASUK SEKARANG →
                </button>
            </form>

            <div class="footer">
                © 2026 Web Profil Jurusan PPLG<br>
                By : Ulpa Siti Muslimah
            </div>

        </div>
    </div>

</body>
</html>
<?php /**PATH C:\laragon\www\projek-ulpa-laravel13\resources\views/auth/login.blade.php ENDPATH**/ ?>