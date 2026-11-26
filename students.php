<?php
require 'config.php';require_login();verify_csrf();
if($_SERVER['REQUEST_METHOD']==='POST'){
 $id=(int)($_POST['id']??0);$name=trim($_POST['name']??'');$no=trim($_POST['student_no']??'');$phone=trim($_POST['phone']??'');
 if($name && $no){if($id){$q=db()->prepare('UPDATE students SET name=?,student_no=?,phone=? WHERE id=?');$q->execute([$name,$no,$phone,$id]);}else{$q=db()->prepare('INSERT INTO students(name,student_no,phone) VALUES(?,?,?)');$q->execute([$name,$no,$phone]);}}
 redirect('students.php');
}
if(isset($_GET['delete'])){db()->prepare('DELETE FROM students WHERE id=?')->execute([(int)$_GET['delete']]);redirect('students.php');}
$edit=null;if(isset($_GET['edit'])){$q=db()->prepare('SELECT * FROM students WHERE id=?');$q->execute([(int)$_GET['edit']]);$edit=$q->fetch();}
$rows=db()->query('SELECT s.*,COALESCE((SELECT SUM(amount) FROM payments p WHERE p.student_id=s.id),0) paid FROM students s ORDER BY s.name')->fetchAll();
$totalPaidAll = array_sum(array_column($rows, 'paid'));
$pageTitle='Data Mahasiswa';$active='students';require 'layout.php';
?>
<div class="page-actions">
  <div>
    <span class="eyebrow" style="background:#f3e8ff;color:#7c3aed;margin-bottom:6px">ANGGOTA KELAS &amp; DATA</span>
    <h1>Daftar mahasiswa</h1>
    <p class="muted">Kelola data anggota kelas yang mengikuti kas.</p>
  </div>
  <a class="btn primary" href="#form-mahasiswa">＋ Tambah Mahasiswa</a>
</div>

<div class="stats-grid two">
  <div class="stat-card">
    <div class="stat-top"><span>Mahasiswa terdaftar</span><span class="stat-icon purple">♙</span></div>
    <strong><?=count($rows)?> orang</strong>
    <small>Anggota aktif dalam kas kelas</small>
  </div>
  <div class="stat-card">
    <div class="stat-top"><span>Total iuran terkumpul</span><span class="stat-icon green">↙</span></div>
    <strong class="positive"><?=rupiah($totalPaidAll)?></strong>
    <small>Akumulasi setoran seluruh mahasiswa</small>
  </div>
</div>

<div class="panel" id="form-mahasiswa">
  <div class="panel-head">
    <div>
      <h3><?=$edit?'Edit mahasiswa':'Tambah mahasiswa baru'?></h3>
      <p class="muted"><?=$edit?'Perbarui informasi mahasiswa terpilih':'Lengkapi nama dan NIM untuk menambahkan anggota baru'?></p>
    </div>
  </div>
  <form method="post" class="form-grid">
    <input type="hidden" name="csrf" value="<?=csrf()?>">
    <input type="hidden" name="id" value="<?=e($edit['id']??'')?>">
    <div>
      <label>Nama lengkap</label>
      <input name="name" required value="<?=e($edit['name']??'')?>" placeholder="Nama mahasiswa">
    </div>
    <div>
      <label>NIM</label>
      <input name="student_no" required value="<?=e($edit['student_no']??'')?>" placeholder="Nomor induk mahasiswa">
    </div>
    <div>
      <label>No. WhatsApp (opsional)</label>
      <input name="phone" value="<?=e($edit['phone']??'')?>" placeholder="08xxxxxxxxxx">
    </div>
    <div class="form-buttons">
      <button class="btn primary" type="submit">Simpan</button>
      <?php if($edit):?><a class="btn light" href="students.php">Batal</a><?php endif?>
    </div>
  </form>
</div>

<div class="panel">
  <div class="panel-head">
    <div>
      <h3>Mahasiswa terdaftar</h3>
      <p class="muted"><?=$rows?count($rows):0?> mahasiswa</p>
    </div>
    <input class="search-input" placeholder="Cari nama / NIM..." oninput="filterTable(this,'student-table')">
  </div>
  <div class="table-wrap">
    <table id="student-table">
      <thead>
        <tr>
          <th>Mahasiswa</th>
          <th>NIM</th>
          <th>No. WhatsApp</th>
          <th>Total dibayar</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($rows as $r):?>
        <tr>
          <td><b><?=e($r['name'])?></b></td>
          <td><span class="pill"><?=e($r['student_no'])?></span></td>
          <td><?=e($r['phone']?:'—')?></td>
          <td class="positive"><b><?=rupiah($r['paid'])?></b></td>
          <td class="actions">
            <a href="?edit=<?=$r['id']?>">Edit</a>
            <a class="danger-link" onclick="return confirm('Hapus mahasiswa ini? Transaksi terkait juga akan terhapus.')" href="?delete=<?=$r['id']?>">Hapus</a>
          </td>
        </tr>
        <?php endforeach?>
        <?php if(!$rows):?>
        <tr><td colspan="5" class="empty">Belum ada mahasiswa. Tambahkan data pertama.</td></tr>
        <?php endif?>
      </tbody>
    </table>
  </div>
</div>
<?php require 'footer.php';?>