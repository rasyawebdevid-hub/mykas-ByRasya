<?php
require 'config.php'; require_login();
$month=date('Y-m');
$students=(int)db()->query('SELECT COUNT(*) FROM students')->fetchColumn();
$q=db()->prepare("SELECT COALESCE(SUM(amount),0) FROM payments WHERE DATE_FORMAT(paid_at,'%Y-%m')=?");$q->execute([$month]);$income=(float)$q->fetchColumn();
$q=db()->prepare("SELECT COALESCE(SUM(amount),0) FROM expenses WHERE DATE_FORMAT(spent_at,'%Y-%m')=?");$q->execute([$month]);$expense=(float)$q->fetchColumn();
$balance=(float)db()->query('SELECT (SELECT COALESCE(SUM(amount),0) FROM payments)-(SELECT COALESCE(SUM(amount),0) FROM expenses)')->fetchColumn();
$expected=$students*(float)setting('weekly_fee','3000')*4;
$recent=db()->query("SELECT p.*,s.name,s.student_no FROM payments p JOIN students s ON s.id=p.student_id ORDER BY p.paid_at DESC,p.id DESC LIMIT 6")->fetchAll();
$displayName = $_SESSION['username'] ?? ($_SESSION['full_name'] ?? 'Bendahara');
$flowPct = ($income + $expense) > 0 ? min(100, ($income / ($income + $expense)) * 100) : 0;
$pageTitle='Dashboard';$active='dashboard';require 'layout.php';
?>
<div class="welcome">
  <div>
    <span class="eyebrow">OVERVIEW KAS KELAS</span>
    <h1>Halo, <?=e($displayName)?>! 👋</h1>
    <p>Pantau kondisi kas kelasmu dalam satu tempat.</p>
  </div>
  <a class="btn white" href="payments.php?action=add">＋ Catat Pembayaran</a>
</div>

<div class="stats-grid">
  <div class="stat-card">
    <div class="stat-top"><span>Total Saldo Kas</span><span class="stat-icon green">▣</span></div>
    <strong><?=rupiah($balance)?></strong>
    <small>Akumulasi seluruh transaksi</small>
  </div>
  <div class="stat-card">
    <div class="stat-top"><span>Pemasukan bulan ini</span><span class="stat-icon blue">↙</span></div>
    <strong><?=rupiah($income)?></strong>
    <small>Dari pembayaran mahasiswa</small>
  </div>
  <div class="stat-card">
    <div class="stat-top"><span>Pengeluaran bulan ini</span><span class="stat-icon orange">↗</span></div>
    <strong><?=rupiah($expense)?></strong>
    <small>Penggunaan dana kas</small>
  </div>
  <div class="stat-card">
    <div class="stat-top"><span>Mahasiswa terdaftar</span><span class="stat-icon purple">♙</span></div>
    <strong><?=$students?></strong>
    <small>Anggota kelas aktif</small>
  </div>
</div>

<div class="grid-two">
  <div class="panel">
    <div class="panel-head">
      <div>
        <h3>Arus kas bulan ini</h3>
        <p class="muted">Ringkasan pemasukan dan pengeluaran</p>
      </div>
      <a href="reports.php">Lihat laporan →</a>
    </div>
    <div class="cash-flow">
      <div><small>Pemasukan</small><b class="positive">+ <?=rupiah($income)?></b></div>
      <div><small>Pengeluaran</small><b class="negative">− <?=rupiah($expense)?></b></div>
      <div class="flow-bar"><span style="width:<?=$flowPct?>%"></span></div>
      <small class="muted">Saldo bersih bulan ini: <b><?=rupiah($income-$expense)?></b></small>
    </div>
  </div>

  <div class="panel">
    <div class="panel-head">
      <div>
        <h3>Info kas kelas</h3>
        <p class="muted">Pengaturan iuran</p>
      </div>
      <span class="pill green-pill">Aktif</span>
    </div>
    <div class="info-row"><span>Iuran per minggu</span><b><?=rupiah(setting('weekly_fee','3000'))?></b></div>
    <div class="info-row"><span>Perkiraan target 4 minggu</span><b><?=rupiah($expected)?></b></div>
    <div class="info-row"><span>Nama kelas</span><b><?=e(setting('class_name','Kelas Perkuliahan'))?></b></div>
  </div>
</div>

<div class="panel">
  <div class="panel-head">
    <div>
      <h3>Pembayaran terbaru</h3>
      <p class="muted">Transaksi kas yang baru dicatat</p>
    </div>
    <div class="head-tools">
      <input class="search-input" placeholder="Cari..." oninput="filterTable(this,'dashboard-payment-table')">
      <a href="payments.php">Semua pembayaran →</a>
    </div>
  </div>
  <div class="table-wrap">
    <table id="dashboard-payment-table">
      <thead>
        <tr><th>Mahasiswa</th><th>Tanggal</th><th>Periode</th><th>Jumlah</th><th>Status</th></tr>
      </thead>
      <tbody>
        <?php if(!$recent):?><tr><td colspan="5" class="empty">Belum ada pembayaran yang dicatat.</td></tr><?php endif;
        foreach($recent as $r):?>
        <tr>
          <td><b><?=e($r['name'])?></b><small><?=e($r['student_no'])?></small></td>
          <td><?=date('d M Y',strtotime($r['paid_at']))?></td>
          <td><?=e($r['period'])?></td>
          <td><b><?=rupiah($r['amount'])?></b></td>
          <td><span class="pill green-pill">Lunas</span></td>
        </tr>
        <?php endforeach?>
      </tbody>
    </table>
  </div>
</div>
<?php require 'footer.php';?>