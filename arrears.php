<?php
require 'config.php';require_login();
$students=db()->query('SELECT s.id,s.name,s.student_no,COALESCE(SUM(p.amount),0) paid FROM students s LEFT JOIN payments p ON p.student_id=s.id GROUP BY s.id ORDER BY s.name')->fetchAll();
$fee=(int)setting('weekly_fee','3000');$periods=(int)setting('arrears_periods','4');$rows=[];$total=0;
foreach($students as $s){$due=$fee*$periods;$arrears=max(0,$due-(int)$s['paid']);$total+=$arrears;$rows[]=array_merge($s,['due'=>$due,'arrears'=>$arrears]);}
$pageTitle='Tunggakan';$active='arrears';require 'layout.php';
?>
<div class="page-actions">
  <div>
    <span class="eyebrow" style="background:#f3e8ff;color:#7c3aed;margin-bottom:6px">REKAP &amp; ESTIMASI</span>
    <h1>Rekap tunggakan</h1>
    <p class="muted">Estimasi tunggakan berdasarkan periode yang ditentukan di pengaturan.</p>
  </div>
  <a class="btn light" href="settings.php">⚙ Atur Periode</a>
</div>

<div class="stats-grid two">
  <div class="stat-card">
    <div class="stat-top"><span>Total estimasi tunggakan</span><span class="stat-icon orange">◷</span></div>
    <strong class="negative"><?=rupiah($total)?></strong>
    <small>Akumulasi kekurangan seluruh mahasiswa</small>
  </div>
  <div class="stat-card">
    <div class="stat-top"><span>Periode perhitungan</span><span class="stat-icon purple">▣</span></div>
    <strong><?=$periods?> minggu</strong>
    <small>Iuran <?=rupiah($fee)?> per minggu</small>
  </div>
</div>

<div class="alert">
  Catatan: sistem menghitung estimasi kewajiban <?=$periods?> minggu dikurangi seluruh pembayaran yang tercatat. Sesuaikan periode agar rekap sesuai kondisi kelas.
</div>

<div class="panel">
  <div class="panel-head">
    <div>
      <h3>Daftar tunggakan mahasiswa</h3>
      <p class="muted">Cek status lunas dan sisa kewajiban tiap anggota</p>
    </div>
    <input class="search-input" placeholder="Cari mahasiswa..." oninput="filterTable(this,'arrears-table')">
  </div>
  <div class="table-wrap">
    <table id="arrears-table">
      <thead>
        <tr>
          <th>Mahasiswa</th>
          <th>Total kewajiban</th>
          <th>Sudah dibayar</th>
          <th>Tunggakan</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($rows as $r):?>
        <tr>
          <td><b><?=e($r['name'])?></b><small><?=e($r['student_no'])?></small></td>
          <td><?=rupiah($r['due'])?></td>
          <td class="positive"><?=rupiah($r['paid'])?></td>
          <td><b class="<?=$r['arrears']?'negative':'positive'?>"><?=rupiah($r['arrears'])?></b></td>
          <td><span class="pill <?=$r['arrears']?'orange-pill':'green-pill'?>"><?=$r['arrears']?'Belum lunas':'Lunas'?></span></td>
        </tr>
        <?php endforeach?>
        <?php if(!$rows):?>
        <tr><td colspan="5" class="empty">Belum ada data mahasiswa.</td></tr>
        <?php endif?>
      </tbody>
    </table>
  </div>
</div>
<?php require 'footer.php';?>