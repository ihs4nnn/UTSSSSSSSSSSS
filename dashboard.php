<?php
session_start();

// --- TAMBAHAN LOGIKA LOGIN & REGISTRASI (TIDAK MENGUBAH KODE ASLI) ---
$username_admin = "admin";
$password_admin = "admin";

// Simpan user baru di session agar tidak hilang saat refresh
if (!isset($_SESSION['users_list'])) {
    $_SESSION['users_list'] = [];
}

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: " . $_SERVER['PHP_SELF']); exit;
}

// Logika Registrasi Baru
if (isset($_POST['register'])) {
    $u_reg = $_POST['reg_user'];
    $p_reg = $_POST['reg_pass'];
    if ($u_reg == "admin" || isset($_SESSION['users_list'][$u_reg])) {
        $error_auth = "Username sudah digunakan!";
    } else {
        $_SESSION['users_list'][$u_reg] = $p_reg;
        $success_auth = "Registrasi Berhasil! Silahkan Login.";
    }
}

if (isset($_POST['login'])) {
    $u_input = $_POST['user'];
    $p_input = $_POST['pass'];
    
    // Cek admin asli ATAU cek user dari registrasi
    if (($u_input == $username_admin && $p_input == $password_admin) || 
        (isset($_SESSION['users_list'][$u_input]) && $_SESSION['users_list'][$u_input] == $p_input)) {
        $_SESSION['is_logged_in'] = true;
    } else {
        $error_login = "Username atau Password Salah!";
    }
}
// -------------------------------------------------------

if (!isset($_SESSION['data_mhs'])) {
    $_SESSION['data_mhs'] = [
        "E3221101" => "MUHAMMAD FIKRI IHSANUL AHSAN",
        "E3221102" => "MOCH. PUTRA VIBAH ALI FIRDAUSI",
        "E3221103" => "AHMAD FAUZEN ALFAROSI"
    ];
}

if (!isset($_SESSION['data_dosen'])) {
    $_SESSION['data_dosen'] = [
        "D001" => "KOIRUL ANAM, S.Kom., M.T.",
        "D002" => "IWAN SYARIF, S.T., M.Kom.",
        "D003" => "DESSY PUTRI ANDINI, S.E., M.M.",
        "D004" => "PRISILIA ANGEL TANTRI, S.E., M.M."
    ];
}

if (!isset($_SESSION['data_mk'])) {
    $_SESSION['data_mk'] = [
        "BSD210801" => ["nama" => "AGAMA", "sks" => 2, "dosen" => "D001"],
        "BSD210802" => ["nama" => "PANCASILA", "sks" => 2, "dosen" => "D001"],
        "BSD210803" => ["nama" => "BASIC ENGLISH", "sks" => 2, "dosen" => "D004"],
        "BSD210805" => ["nama" => "ALGORITMA DAN PEMROGRAMAN DASAR", "sks" => 2, "dosen" => "D002"],
        "BSD210809" => ["nama" => "PEMROGRAMAN BASIS DATA", "sks" => 4, "dosen" => "D002"]
    ];
}

if (!isset($_SESSION['data_nilai'])) {
    $_SESSION['data_nilai'] = [];
}

// Logic Hapus
if (isset($_GET['hapus_mhs'])) {
    unset($_SESSION['data_mhs'][$_GET['hapus_mhs']]);
    header("Location: " . $_SERVER['PHP_SELF'] . "?page=mhs"); exit;
}
if (isset($_GET['hapus_dosen'])) {
    unset($_SESSION['data_dosen'][$_GET['hapus_dosen']]);
    header("Location: " . $_SERVER['PHP_SELF'] . "?page=dsn"); exit;
}
if (isset($_GET['hapus_mk'])) {
    unset($_SESSION['data_mk'][$_GET['hapus_mk']]);
    header("Location: " . $_SERVER['PHP_SELF'] . "?page=mk"); exit;
}

