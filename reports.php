<?php
require 'config.php';require_login();
$from=$_GET['from']??date('Y-m-01');$to=$_GET['to']??date('Y-m-d');
$q=db()->prepare('SELECT COALESCE(SUM(amount),0) FROM payments WHERE paid_at BETWEEN ? AND ?');$q->execute([$from,$to]);$income=(float)$q->fetchColumn();
$q=db()->prepare('SELECT COALESCE(SUM(amount),0) FROM expenses WHERE spent_at BETWEEN ? AND ?');$q->execute([$from,$to]);$expense=(float)$q->fetchColumn();
$q=db()->prepare("SELECT paid_at tanggal,'Pemasukan' jenis,CONCAT('Iuran ',s.name,' · ',p.period) detail,p.amount FROM payments p JOIN students s ON s.id=p.student_id WHERE paid_at BETWEEN ? AND ? UNION ALL SELECT spent_at,'Pengeluaran',CONCAT(title,' · ',category),-amount FROM expenses WHERE spent_at BETWEEN ? AND ? ORDER BY tanggal DESC");$q->execute([$from,$to,$from,$to]);$rows=$q->fetchAll();
$net = $income - $expense;
$pageTitle='Laporan Kas';$active='reports';require 'layout.php';
?>
<div class="page-actions">
  <div>
    <span class="eyebrow" style="background:#e0f2fe;color:#0369a1;margin-bottom:6px">REKAP &amp; CETAK LAPORAN</span>
    <h1>Laporan arus kas</h1>
    <p class="muted">Rekap pemasukan dan pengeluaran sesuai rentang tanggal.</p>
  </div>
  <button class="btn light" type="button" onclick="window.print()">⇩ Cetak / Simpan PDF</button>
</div>

<div class="panel">
  <div class="panel-head">
    <div>
      <h3>Filter rentang tanggal</h3>
      <p class="muted">Pilih periode awal dan akhir untuk memuat ringkasan transaksi</p>
    </div>
  </div>
  <form method="get" class="filter-form">
    <div>
      <label>Dari tanggal</label>
      <input type="date" name="from" value="<?=e($from)?>">
    </div>
    <div>
      <label>Sampai tanggal</label>
      <input type="date" name="to" value="<?=e($to)?>">
    </div>
    <button class="btn primary" type="submit">Tampilkan laporan</button>
  </form>
</div>

<div class="stats-grid three">
  <div class="stat-card">
    <div class="stat-top"><span>Total pemasukan</span><span class="stat-icon green">↙</span></div>
    <strong class="positive">+ <?=rupiah($income)?></strong>
    <small>Kas masuk pada periode terpilih</small>
  </div>
  <div class="stat-card">
    <div class="stat-top"><span>Total pengeluaran</span><span class="stat-icon orange">↗</span></div>
    <strong class="negative">− <?=rupiah($expense)?></strong>
    <small>Kas keluar pada periode terpilih</small>
  </div>
  <div class="stat-card">
    <div class="stat-top"><span>Selisih periode</span><span class="stat-icon purple">▣</span></div>
    <strong class="<?=$net>=0?'positive':'negative'?>"><?=($net<0?'− ':'').rupiah(abs($net))?></strong>
    <small><?=$net>=0?'Surplus kas periode ini':'Defisit kas periode ini'?></small>
  </div>
</div>

<div class="panel">
  <div class="panel-head">
    <div>
      <h3>Detail transaksi</h3>
      <p class="muted"><?=date('d M Y',strtotime($from))?> – <?=date('d M Y',strtotime($to))?> · <?=count($rows)?> transaksi</p>
    </div>
    <input class="search-input" placeholder="Cari transaksi..." oninput="filterTable(this,'report-table')">
  </div>
  <div class="table-wrap">
    <table id="report-table">
      <thead>
        <tr>
          <th>Tanggal</th>
          <th>Jenis</th>
          <th>Keterangan</th>
          <th>Nominal</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($rows as $r):
          $isIn = $r['amount'] >= 0;
        ?>
        <tr>
          <td><?=date('d M Y',strtotime($r['tanggal']))?></td>
          <td><span class="pill <?=$isIn?'green-pill':'orange-pill'?>"><?=e($r['jenis'])?></span></td>
          <td><b><?=e($r['detail'])?></b></td>
          <td class="<?=$isIn?'positive':'negative'?>"><b><?=($isIn?'+ ':'− ').rupiah(abs($r['amount']))?></b></td>
        </tr>
        <?php endforeach?>
        <?php if(!$rows):?>
        <tr><td colspan="4" class="empty">Tidak ada transaksi pada rentang tanggal ini.</td></tr>
        <?php endif?>
      </tbody>
    </table>
  </div>
</div>
<?php require 'footer.php';?>