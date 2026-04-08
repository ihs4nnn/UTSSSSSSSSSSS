<?php
session_start();
// Username & Password (bisa kamu ganti)
$user_admin = "admin";
$pass_admin = "12345";

if (isset($_POST['login'])) {
    if ($_POST['username'] == $user_admin && $_POST['password'] == $pass_admin) {
        $_SESSION['logged_in'] = true;
        header("Location: dashboard.php"); // Pastikan ini mengarah ke dashboard.php
        exit;
    } else {
        $error = "Username atau Password Salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login SIAKAD</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #020617; color: white; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-box { background: rgba(255,255,255,0.05); padding: 40px; border-radius: 20px; border: 1px solid rgba(255,255,255,0.1); width: 300px; text-align: center; }
        input { width: 100%; padding: 10px; margin: 10px 0; border-radius: 8px; border: none; background: #1e293b; color: white; }
        button { width: 100%; padding: 10px; background: #6366f1; border: none; color: white; border-radius: 8px; cursor: pointer; font-weight: bold; }
        .error { color: #ef4444; font-size: 0.8rem; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>LOGIN</h2>
        <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login">LOGIN</button>
        </form>
    </div>
</body>
</html>