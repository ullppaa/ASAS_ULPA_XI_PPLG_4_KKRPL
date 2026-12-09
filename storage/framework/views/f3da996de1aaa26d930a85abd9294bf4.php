
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Guru - Web Profil PPLG</title>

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

        .brand span { color: #60a5fa; }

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
        }

        .logout:hover {
            background: #dc2626;
            color: white;
        }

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

        .hero {
            background: linear-gradient(115deg, #102b55, #2563eb);
            color: white;
            padding: 35px;
            border-radius: 22px;
            margin-bottom: 25px;
            position: relative;
            overflow: hidden;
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

        .date-box {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: white;
            padding: 17px 22px;
            border-radius: 16px;
            margin-bottom: 25px;
        }

        .date-box span {
            color: #64748b;
            font-size: 12px;
        }

        .date-box strong {
            color: #173765;
            font-size: 14px;
        }

        .summary {
            display: flex;
            align-items: center;
            gap: 17px;
            background: white;
            padding: 22px;
            border-radius: 18px;
            margin-bottom: 25px;
            border: 1px solid #edf2f8;
        }

        .summary-icon {
            width: 58px;
            height: 58px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #dbeafe;
            border-radius: 16px;
            font-size: 28px;
        }

        .summary h2 {
            color: #173765;
            font-size: 27px;
        }

        .summary p {
            color: #64748b;
            font-size: 12px;
            margin-top: 4px;
        }

        .table-box {
            background: white;
            padding: 26px;
            border-radius: 20px;
            border: 1px solid #edf2f8;
        }

        .table-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }

        .table-heading h2 {
            color: #173765;
            font-size: 18px;
        }

        .btn-tambah {
            background: linear-gradient(90deg, #2563eb, #3b82f6);
            color: white;
            border: none;
            padding: 11px 18px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        }

        .form-tambah {
            display: none;
            background: #f8fafc;
            border: 1px solid #dbeafe;
            border-radius: 15px;
            padding: 22px;
            margin-bottom: 20px;
        }

        .form-tambah.aktif {
            display: block;
        }

        .form-tambah h3 {
            color: #173765;
            font-size: 16px;
            margin-bottom: 15px;
        }

        .form-tambah input {
            width: 100%;
            padding: 12px;
            border: 1px solid #dbe3ef;
            border-radius: 9px;
            margin-bottom: 12px;
            outline: none;
            font-size: 12px;
            background: white;
        }

        .form-tambah input:focus {
            border-color: #2563eb;
        }

        .btn-simpan {
            background: #16a34a;
            color: white;
            border: none;
            padding: 11px 18px;
            border-radius: 9px;
            cursor: pointer;
        }

        .btn-batal {
            background: #64748b;
            color: white;
            border: none;
            padding: 11px 18px;
            border-radius: 9px;
            cursor: pointer;
            margin-left: 5px;
        }

        .pesan-sukses {
            background: #dcfce7;
            color: #166534;
            padding: 13px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 12px;
        }

        .pesan-error {
            background: #fee2e2;
            color: #991b1b;
            padding: 13px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 12px;
        }

        .search {
            width: 100%;
            padding: 14px 17px;
            border: 1px solid #dbe3ef;
            border-radius: 12px;
            outline: none;
            margin-bottom: 20px;
            font-size: 12px;
            background: #f8fafc;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
        }

        thead {
            background: #173765;
            color: white;
        }

        th {
            padding: 16px;
            text-align: left;
            font-size: 12px;
        }

        th:first-child {
            border-radius: 10px 0 0 10px;
        }

        th:last-child {
            border-radius: 0 10px 10px 0;
        }

        td {
            padding: 17px 16px;
            border-bottom: 1px solid #edf1f7;
            font-size: 12px;
            color: #475569;
        }

        tbody tr:hover {
            background: #f1f6ff;
        }

        .number {
            background: #dbeafe;
            color: #1d4ed8;
            padding: 7px 11px;
            border-radius: 8px;
            font-weight: 700;
        }

        .mapel {
            display: inline-block;
            background: #eff6ff;
            color: #2563eb;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #94a3b8;
        }

        .aksi {
            display: flex;
            gap: 7px;
        }

        .btn-edit, .btn-hapus {
            border: none;
            padding: 8px 12px;
            border-radius: 7px;
            color: white;
            cursor: pointer;
            font-size: 11px;
        }

        .btn-edit { background: #2563eb; }
        .btn-hapus { background: #dc2626; }

        .form-edit-row {
            display: none;
            background: #f8fafc;
        }

        .form-edit-row.aktif {
            display: table-row;
        }

        .form-edit {
            padding: 15px;
        }

        .form-edit h3 {
            color: #173765;
            margin-bottom: 12px;
        }

        .form-edit input {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #dbe3ef;
            border-radius: 8px;
        }

        .footer {
            text-align: center;
            color: #94a3b8;
            margin-top: 35px;
            font-size: 11px;
        }

        @media(max-width: 950px) {
            .main { padding: 25px; }
        }

        @media(max-width: 650px) {
            .layout { flex-direction: column; }
            .sidebar { width: 100%; min-height: auto; padding: 18px; }
            .brand { margin-bottom: 15px; }
            .sidebar a { display: inline-flex; padding: 10px; font-size: 11px; }
            .logout { width: auto; display: inline-flex; }
            .main { padding: 18px; }
            .topbar h1 { font-size: 20px; }
            .hero { padding: 25px; }
            .hero h2 { font-size: 22px; }
            .hero-symbol { display: none; }
            .table-box { padding: 16px; }
            .date-box { gap: 10px; flex-wrap: wrap; }
            .table-heading { align-items: flex-start; flex-direction: column; }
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

        <a href="<?php echo e(route('dashboard')); ?>">🏠 Dashboard</a>
        <a href="<?php echo e(route('data.guru')); ?>" class="active">👨‍🏫 Data Guru</a>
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
                <h1>Data Guru</h1>
                <p>Informasi tenaga pendidik jurusan PPLG.</p>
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
                        <small>Website Profil PPLG</small>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <section class="hero">
            <div class="hero-symbol">👨‍🏫</div>

            <div class="hero-content">
                <span class="hero-label">INFORMASI TENAGA PENDIDIK</span>
                <h2>Data Guru PPLG</h2>
                <p>
                    Halaman informasi tenaga pendidik jurusan
                    Pengembangan Perangkat Lunak dan Gim
                    SMKN 4 Tasikmalaya.
                    Temukan informasi guru dan mata pelajaran
                    yang diampu dengan mudah.
                </p>
            </div>
        </section>

        <div class="date-box">
            <div>
                <span>📅 Hari ini</span><br>
                <strong id="tanggal">Memuat tanggal...</strong>
            </div>
            <div>
                <span>🕒 Waktu sekarang</span><br>
                <strong id="jam">00:00:00</strong>
            </div>
        </div>

        <div class="summary">
            <div class="summary-icon">👥</div>
            <div>
                <h2><?php echo e($gurus->count()); ?></h2>
                <p>Total Data Guru Terdaftar</p>
            </div>
        </div>

        <div class="table-box">

            <div class="table-heading">
                <h2>📋 Daftar Guru PPLG</h2>

                <?php if(auth()->guard()->check()): ?>
                    <button type="button" class="btn-tambah" onclick="tampilkanForm()">
                        + Tambah Guru
                    </button>
                <?php endif; ?>
            </div>

            <?php if(session('success')): ?>
                <div class="pesan-sukses">
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>

            <?php if($errors->any()): ?>
                <div class="pesan-error">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div><?php echo e($error); ?></div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>

            <?php if(auth()->guard()->check()): ?>
                <div class="form-tambah" id="formTambah">
                    <h3>Form Tambah Data Guru</h3>

                    <form action="<?php echo e(route('guru.store')); ?>" method="POST">
                        <?php echo csrf_field(); ?>

                        <input type="text" name="nip"
                            placeholder="Masukkan NIP"
                            value="<?php echo e(old('nip')); ?>" required>

                        <input type="text" name="nama_guru"
                            placeholder="Masukkan Nama Guru"
                            value="<?php echo e(old('nama_guru')); ?>" required>

                        <input type="text" name="nama_mapel"
                            placeholder="Masukkan Mata Pelajaran"
                            value="<?php echo e(old('nama_mapel')); ?>" required>

                        <button type="submit" class="btn-simpan">💾 Simpan Data</button>

                        <button type="button" class="btn-batal"
                            onclick="sembunyikanForm()">Batal</button>
                    </form>
                </div>
            <?php endif; ?>

            <input
                type="text"
                id="searchGuru"
                class="search"
                placeholder="🔍 Cari nama guru, NIP, atau mata pelajaran..."
            >

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIP</th>
                            <th>Nama Guru</th>
                            <th>Mata Pelajaran</th>

                            <?php if(auth()->guard()->check()): ?>
                                <th>Aksi</th>
                            <?php endif; ?>
                        </tr>
                    </thead>

                    <tbody id="daftarGuru">

                        <?php $__empty_1 = true; $__currentLoopData = $gurus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $guru): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td>
                                    <span class="number"><?php echo e($loop->iteration); ?></span>
                                </td>

                                <td><?php echo e($guru->nip); ?></td>

                                <td><strong><?php echo e($guru->nama_guru); ?></strong></td>

                                <td>
                                    <span class="mapel">
                                        <?php echo e($guru->mapel?->nama_mapel ?? 'Belum ada mata pelajaran'); ?>

                                    </span>
                                </td>

                                <?php if(auth()->guard()->check()): ?>
                                    <td>
                                        <div class="aksi">
                                            <button type="button"
                                                class="btn-edit"
                                                onclick="tampilkanEdit(<?php echo e($guru->id_guru); ?>)">
                                                Edit
                                            </button>

                                            <form action="<?php echo e(route('guru.destroy', $guru->id_guru)); ?>"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus data guru ini?')">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>

                                                <button type="submit" class="btn-hapus">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                <?php endif; ?>
                            </tr>

                            <?php if(auth()->guard()->check()): ?>
                                <tr class="form-edit-row" id="editGuru<?php echo e($guru->id_guru); ?>">
                                    <td colspan="5">
                                        <div class="form-edit">
                                            <h3>Edit Data Guru</h3>

                                            <form action="<?php echo e(route('guru.update', $guru->id_guru)); ?>"
                                                method="POST">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('PUT'); ?>

                                                <input type="text" name="nip"
                                                    value="<?php echo e($guru->nip); ?>"
                                                    placeholder="NIP" required>

                                                <input type="text" name="nama_guru"
                                                    value="<?php echo e($guru->nama_guru); ?>"
                                                    placeholder="Nama Guru" required>

                                                <input type="text" name="nama_mapel"
                                                    value="<?php echo e($guru->mapel?->nama_mapel); ?>"
                                                    placeholder="Mata Pelajaran" required>

                                                <button type="submit" class="btn-simpan">
                                                    Simpan Perubahan
                                                </button>

                                                <button type="button" class="btn-batal"
                                                    onclick="sembunyikanEdit(<?php echo e($guru->id_guru); ?>)">
                                                    Batal
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>

                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="<?php echo e(auth()->check() ? 5 : 4); ?>" class="empty">
                                    Data guru belum tersedia.
                                </td>
                            </tr>
                        <?php endif; ?>

                    </tbody>
                </table>
            </div>

        </div>

        <div class="footer">
            © 2026 Web Profil Jurusan PPLG | SMKN 4 Tasikmalaya
        </div>

    </main>
</div>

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

    function tampilkanForm() {
        document.getElementById('formTambah').classList.add('aktif');
    }

    function sembunyikanForm() {
        document.getElementById('formTambah').classList.remove('aktif');
    }

    function tampilkanEdit(id) {
        document.getElementById('editGuru' + id).classList.add('aktif');
    }

    function sembunyikanEdit(id) {
        document.getElementById('editGuru' + id).classList.remove('aktif');
    }

    const search = document.getElementById('searchGuru');
    const rows = document.querySelectorAll('#daftarGuru tr');

    search.addEventListener('input', function () {
        const keyword = this.value.toLowerCase();

        rows.forEach(function (row) {
            row.style.display =
                row.innerText.toLowerCase().includes(keyword) ? '' : 'none';
        });
    });
</script>

</body>
</html>
<?php /**PATH C:\laragon\www\projek-ulpa-laravel13\resources\views/data-guru.blade.php ENDPATH**/ ?>