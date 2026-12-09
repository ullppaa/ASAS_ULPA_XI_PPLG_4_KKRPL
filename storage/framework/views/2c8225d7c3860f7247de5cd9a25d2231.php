
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Profil PPLG</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', Arial, sans-serif;
        }

        body {
            background: #f4f7fc;
            color: #1e293b;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 250px;
            background: linear-gradient(180deg, #102b55, #071a36);
            color: white;
            padding: 28px 18px;
            flex-shrink: 0;
        }

        .brand {
            font-size: 23px;
            font-weight: 800;
            padding: 8px 12px;
            margin-bottom: 40px;
            letter-spacing: 1px;
        }

        .brand span {
            color: #60a5fa;
        }

        .brand small {
            display: block;
            font-size: 10px;
            color: #9db5d8;
            font-weight: 400;
            letter-spacing: 2px;
            margin-top: 3px;
        }

        .menu-title {
            color: #8da6c9;
            font-size: 10px;
            margin: 22px 12px 13px;
            letter-spacing: 1.5px;
            font-weight: 600;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #dbeafe;
            text-decoration: none;
            padding: 13px 15px;
            margin-bottom: 9px;
            border-radius: 12px;
            transition: .3s;
            font-size: 13px;
            font-weight: 500;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: linear-gradient(90deg, #2563eb, #3b82f6);
            color: white;
            transform: translateX(4px);
            box-shadow: 0 5px 15px rgba(37,99,235,.25);
        }

        .logout {
            display: flex;
            align-items: center;
            gap: 12px;
            background: transparent;
            border: none;
            color: #dbeafe;
            font-size: 13px;
            font-weight: 500;
            padding: 13px 15px;
            cursor: pointer;
            width: 100%;
            border-radius: 12px;
            transition: .3s;
        }

        .logout:hover {
            background: #dc2626;
            color: white;
        }

        /* MAIN */
        .main {
            flex: 1;
            min-width: 0;
            padding: 30px 38px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .topbar h1 {
            color: #173765;
            font-size: 25px;
            font-weight: 700;
        }

        .topbar p {
            color: #94a3b8;
            font-size: 12px;
            margin-top: 4px;
        }

        .admin {
            display: flex;
            align-items: center;
            gap: 10px;
            background: white;
            padding: 10px 16px;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(0,0,0,.04);
        }

        .admin-icon {
            background: #dbeafe;
            color: #2563eb;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .admin strong {
            display: block;
            color: #173765;
            font-size: 12px;
        }

        .admin small {
            color: #94a3b8;
            font-size: 10px;
        }

        /* HERO */
        .hero {
            background: linear-gradient(115deg, #102b55, #2563eb);
            color: white;
            padding: 38px;
            border-radius: 22px;
            margin-bottom: 30px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(37,99,235,.15);
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 650px;
        }

        .hero-label {
            display: inline-block;
            background: rgba(255,255,255,.15);
            padding: 7px 14px;
            border-radius: 30px;
            font-size: 10px;
            letter-spacing: 1px;
            margin-bottom: 17px;
        }

        .hero h2 {
            font-size: 28px;
            margin-bottom: 12px;
            line-height: 1.4;
        }

        .hero p {
            color: #dbeafe;
            line-height: 1.9;
            font-size: 13px;
        }

        .hero-symbol {
            position: absolute;
            right: 45px;
            top: 20px;
            font-size: 115px;
            opacity: .17;
        }

        /* DATE */
        .date-box {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: white;
            padding: 18px 22px;
            border-radius: 16px;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,.03);
        }

        .date-box span {
            color: #64748b;
            font-size: 12px;
        }

        .date-box strong {
            color: #173765;
            font-size: 15px;
        }

        /* CARDS */
        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
        }

        .section-heading h2 {
            color: #173765;
            font-size: 19px;
        }

        .section-heading span {
            color: #94a3b8;
            font-size: 11px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .card {
            background: white;
            padding: 24px;
            border-radius: 18px;
            box-shadow: 0 4px 15px rgba(0,0,0,.035);
            transition: .3s;
            border: 1px solid #edf2f8;
        }

        .card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 25px rgba(37,99,235,.12);
        }

        .card-icon {
            width: 55px;
            height: 55px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 16px;
            font-size: 27px;
            margin-bottom: 19px;
        }

        .blue { background: #dbeafe; }
        .purple { background: #ede9fe; }

        .card h3 {
            color: #173765;
            font-size: 16px;
            margin-bottom: 9px;
        }

        .card p {
            color: #64748b;
            line-height: 1.8;
            font-size: 12px;
            min-height: 65px;
        }

        .card a {
            display: inline-block;
            margin-top: 16px;
            color: #2563eb;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
        }

        .card a:hover {
            color: #102b55;
        }

        /* INFO */
        .info {
            display: flex;
            gap: 22px;
            align-items: center;
            background: white;
            padding: 27px;
            border-radius: 18px;
            margin-top: 27px;
            box-shadow: 0 4px 15px rgba(0,0,0,.035);
        }

        .info-icon {
            min-width: 65px;
            height: 65px;
            border-radius: 18px;
            background: #dbeafe;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 32px;
        }

        .info h3 {
            color: #173765;
            margin-bottom: 9px;
            font-size: 16px;
        }

        .info p {
            color: #64748b;
            line-height: 1.9;
            font-size: 12px;
        }

        .footer {
            text-align: center;
            color: #94a3b8;
            margin-top: 35px;
            font-size: 11px;
        }

        @media(max-width: 950px) {
            .main {
                padding: 25px;
            }
        }

        @media(max-width: 650px) {
            .layout {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                padding: 18px;
            }

            .brand {
                margin-bottom: 15px;
            }

            .menu-title {
                margin-top: 12px;
            }

            .sidebar a {
                display: inline-flex;
                padding: 10px;
                font-size: 11px;
            }

            .logout {
                width: auto;
                display: inline-flex;
            }

            .main {
                padding: 18px;
            }

            .cards {
                grid-template-columns: 1fr;
            }

            .hero {
                padding: 27px;
            }

            .hero h2 {
                font-size: 22px;
            }

            .hero-symbol {
                display: none;
            }

            .topbar h1 {
                font-size: 20px;
            }

            .admin {
                padding: 8px;
            }

            .date-box {
                gap: 10px;
                flex-wrap: wrap;
            }

            .info {
                align-items: flex-start;
            }
        }
    </style>
</head>

<body>

<div class="layout">

    <aside class="sidebar">

        <div class="brand">
            WEB <span>PPLG</span>
            <small>SMKN 4 TASIKMALAYA</small>
        </div>

        <p class="menu-title">MENU UTAMA</p>

        <a href="<?php echo e(route('dashboard')); ?>" class="active">🏠 Dashboard</a>
        <a href="<?php echo e(route('data.guru')); ?>">👨‍🏫 Data Guru</a>
        <a href="<?php echo e(route('about')); ?>">ℹ️ About</a>

        <p class="menu-title">AKUN</p>

        <?php if(auth()->guard()->check()): ?>
            <form action="<?php echo e(route('logout')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <button type="submit" class="logout">🚪 Logout</button>
            </form>
        <?php endif; ?>

        <?php if(auth()->guard()->guest()): ?>
            <a href="<?php echo e(route('login')); ?>">🔐 Login Admin</a>
        <?php endif; ?>

    </aside>

    <main class="main">

        <div class="topbar">
            <div>
                <h1>Dashboard</h1>
                <p>Selamat datang di halaman utama Web Profil PPLG.</p>
            </div>

            <div class="admin">
                <div class="admin-icon">👤</div>
                <div>
                    <?php if(auth()->guard()->check()): ?>
                        <strong>Administrator</strong>
                        <small>Pengelola Website</small>
                    <?php endif; ?>

                    <?php if(auth()->guard()->guest()): ?>
                        <strong>Pengunjung</strong>
                        <small>Selamat datang!</small>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- HERO -->
        <section class="hero">
            <div class="hero-symbol">💻</div>

            <div class="hero-content">
                <span class="hero-label">WEBSITE PROFIL JURUSAN</span>

                <h2>Selamat Datang di Web Profil PPLG!</h2>

                <p>
                    Sistem Informasi Profil Jurusan Pengembangan Perangkat
                    Lunak dan Gim SMKN 4 Tasikmalaya.
                    Kenali jurusan, tenaga pendidik, dan fasilitas
                    pembelajaran yang tersedia.
                </p>
            </div>
        </section>

        <!-- TANGGAL DAN JAM -->
        <div class="date-box">
            <div>
                <span>📅 Hari ini</span>
                <br>
                <strong id="tanggal">Memuat tanggal...</strong>
            </div>

            <div>
                <span>🕒 Waktu sekarang</span>
                <br>
                <strong id="jam">00:00:00</strong>
            </div>
        </div>

        <!-- INFORMASI JURUSAN -->
        <div class="section-heading">
            <h2>Informasi Jurusan</h2>
            <span>Kenali lebih dekat PPLG</span>
        </div>

        <div class="cards">

            <div class="card">
                <div class="card-icon blue">🎓</div>
                <h3>Profil PPLG</h3>
                <p>
                    Mengenal jurusan Pengembangan Perangkat Lunak
                    dan Gim serta kegiatan pembelajarannya.
                </p>
                <a href="<?php echo e(route('about')); ?>">Selengkapnya →</a>
            </div>

            <div class="card">
                <div class="card-icon purple">👨‍🏫</div>
                <h3>Data Guru</h3>
                <p>
                    Informasi tenaga pendidik dan mata pelajaran
                    yang diajarkan di jurusan PPLG.
                </p>
                <a href="<?php echo e(route('data.guru')); ?>">Lihat Data Guru →</a>
            </div>

        </div>

        <!-- TENTANG JURUSAN -->
        <div class="info">
            <div class="info-icon">✨</div>

            <div>
                <h3>Tentang Jurusan PPLG</h3>
                <p>
                    PPLG merupakan jurusan yang mempelajari pembuatan
                    perangkat lunak, pemrograman, pengelolaan basis data,
                    desain antarmuka, dan pengembangan gim.
                    Jurusan ini membekali siswa dengan keterampilan
                    di bidang teknologi informasi.
                </p>
            </div>
        </div>

        <!-- FOOTER -->
        <div class="footer">
            © 2026 Web Profil Jurusan PPLG | SMKN 4 Tasikmalaya
        </div>

    </main>

</div>

<!-- SCRIPT TANGGAL DAN JAM -->
<script>
    function perbaruiWaktu() {
        const sekarang = new Date();

        document.getElementById('jam').textContent =
            sekarang.toLocaleTimeString('id-ID');

        document.getElementById('tanggal').textContent =
            sekarang.toLocaleDateString('id-ID', {
                weekday: 'long',
                day: 'numeric',
                month: 'long',
                year: 'numeric'
            });
    }

    perbaruiWaktu();
    setInterval(perbaruiWaktu, 1000);
</script>

</body>
</html>
<?php /**PATH C:\laragon\www\projek-ulpa-laravel13\resources\views/dashboard.blade.php ENDPATH**/ ?>