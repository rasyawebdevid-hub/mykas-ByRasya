<?php
require __DIR__.'/config.php';
if (logged_in()) redirect('dashboard.php');
$error = '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf();
    $q=db()->prepare('SELECT id,username,password FROM users WHERE username=?');
    $q->execute([trim($_POST['username'] ?? '')]); $u=$q->fetch();
    if ($u && password_verify($_POST['password'] ?? '', $u['password'])) {
        session_regenerate_id(true); $_SESSION['user_id']=$u['id']; $_SESSION['username']=$u['username']; redirect('dashboard.php');
    }
    $error='Username atau password salah.';
}
?><!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Masuk · MyKas</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body class="login-body">
  <div class="login-card">
    <div class="brand-mark">M</div>
    <p class="eyebrow">MYKAS BY RASYA</p>
    <h1>Selamat datang 👋</h1>
    <p class="muted">Masuk untuk mengelola kas perkuliahan.</p>
    <?php if($error):?><div class="alert error"><?=e($error)?></div><?php endif?>
    <form method="post">
      <input type="hidden" name="csrf" value="<?=csrf()?>">
      <label for="login-username">Username</label>
      <input id="login-username" name="username" required autofocus autocomplete="username" placeholder="admin">
      <label for="login-password">Password</label>
      <input id="login-password" type="password" name="password" required autocomplete="current-password" placeholder="Masukkan password">
      <button class="btn primary full" type="submit">Masuk ke aplikasi</button>
    </form>
    <p class="hint">Login awal: <b>admin</b> / <b>password</b><br>Segera ubah password melalui menu Setting Akun.</p>
  </div>
</body>
</html>