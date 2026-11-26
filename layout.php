<?php
require_once __DIR__.'/config.php'; require_login();
$pageTitle=$pageTitle??'Dashboard'; $active=$active??'dashboard';
$nav=[['dashboard','dashboard.php','Dashboard','grid'],['students','students.php','Mahasiswa','users'],['payments','payments.php','Pembayaran','wallet'],['expenses','expenses.php','Pengeluaran','arrow'],['arrears','arrears.php','Tunggakan','clock'],['reports','reports.php','Laporan','file']];
$profileName = $_SESSION['full_name'] ?? ($_SESSION['username'] ?? 'Admin');
$profileInitial = strtoupper(substr($profileName, 0, 1));
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?=e($pageTitle)?> · MyKas</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/style.css?v=<?= time() ?>">
</head>
<body>
  <aside class="sidebar" id="sidebar">
    <a class="brand" href="dashboard.php">
      <span class="brand-mark small">M</span>
      <span><b>MyKas</b><small>by Rasya</small></span>
    </a>
    <div class="side-label">MENU UTAMA</div>
    <?php foreach($nav as [$id,$url,$label,$ic]):?>
      <a class="nav-link <?=$active===$id?'active':''?>" href="<?=$url?>">
        <span class="nav-icon"><?=['grid'=>'▦','users'=>'♙','wallet'=>'▣','arrow'=>'↗','clock'=>'◷','file'=>'▤'][$ic]?></span>
        <?=e($label)?>
      </a>
    <?php endforeach?>
    <div class="side-bottom">
      <a class="nav-link <?=$active==='settings'?'active':''?>" href="settings.php"><span class="nav-icon">⚙</span>Setting Akun</a>
      <a class="nav-link" href="logout.php"><span class="nav-icon">↪</span>Keluar</a>
    </div>
  </aside>
  <main class="main">
    <header class="topbar">
      <button class="mobile-menu" type="button" onclick="document.getElementById('sidebar').classList.toggle('show')">☰</button>
      <div>
        <span class="small-text">Ruang pengelolaan kas kelas</span>
        <h2><?=e($pageTitle)?></h2>
      </div>
      <div class="profile">
        <div class="avatar"><?=e($profileInitial)?></div>
        <div><b><?=e($profileName)?></b><small>Administrator</small></div>
      </div>
    </header>
    <section class="content">