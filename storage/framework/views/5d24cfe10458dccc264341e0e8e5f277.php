
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - Web Profil PPLG</title>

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
            min-height: 100vh;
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
            gap: 15px;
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
            padding: 35px;
            border-radius: 22px;
            margin-bottom: 25px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(37,99,235,.15);
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-label {
            display: inline-block;
            background: rgba(255,255,255,.15);
            padding: 7px 14px;
            border-radius: 30px;
            font-size: 10px;
            letter-spacing: 1px;
            margin-bottom: 15px;
        }

        .hero h2 {
            font-size: 27px;
            margin-bottom: 12px;
        }

        .hero p {
            color: #dbeafe;
            line-height: 1.9;
            font-size: 13px;
        }

        .hero-symbol {
            position: absolute;
            right: 45px;
            top: 10px;
            font-size: 110px;
            opacity: .17;
        }

        /* DATE */
        .date-box {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: white;
            padding: 17px 22px;
            border-radius: 16px;
            margin-bottom: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,.03);
        }

        .date-box span {
            color: #64748b;
            font-size: 12px;
        }

        .date-box strong {
            color: #173765;
            font-size: 14px;
        }

        /* PROFILE */
        .profile {
            background: white;
            padding: 35px 25px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0,0,0,.04);
            border: 1px solid #edf2f8;
            transition: .3s;
        }

        .profile:hover {
            box-shadow: 0 12px 25px rgba(37,99,235,.1);
            transform: translateY(-3px);
        }

        .foto-profil {
            width: 155px;
            height: 155px;
            border-radius: 50%;
            object-fit: cover;
            border: 6px solid #dbeafe;
            box-shadow: 0 5px 18px rgba(37,99,235,.18);
            margin-bottom: 20px;
            transition: .3s;
        }

        .foto-profil:hover {
            transform: scale(1.05);
        }

        .profile h2 {
            color: #173765;
            font-size: 23px;
            margin-bottom: 8px;
        }

        .kelas {
            display: inline-block;
            background: #dbeafe;
            color: #2563eb;
            padding: 7px 18px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .deskripsi {
            color: #64748b;
            line-height: 1.9;
            max-width: 680px;
            margin: auto;
            font-size: 13px;
        }

        /* KARTU INFORMASI */
        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 30px 0 18px;
            gap: 10px;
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
            border: 1px solid #edf2f8;
            transition: .3s;
        }

        .card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 25px rgba(37,99,235,.12);
        }

        .card .icon {
            width: 55px;
            height: 55px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 16px;
            font-size: 27px;
            margin-bottom: 17px;
        }

        .blue { background: #dbeafe; }
        .purple { background: #ede9fe; }
        .green { background: #dcfce7; }

        .card h3 {
            color: #173765;
            font-size: 15px;
            margin-bottom: 10px;
        }

        .card p {
            color: #64748b;
            font-size: 12px;
            line-height: 1.8;
            overflow-wrap: anywhere;
        }

        .contact-link {
            display: inline-block;
            margin-top: 12px;
            color: #2563eb;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
        }

        .contact-link:hover {
            color: #102b55;
            text-decoration: underline;
        }

        .footer {
            text-align: center;
            color: #94a3b8;
            margin-top: 35px;
            font-size: 11px;
        }

        /* RESPONSIVE */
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
                min-height: auto;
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

            .topbar h1 {
                font-size: 20px;
            }

            .hero {
                padding: 25px;
            }

            .hero h2 {
                font-size: 22px;
            }

            .hero-symbol {
                display: none;
            }

            .cards {
                grid-template-columns: 1fr;
            }

            .date-box {
                gap: 10px;
                flex-wrap: wrap;
            }

            .foto-profil {
                width: 130px;
                height: 130px;
            }
        }
    </style>
</head>

<body>

<div class="layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="brand">
            WEB <span>PPLG</span>
            <small>SMKN 4 TASIKMALAYA</small>
        </div>

        <p class="menu-title">MENU UTAMA</p>

        <a href="<?php echo e(route('dashboard')); ?>">🏠 Dashboard</a>
        <a href="<?php echo e(route('data.guru')); ?>">👨‍🏫 Data Guru</a>
        <a href="<?php echo e(route('about')); ?>" class="active">ℹ️ About</a>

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

    <!-- KONTEN UTAMA -->
    <main class="main">

        <div class="topbar">
            <div>
                <h1>About</h1>
                <p>Informasi profil pembuat website.</p>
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
            <div class="hero-symbol">✨</div>

            <div class="hero-content">
                <span class="hero-label">WEB PROFIL JURUSAN</span>
                <h2>Tentang Saya</h2>
                <p>
                    Kenali lebih dekat profil pembuat Website Profil
                    Jurusan Pengembangan Perangkat Lunak dan Gim
                    SMKN 4 Tasikmalaya.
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

        <!-- PROFIL SAYA -->
        <div class="profile">

            <img src="<?php echo e(asset('images/ulpa.jpg.jpg')); ?>"
                 alt="Foto Profil Ulpa"
                 class="foto-profil">

            <h2>Ulpa Siti Muslimah</h2>

            <p class="kelas">XI PPLG 4</p>

            <p class="deskripsi">
                Saya merupakan siswi SMKN 4 Tasikmalaya dari jurusan
                Pengembangan Perangkat Lunak dan Gim (PPLG).
                Website ini dibuat sebagai media informasi dan
                pengenalan jurusan PPLG. Melalui proyek ini,
                saya belajar mengembangkan website menggunakan
                Laravel, PHP, dan MySQL.
            </p>

        </div>

        <!-- INFORMASI PROFIL -->
        <div class="section-heading">
            <h2>📌 Informasi Profil</h2>
            <span>Tentang pembuat website</span>
        </div>

        <div class="cards">

            <div class="card">
                <div class="icon blue">🎓</div>
                <h3>Identitas</h3>
                <p>
                    SMKN 4 Tasikmalaya<br>
                    Kelas XI PPLG 4
                </p>
            </div>

            <div class="card">
                <div class="icon purple">💻</div>
                <h3>Jurusan</h3>
                <p>
                    Pengembangan Perangkat Lunak dan Gim (PPLG).
                </p>
            </div>

        </div>

        <!-- KONTAK SAYA -->
        <div class="section-heading">
            <h2>📞 Kontak Saya</h2>
            <span>Hubungi saya melalui</span>
        </div>

        <div class="cards">

            <!-- EMAIL -->
            <div class="card">
                <div class="icon blue">📧</div>
                <h3>Email</h3>
                <p>ullpppaaaa@gmail.com</p>
                <a href="mailto:ullpppaaaa@gmail.com"
                   class="contact-link">
                    Kirim Email →
                </a>
            </div>

            <!-- INSTAGRAM -->
            <div class="card">
                <div class="icon purple">📸</div>
                <h3>Instagram</h3>
                <p>@ullpppaaaa</p>
                <a href="https://www.instagram.com/ullpppaaaa/"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="contact-link">
                    Kunjungi Instagram →
                </a>
            </div>

            <!-- WHATSAPP -->
            <div class="card">
                <div class="icon green">💬</div>
                <h3>WhatsApp</h3>
                <p>087831917875</p>
                <a href="https://wa.me/6287831917875"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="contact-link">
                    Chat WhatsApp →
                </a>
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
<?php /**PATH C:\laragon\www\projek-ulpa-laravel13\resources\views/about.blade.php ENDPATH**/ ?>