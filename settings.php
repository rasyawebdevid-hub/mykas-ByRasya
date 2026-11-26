<?php
require 'config.php';require_login();verify_csrf();$message='';$isError=false;
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(isset($_POST['save_class'])){foreach(['class_name','weekly_fee','arrears_periods'] as $k){$v=trim($_POST[$k]??'');$q=db()->prepare('INSERT INTO settings(`key`,value) VALUES(?,?) ON DUPLICATE KEY UPDATE value=VALUES(value)');$q->execute([$k,$v]);}$message='Pengaturan kelas berhasil disimpan.';}
 if(isset($_POST['change_password'])){$old=$_POST['old_password']??'';$new=$_POST['new_password']??'';$q=db()->prepare('SELECT password FROM users WHERE id=?');$q->execute([$_SESSION['user_id']]);$hash=$q->fetchColumn();if(password_verify($old,$hash)&&strlen($new)>=8){$q=db()->prepare('UPDATE users SET password=? WHERE id=?');$q->execute([password_hash($new,PASSWORD_DEFAULT),$_SESSION['user_id']]);$message='Password berhasil diubah.';}else{$message='Password lama salah atau password baru kurang dari 8 karakter.';$isError=true;}}
}
$pageTitle='Setting Akun';$active='settings';require 'layout.php';
?>
<div class="page-actions">
  <div>
    <span class="eyebrow" style="background:#f3e8ff;color:#7c3aed;margin-bottom:6px">KONFIGURASI &amp; KEAMANAN</span>
    <h1>Pengaturan aplikasi</h1>
    <p class="muted">Atur identitas kas kelas dan keamanan akun.</p>
  </div>
</div>

<?php if($message):?>
  <div class="alert <?=$isError?'error':'success'?>"><?=e($message)?></div>
<?php endif?>

<div class="grid-two">
  <div class="panel">
    <div class="panel-head">
      <div>
        <h3>Pengaturan kas kelas</h3>
        <p class="muted">Sesuaikan nama kelas, tarif iuran, dan periode tunggakan</p>
      </div>
    </div>
    <form method="post" class="stack-form">
      <input type="hidden" name="csrf" value="<?=csrf()?>">
      <input type="hidden" name="save_class" value="1">
      <div>
        <label>Nama kelas</label>
        <input name="class_name" value="<?=e(setting('class_name','Kelas Perkuliahan'))?>" required>
      </div>
      <div>
        <label>Iuran per minggu (Rp)</label>
        <input type="number" name="weekly_fee" min="1" value="<?=e(setting('weekly_fee','3000'))?>" required>
      </div>
      <div>
        <label>Periode tunggakan (minggu)</label>
        <input type="number" name="arrears_periods" min="1" value="<?=e(setting('arrears_periods','4'))?>" required>
        <small class="muted">Digunakan sebagai dasar estimasi di menu Tunggakan.</small>
      </div>
      <button class="btn primary" type="submit">Simpan pengaturan</button>
    </form>
  </div>

  <div class="panel">
    <div class="panel-head">
      <div>
        <h3>Keamanan akun</h3>
        <p class="muted">Perbarui password secara berkala agar akun tetap aman</p>
      </div>
    </div>
    <form method="post" class="stack-form">
      <input type="hidden" name="csrf" value="<?=csrf()?>">
      <input type="hidden" name="change_password" value="1">
      <div>
        <label>Password saat ini</label>
        <input type="password" name="old_password" autocomplete="current-password" required>
      </div>
      <div>
        <label>Password baru</label>
        <input type="password" name="new_password" autocomplete="new-password" minlength="8" required>
        <small class="muted">Minimal 8 karakter.</small>
      </div>
      <button class="btn primary" type="submit">Ubah password</button>
    </form>
  </div>
</div>

<div class="panel">
  <div class="panel-head">
    <div>
      <h3>Tentang MyKas</h3>
      <p class="muted">MyKas by Rasya membantu pencatatan kas perkuliahan: data mahasiswa, pembayaran, pengeluaran, tunggakan, dan laporan arus kas.</p>
    </div>
    <span class="pill green-pill">Versi 1.0 · PHP + MySQL</span>
  </div>
</div>
<?php require 'footer.php';?>