// Logic Simpan/Update
if (isset($_POST['simpan_mhs'])) {
    $_SESSION['data_mhs'][strtoupper($_POST['nim'])] = strtoupper($_POST['nama']);
}
if (isset($_POST['simpan_dosen'])) {
    $_SESSION['data_dosen'][strtoupper($_POST['nidn'])] = strtoupper($_POST['nama_dosen']);
}
if (isset($_POST['simpan_mk'])) {
    $kode = strtoupper($_POST['kode_mk']);
    $_SESSION['data_mk'][$kode] = [
        "nama" => strtoupper($_POST['nama_mk']),
        "sks" => (int)$_POST['sks'],
        "dosen" => $_POST['dosen_pengampu']
    ];
}
if (isset($_POST['simpan_nilai'])) {
    $nilai = (int)$_POST['nilai_angka'];
    if($nilai >= 0 && $nilai <= 100) {
        $_SESSION['data_nilai'][$_POST['input_nim']][$_POST['input_mk']] = $nilai;
    }
}

$url_logo_beranda = "https://polije.ac.id/wp-content/uploads/2021/10/logo-polije-berdampak.png";
$url_logo_khs = "https://tse1.mm.bing.net/th/id/OIP.xmHaT6Jw0LyoEasreKu4mAHaCC?pid=Api&P=0&h=180";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIAKAD - Bisnis Digital</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        :root { --primary: #6366f1; --bg: #0f172a; --glass: rgba(255, 255, 255, 0.03); --border: rgba(255, 255, 255, 0.1); }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #020617; color: #f8fafc; min-height: 100vh; display: flex; flex-direction: column; }
        body::before { content: ""; position: fixed; inset: 0; background: url('https://images.unsplash.com/photo-1451187580459-43490279c0fa?q=80&w=2072') center/cover; opacity: 0.2; z-index: -1; }

        /* Login Style */
        .login-container { max-width: 400px; margin: 100px auto; padding: 40px; background: rgba(15, 23, 42, 0.9); border: 1px solid var(--border); border-radius: 24px; backdrop-filter: blur(20px); text-align: center; }

        header { padding: 60px 20px 40px; text-align: center; }
        .logo-area { display: flex; align-items: center; justify-content: center; gap: 15px; margin-bottom: 10px; }
        .logo-area h1 { font-size: 2.8rem; font-weight: 800; letter-spacing: -1px; }
        .logo-area h1 span { color: var(--primary); }

        .portal-grid { display: flex; justify-content: center; flex-wrap: wrap; gap: 20px; padding: 20px; max-width: 1200px; margin: 0 auto; }
        .card { background: var(--glass); backdrop-filter: blur(12px); border: 1px solid var(--border); padding: 40px 20px; border-radius: 24px; width: 200px; text-align: center; cursor: pointer; transition: 0.3s; }
        .card:hover { transform: translateY(-10px); border-color: var(--primary); background: rgba(99, 102, 241, 0.1); }
        .card .icon { font-size: 2.5rem; margin-bottom: 15px; display: block; }

        .stats-container { display: flex; justify-content: center; gap: 20px; margin: 20px auto 40px; padding: 0 20px; flex-wrap: wrap; max-width: 1200px; }
        .stat-item { background: var(--glass); border: 1px solid var(--border); padding: 20px; border-radius: 16px; min-width: 160px; text-align: center; backdrop-filter: blur(5px); }
        .stat-item h4 { font-size: 0.7rem; color: #94a3b8; text-transform: uppercase; margin-bottom: 5px; letter-spacing: 1px; }
        .stat-item p { font-size: 1.8rem; font-weight: 800; color: var(--primary); margin: 0; }

        .container { display: none; max-width: 1000px; margin: 0 auto; padding: 40px 20px; flex: 1; }
        .content-box { background: rgba(15, 23, 42, 0.8); border: 1px solid var(--border); padding: 30px; border-radius: 24px; backdrop-filter: blur(10px); }
        
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 16px; text-align: left; border-bottom: 1px solid var(--border); }
        th { color: #94a3b8; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 1px; }

        input, select { width: 100%; padding: 14px; margin: 10px 0; background: #1e293b; border: 1px solid var(--border); border-radius: 12px; color: white; outline: none; }
        input:focus, select:focus { border-color: var(--primary); background: #334155; }
        
        .btn { width: 100%; padding: 16px; background: var(--primary); color: white; border: none; border-radius: 12px; font-weight: 700; cursor: pointer; transition: 0.2s; }
        .btn:hover { background: #4f46e5; }
        
        .action-link { text-decoration: none; margin-right: 10px; font-size: 1.1rem; }

        footer { margin-top: auto; padding: 60px 20px; text-align: center; border-top: 1px solid var(--border); color: #64748b; font-size: 0.85rem; line-height: 1.8; }

        @media print {
            .no-print { display: none !important; }
            body { background: white !important; color: black !important; }
            .container { display: block !important; width: 100%; padding: 0; }
        }
    </style>
</head>
<body>

<?php if (!isset($_SESSION['is_logged_in'])): ?>
    <div class="login-container" id="login-section">
        <img src="<?=$url_logo_beranda?>" height="50" style="margin-bottom: 20px;">
        <h2 style="margin-bottom: 10px;">Login Admin</h2>
        <p style="color: #94a3b8; font-size: 0.9rem; margin-bottom: 20px;">Silahkan masuk ke sistem akademik</p>
        
        <?php if(isset($error_login)): ?><p style="color: #ef4444; font-size: 0.8rem; margin-bottom: 10px;"><?=$error_login?></p><?php endif; ?>
        <?php if(isset($success_auth)): ?><p style="color: #22c55e; font-size: 0.8rem; margin-bottom: 10px;"><?=$success_auth?></p><?php endif; ?>

        <form method="POST">
            <input type="text" name="user" placeholder="Username (admin)" required>
            <input type="password" name="pass" placeholder="Password (admin)" required>
            <button type="submit" name="login" class="btn">Masuk Sistem</button>
        </form>
        <p style="margin-top:20px; font-size:0.8rem; color:#94a3b8;">Belum punya akun? <a href="javascript:void(0)" onclick="toggleForm('reg')" style="color:var(--primary); font-weight:bold;">Daftar</a></p>
    </div>

    <div class="login-container" id="register-section" style="display:none;">
        <img src="<?=$url_logo_beranda?>" height="50" style="margin-bottom: 20px;">
        <h2 style="margin-bottom: 10px;">Daftar Baru</h2>
        <p style="color: #94a3b8; font-size: 0.9rem; margin-bottom: 20px;">Buat akun admin baru</p>
        
        <?php if(isset($error_auth)): ?><p style="color: #ef4444; font-size: 0.8rem; margin-bottom: 10px;"><?=$error_auth?></p><?php endif; ?>

        <form method="POST">
            <input type="text" name="reg_user" placeholder="Username Baru" required>
            <input type="password" name="reg_pass" placeholder="Password Baru" required>
            <button type="submit" name="register" class="btn" style="background:#059669;">Daftar Akun</button>
        </form>
        <p style="margin-top:20px; font-size:0.8rem; color:#94a3b8;">Sudah punya akun? <a href="javascript:void(0)" onclick="toggleForm('login')" style="color:var(--primary); font-weight:bold;">Login</a></p>
    </div>

    <script>
        function toggleForm(target) {
            document.getElementById('login-section').style.display = (target === 'login') ? 'block' : 'none';
            document.getElementById('register-section').style.display = (target === 'reg') ? 'block' : 'none';
        }
    </script>

<?php else: ?>
    <header id="header-main" class="no-print">
        <p style="font-size: 0.7rem; letter-spacing: 3px; color: var(--primary); text-transform: uppercase; margin-bottom: 10px;">Sistem Informasi Akademik</p>
        <div class="logo-area">
            <img src="<?=$url_logo_beranda?>" height="45">
            <h1>BISNIS<span>DIGITAL</span></h1>
        </div>
        <p style="color: #94a3b8;">Politeknik Negeri Jember Kampus 2 Bondowoso</p>
        <a href="?logout=true" style="color: #ef4444; font-size: 0.8rem; text-decoration: none; margin-top: 10px; display: inline-block;">Logout Sesi</a>
    </header>

    <div id="menu-portal" class="no-print">
        <div class="portal-grid">
            <div class="card" onclick="showPage('mhs')"><span class="icon">👥</span><p>Mahasiswa</p></div>
            <div class="card" onclick="showPage('dsn')"><span class="icon">👨‍🏫</span><p>Dosen</p></div>
            <div class="card" onclick="showPage('mk')"><span class="icon">📖</span><p>Mata Kuliah</p></div>
            <div class="card" onclick="showPage('input')"><span class="icon">✍️</span><p>Input Nilai</p></div>
            <div class="card" onclick="showPage('khs')"><span class="icon">📄</span><p>KHS & IPK</p></div>
        </div>

        <div class="stats-container">
            <div class="stat-item">
                <h4>Total Mahasiswa</h4>
                <p><?= count($_SESSION['data_mhs']) ?></p>
            </div>
            <div class="stat-item">
                <h4>Total Dosen</h4>
                <p><?= count($_SESSION['data_dosen']) ?></p>
            </div>
            <div class="stat-item">
                <h4>Mata Kuliah</h4>
                <p><?= count($_SESSION['data_mk']) ?></p>
            </div>
            <div class="stat-item">
                <h4>Tahun Ajaran</h4>
                <p>2025/2026</p>
            </div>
        </div>
    </div>

    <main class="container" id="page-container">
        <div class="no-print" style="margin-bottom: 25px; color: var(--primary); cursor: pointer; font-weight: 600;" onclick="window.location.href='<?=$_SERVER['PHP_SELF']?>'">← Kembali ke Beranda</div>
        <div id="content-render"></div>
    </main>

    <footer id="footer-main" class="no-print">
        <p>
            <strong>Program Studi Bisnis Digital</strong><br>
            Politeknik Negeri Jember Kampus 2 Bondowoso<br>
            Jl. Mastrip PO.BOX 164, Bondowoso, Jawa Timur<br>
            &copy; <?= date('Y') ?> Academic Management System. All Rights Reserved.
        </p>
    </footer>

    <div style="display:none;">
        <div id="view-mhs">
            <div class="content-box">
                <h3>Kelola Mahasiswa</h3>
                <form method="POST">
                    <input type="text" name="nim" id="mhs_nim" placeholder="Nomor Induk Mahasiswa (NIM)" required>
                    <input type="text" name="nama" id="mhs_nama" placeholder="Nama Lengkap" required>
                    <button type="submit" name="simpan_mhs" class="btn">Simpan Data Mahasiswa</button>
                </form>
                <table>
                    <tr><th>NIM</th><th>NAMA</th><th>AKSI</th></tr>
                    <?php foreach($_SESSION['data_mhs'] as $nim => $nama): ?>
                    <tr>
                        <td><?=$nim?></td><td><?=$nama?></td>
                        <td>
                            <a href="javascript:void(0)" onclick="editMhs('<?=$nim?>', '<?=$nama?>')" class="action-link">✏️</a>
                            <a href="?hapus_mhs=<?=$nim?>" class="action-link" onclick="return confirm('Hapus mahasiswa ini?')">🗑️</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            </div>
        </div>

        <div id="view-dsn">
            <div class="content-box">
                <h3>Kelola Dosen</h3>
                <form method="POST">
                    <input type="text" name="nidn" id="dsn_nidn" placeholder="NIP/NIDN" required>
                    <input type="text" name="nama_dosen" id="dsn_nama" placeholder="Nama Lengkap & Gelar" required>
                    <button type="submit" name="simpan_dosen" class="btn">Simpan Data Dosen</button>
                </form>
                <table>
                    <tr><th>NIP/NIDN</th><th>NAMA DOSEN</th><th>AKSI</th></tr>
                    <?php foreach($_SESSION['data_dosen'] as $id => $nama): ?>
                    <tr>
                        <td><?=$id?></td><td><?=$nama?></td>
                        <td>
                            <a href="javascript:void(0)" onclick="editDsn('<?=$id?>', '<?=$nama?>')" class="action-link">✏️</a>
                            <a href="?hapus_dosen=<?=$id?>" class="action-link" onclick="return confirm('Hapus dosen ini?')">🗑️</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            </div>
        </div>

        <div id="view-mk">
            <div class="content-box">
                <h3>Kelola Mata Kuliah</h3>
                <form method="POST">
                    <input type="text" name="kode_mk" id="mk_kode" placeholder="Kode MK" required>
                    <input type="text" name="nama_mk" id="mk_nama" placeholder="Nama Mata Kuliah" required>
                    <input type="number" name="sks" id="mk_sks" placeholder="SKS" min="1" max="6" required>
                    <select name="dosen_pengampu" id="mk_dosen">
                        <?php foreach($_SESSION['data_dosen'] as $id => $d): ?>
                        <option value="<?=$id?>"><?=$d?></option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" name="simpan_mk" class="btn">Simpan Mata Kuliah</button>
                </form>
                <table>
                    <tr><th>KODE</th><th>MK</th><th>SKS</th><th>DOSEN</th><th>AKSI</th></tr>
                    <?php foreach($_SESSION['data_mk'] as $kode => $m): ?>
                    <tr>
                        <td><?=$kode?></td><td><?=$m['nama']?></td><td><?=$m['sks']?></td>
                        <td><?= $_SESSION['data_dosen'][$m['dosen']] ?? '-' ?></td>
                        <td>
                            <a href="javascript:void(0)" onclick="editMk('<?=$kode?>', '<?=addslashes($m['nama'])?>', '<?=$m['sks']?>', '<?=$m['dosen']?>')" class="action-link">✏️</a>
                            <a href="?hapus_mk=<?=$kode?>" class="action-link" onclick="return confirm('Hapus mata kuliah ini?')">🗑️</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            </div>
        </div>

        <div id="view-input">
            <div class="content-box">
                <h3>Input Nilai Mahasiswa</h3>
                <form method="POST">
                    <label>Pilih Mahasiswa:</label>
                    <select name="input_nim">
                        <?php foreach($_SESSION['data_mhs'] as $nim => $n): ?><option value="<?=$nim?>"><?=$n?> (<?=$nim?>)</option><?php endforeach; ?>
                    </select>
                    <label>Pilih Mata Kuliah:</label>
                    <select name="input_mk">
                        <?php foreach($_SESSION['data_mk'] as $kmk => $m): ?><option value="<?=$kmk?>"><?=$m['nama']?></option><?php endforeach; ?>
                    </select>
                    <input type="number" name="nilai_angka" placeholder="Masukkan Nilai (0-100)" min="0" max="100" required>
                    <button type="submit" name="simpan_nilai" class="btn">Simpan Nilai</button>
                </form>
            </div>
        </div>

        <div id="view-khs">
            <div class="content-box no-print">
                <h3>Cetak Hasil Studi</h3>
                <form method="POST">
                    <select name="nim_pilih">
                        <?php foreach($_SESSION['data_mhs'] as $nim => $n): ?>
                        <option value="<?=$nim?>"><?=$nim?> - <?=$n?></option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" name="lihat_khs" class="btn">Tampilkan KHS</button>
                </form>
            </div>

            <?php if(isset($_POST['lihat_khs'])): 
                $nim_target = $_POST['nim_pilih']; 
            ?>
            <div id="print-area" style="background:white; color:black; padding:40px; border-radius:8px; margin-top:20px; font-family: Arial, sans-serif;">
                <div style="display:flex; align-items:center; border-bottom: 2px solid black; padding-bottom:10px; margin-bottom:15px;">
                    <img src="<?=$url_logo_khs?>" width="60" style="margin-right:15px;">
                    <div style="text-align:left;">
                        <h4 style="margin:0; font-size:12px;">KEMENTERIAN PENDIDIKAN TINGGI, SAINS, DAN TEKNOLOGI</h4>
                        <h2 style="margin:0; font-size:16px;">POLITEKNIK NEGERI JEMBER</h2>
                        <p style="margin:0; font-size:10px;">Jl. Mastrip PO.BOX 164 Telp 333532 Bondowoso</p>
                    </div>
                </div>
                <center><h3 style="text-decoration:underline; margin-bottom:15px;">KARTU HASIL STUDI</h3></center>
                <table style="width:100%; border:none; margin-bottom:10px; font-size:12px; color:black;">
                    <tr>
                        <td style="border:none; width:80px;">NAMA</td><td style="border:none;">: <?=$_SESSION['data_mhs'][$nim_target]?></td>
                        <td style="border:none; width:80px;">JURUSAN</td><td style="border:none;">: Bisnis</td>
                    </tr>
                    <tr>
                        <td style="border:none;">NIM</td><td style="border:none;">: <?=$nim_target?></td>
                        <td style="border:none;">PRODI</td><td style="border:none;">: Bisnis Digital</td>
                    </tr>
                </table>
                <table style="width:100%; border:1px solid black; border-collapse:collapse; color:black; text-align:center; font-size:12px;">
                    <tr style="background:#f2f2f2;">
                        <th style="border:1px solid black; padding:5px;">No</th>
                        <th style="border:1px solid black;">Kode</th>
                        <th style="border:1px solid black; text-align:left; padding-left:5px;">Mata Kuliah</th>
                        <th style="border:1px solid black;">HM</th>
                        <th style="border:1px solid black;">AM</th>
                        <th style="border:1px solid black;">K</th>
                        <th style="border:1px solid black;">M</th>
                    </tr>
                    <?php 
                    $no=1; $total_sks = 0; $total_m = 0;
                    $n_mhs = $_SESSION['data_nilai'][$nim_target] ?? [];
                    if(empty($n_mhs)) {
                        echo "<tr><td colspan='7' style='border:1px solid black; padding:10px;'>Belum ada data nilai</td></tr>";
                    } else {
                        foreach($n_mhs as $kmk => $skor): 
                            $mk_info = $_SESSION['data_mk'][$kmk] ?? null;
                            if(!$mk_info) continue;
                            if($skor>=80){$hm='A';$am=4;}elseif($skor>=75){$hm='AB';$am=3.5;}elseif($skor>=70){$hm='B';$am=3;}elseif($skor>=65){$hm='BC';$am=2.5;}elseif($skor>=60){$hm='C';$am=2;}else{$hm='D';$am=1;}
                            $m_val = $mk_info['sks']*$am; $total_sks += $mk_info['sks']; $total_m += $m_val;
                    ?>
                    <tr>
                        <td style="border:1px solid black;"><?=$no++?></td>
                        <td style="border:1px solid black;"><?=$kmk?></td>
                        <td style="border:1px solid black; text-align:left; padding-left:5px;"><?=$mk_info['nama']?></td>
                        <td style="border:1px solid black; font-weight:bold;"><?=$hm?></td>
                        <td style="border:1px solid black;"><?=$am?></td>
                        <td style="border:1px solid black;"><?=$mk_info['sks']?></td>
                        <td style="border:1px solid black;"><?=$m_val?></td>
                    </tr>
                    <?php endforeach; } ?>
                    <tr style="font-weight:bold;">
                        <td colspan="5" style="border:1px solid black; text-align:center;">Jumlah</td>
                        <td style="border:1px solid black;"><?=$total_sks?></td>
                        <td style="border:1px solid black;"><?=$total_m?></td>
                    </tr>
                </table>
                <p style="margin-top:10px; font-weight:bold;">IPK Semester: <?= ($total_sks>0) ? number_format($total_m/$total_sks, 2) : '0.00' ?></p>
                <div style="margin-top:30px; display:flex; justify-content: space-between; text-align:center; font-size:12px;">
                    <div style="width:200px;">
                        <p>Ketua Jurusan Bisnis,</p><br><br><br>
                        <p><strong><?=$_SESSION['data_dosen']['D003']?></strong><br>NIP. 198212192006042001</p>
                    </div>
                    <div style="width:200px;">
                        <p>Jember, <?=date('d-m-Y')?><br>Dosen Wali,</p><br><br><br>
                        <p><strong><?=$_SESSION['data_dosen']['D004']?></strong><br>NIP. 199404282024212045</p>
                    </div>
                </div>
                <button class="no-print btn" style="margin-top:20px; background:#059669;" onclick="window.print()">Cetak PDF</button>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        function showPage(id) {
            document.getElementById('header-main').style.display = 'none';
            document.getElementById('menu-portal').style.display = 'none';
            document.getElementById('page-container').style.display = 'block';
            let content = document.getElementById('view-' + id);
            if(content) {
                document.getElementById('content-render').innerHTML = content.innerHTML;
            }
        }

        function editMhs(nim, nama) {
            document.getElementById('mhs_nim').value = nim;
            document.getElementById('mhs_nama').value = nama;
            document.getElementById('mhs_nama').focus();
        }

        function editDsn(nidn, nama) {
            document.getElementById('dsn_nidn').value = nidn;
            document.getElementById('dsn_nama').value = nama;
            document.getElementById('dsn_nama').focus();
        }

        function editMk(kode, nama, sks, dosen) {
            document.getElementById('mk_kode').value = kode;
            document.getElementById('mk_nama').value = nama;
            document.getElementById('mk_sks').value = sks;
            document.getElementById('mk_dosen').value = dosen;
            document.getElementById('mk_nama').focus();
        }

        <?php 
            if(isset($_POST['lihat_khs'])) echo "showPage('khs');";
            elseif(isset($_GET['page'])) echo "showPage('".$_GET['page']."');";
        ?>
    </script>
<?php endif; ?>
</body>
</html>