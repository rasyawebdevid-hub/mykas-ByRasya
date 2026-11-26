<?php
require 'config.php';require_login();verify_csrf();
if($_SERVER['REQUEST_METHOD']==='POST'){$amount=(int)$_POST['amount'];if($amount>0){$q=db()->prepare('INSERT INTO expenses(title,amount,spent_at,category,note) VALUES(?,?,?,?,?)');$q->execute([trim($_POST['title']),$amount,$_POST['spent_at'],trim($_POST['category']),trim($_POST['note'])]);}redirect('expenses.php');}
if(isset($_GET['delete'])){db()->prepare('DELETE FROM expenses WHERE id=?')->execute([(int)$_GET['delete']]);redirect('expenses.php');}
$rows=db()->query('SELECT * FROM expenses ORDER BY spent_at DESC,id DESC')->fetchAll();
$totalExpense = array_sum(array_column($rows, 'amount'));
$pageTitle='Pengeluaran';$active='expenses';require 'layout.php';
?>
<div class="page-actions">
  <div>
    <span class="eyebrow" style="background:#ffedd5;color:#c2410c;margin-bottom:6px">DANA KELUAR &amp; TRANSPARANSI</span>
    <h1>Pengeluaran kas</h1>
    <p class="muted">Catat penggunaan dana agar arus kas tetap transparan.</p>
  </div>
</div>

<div class="stats-grid two">
  <div class="stat-card">
    <div class="stat-top"><span>Total seluruh pengeluaran</span><span class="stat-icon orange">↗</span></div>
    <strong class="negative"><?=rupiah($totalExpense)?></strong>
    <small>Akumulasi semua dana kas terpakai</small>
  </div>
  <div class="stat-card">
    <div class="stat-top"><span>Jumlah transaksi keluar</span><span class="stat-icon purple">▤</span></div>
    <strong><?=count($rows)?> transaksi</strong>
    <small>Tercatat rapi dalam riwayat</small>
  </div>
</div>

<div class="panel">
  <div class="panel-head">
    <div>
      <h3>Tambah pengeluaran</h3>
      <p class="muted">Isi detail keperluan, nominal, dan kategori penggunaan kas</p>
    </div>
  </div>
  <form method="post" class="form-grid">
    <input type="hidden" name="csrf" value="<?=csrf()?>">
    <div>
      <label>Nama pengeluaran</label>
      <input name="title" required placeholder="Contoh: Fotokopi materi">
    </div>
    <div>
      <label>Jumlah (Rp)</label>
      <input type="number" name="amount" min="1" required placeholder="50000">
    </div>
    <div>
      <label>Tanggal</label>
      <input type="date" name="spent_at" value="<?=date('Y-m-d')?>" required>
    </div>
    <div>
      <label>Kategori</label>
      <select name="category">
        <option>Operasional</option>
        <option>Konsumsi</option>
        <option>Perlengkapan</option>
        <option>Kegiatan kelas</option>
        <option>Lainnya</option>
      </select>
    </div>
    <div class="wide">
      <label>Catatan (opsional)</label>
      <input name="note" placeholder="Keterangan tambahan">
    </div>
    <div class="form-buttons">
      <button class="btn primary" type="submit">＋ Simpan pengeluaran</button>
    </div>
  </form>
</div>

<div class="panel">
  <div class="panel-head">
    <div>
      <h3>Riwayat pengeluaran</h3>
      <p class="muted"><?=count($rows)?> transaksi tercatat</p>
    </div>
    <input class="search-input" placeholder="Cari keperluan / kategori..." oninput="filterTable(this,'expense-table')">
  </div>
  <div class="table-wrap">
    <table id="expense-table">
      <thead>
        <tr>
          <th>Keperluan</th>
          <th>Kategori</th>
          <th>Tanggal</th>
          <th>Jumlah</th>
          <th>Catatan</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($rows as $r):
          $catPill = match($r['category']) {
            'Konsumsi' => 'orange-pill',
            'Perlengkapan' => 'green-pill',
            default => ''
          };
        ?>
        <tr>
          <td><b><?=e($r['title'])?></b></td>
          <td><span class="pill <?=$catPill?>"><?=e($r['category'])?></span></td>
          <td><?=date('d M Y',strtotime($r['spent_at']))?></td>
          <td class="negative"><b>− <?=rupiah($r['amount'])?></b></td>
          <td><?=e($r['note']?:'—')?></td>
          <td><a class="danger-link" onclick="return confirm('Hapus pengeluaran ini?')" href="?delete=<?=$r['id']?>">Hapus</a></td>
        </tr>
        <?php endforeach?>
        <?php if(!$rows):?>
        <tr><td colspan="6" class="empty">Belum ada pengeluaran yang dicatat.</td></tr>
        <?php endif?>
      </tbody>
    </table>
  </div>
</div>
<?php require 'footer.php';?>