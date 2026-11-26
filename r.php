
<?php
require 'config.php';

$newPassword = password_hash('rasya12345', PASSWORD_DEFAULT);

$stmt = db()->prepare("UPDATE users SET password = ? WHERE username = 'admin'");
$stmt->execute([$newPassword]);

if ($stmt->rowCount() > 0) {
    echo "Password admin berhasil direset!";
} else {
    echo "Admin tidak ditemukan atau password sudah sama.";
}

