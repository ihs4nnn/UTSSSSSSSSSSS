<?php
include 'data.php';
$msg = "";

// PROSES LOGOUT
if (isset($_GET['logout'])) { session_destroy(); header("Location: auth.php"); exit; }

// PROSES REGIST & LANGSUNG LOGIN
if (isset($_POST['register'])) {
    $u = $_POST['reg_user'];
    $p = $_POST['reg_pass'];
    if (!isset($_SESSION['users'][$u])) {
        $_SESSION['users'][$u] = password_hash($p, PASSWORD_DEFAULT);
        $_SESSION['status'] = "login";
        $_SESSION['username'] = $u;
        header("Location: dashboard.php"); exit;
    } else { $msg = "Username sudah ada!"; }
}

// PROSES LOGIN MANUAL
if (isset($_POST['login'])) {
    $u = $_POST['lgn_user'];
    $p = $_POST['lgn_pass'];
    if (isset($_SESSION['users'][$u]) && password_verify($p, $_SESSION['users'][$u])) {
        $_SESSION['status'] = "login";
        $_SESSION['username'] = $u;
        header("Location: dashboard.php"); exit;
    } else { $msg = "Username/Password Salah!"; }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>SIAKAD - Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #020617; color: white; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        body::before { content: ""; position: fixed; inset: 0; background: url('https://i.pinimg.com/originals/cb/09/b3/cb09b3b890a56641883398c1171804e3.jpg') center/cover; opacity: 0.15; z-index: -1; }
        .card { background: rgba(15, 23, 42, 0.9); padding: 40px; border-radius: 24px; border: 1px solid rgba(255,255,255,0.1); width: 320px; backdrop-filter: blur(12px); text-align: center; }
        input { width: 100%; padding: 12px; margin: 10px 0; border-radius: 12px; border: none; background: #1e293b; color: white; box-sizing: border-box; }
        .btn { width: 100%; padding: 12px; background: #6366f1; border: none; color: white; border-radius: 12px; font-weight: bold; cursor: pointer; }
        .toggle { font-size: 0.8rem; margin-top: 15px; color: #94a3b8; }
        a { color: #6366f1; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>
    <div class="card">
        <div id="lgn">
            <h2>SIAKAD <span>LOGIN</span></h2>
            <p style="color:orange; font-size:0.8rem;"><?= $msg ?></p>
            <form method="POST"><input type="text" name="lgn_user" placeholder="Username" required><input type="password" name="lgn_pass" placeholder="Password" required><button type="submit" name="login" class="btn">Masuk</button></form>
            <p class="toggle">Belum punya akun? <a href="#" onclick="swap()">Daftar</a></p>
        </div>
        <div id="reg" style="display:none">
            <h2>SIAKAD <span>REGIST</span></h2>
            <form method="POST"><input type="text" name="reg_user" placeholder="Buat Username" required><input type="password" name="reg_pass" placeholder="Buat Password" required><button type="submit" name="register" class="btn" style="background:#10b981">Daftar & Masuk</button></form>
            <p class="toggle">Sudah punya akun? <a href="#" onclick="swap()">Login</a></p>
        </div>
    </div>
    <script>function swap(){ document.getElementById('lgn').style.display = document.getElementById('lgn').style.display==='none'?'block':'none'; document.getElementById('reg').style.display = document.getElementById('reg').style.display==='none'?'block':'none'; }</script>
</body>
</html>