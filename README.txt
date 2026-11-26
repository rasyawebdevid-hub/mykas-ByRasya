MYKAS BY RASYA — PETUNJUK INSTALASI

Kebutuhan:
- XAMPP / Apache + PHP 8.0 atau lebih baru
- MySQL / MariaDB
- Browser modern

CARA INSTALL (Linux Mint / XAMPP):
1. Ekstrak folder "mykas-by-rasya".
2. Salin folder tersebut ke /opt/lampp/htdocs/
   sehingga menjadi /opt/lampp/htdocs/mykas-by-rasya
3. Jalankan XAMPP:
   sudo /opt/lampp/lampp start
4. Buka phpMyAdmin: http://localhost/phpmyadmin
5. Pilih tab Import, lalu import file database/mykas_db.sql
6. Buka aplikasi: http://localhost/mykas-by-rasya

LOGIN AWAL:
Username: admin
Password: password

PENTING:
- Setelah login, buka Setting Akun dan segera ubah password.
- Default iuran adalah Rp3.000 per minggu.
- Perhitungan tunggakan adalah estimasi berdasarkan jumlah minggu di Setting Akun (default 4 minggu), dikurangi total pembayaran tercatat. Atur periodenya sesuai kebutuhan kelas.
- Laporan dapat dicetak atau disimpan menjadi PDF melalui tombol "Cetak / Simpan PDF".
- Untuk mengubah kredensial database, edit DB_HOST, DB_NAME, DB_USER, DB_PASS di config.php.

FITUR:
- Dashboard saldo, pemasukan, pengeluaran, mahasiswa
- CRUD data mahasiswa
- Pencatatan pembayaran kas
- Pencatatan pengeluaran kas
- Rekap estimasi tunggakan
- Laporan arus kas berdasarkan rentang tanggal
- Pencarian data pada daftar mahasiswa, pembayaran, pengeluaran, tunggakan, laporan, dan pembayaran terbaru di dashboard
- Setting nama kelas, iuran, periode tunggakan dan password akun

Catatan:
Versi awal ini memakai PHP native + PDO + MySQL, tanpa framework dan tanpa dependensi Composer.
