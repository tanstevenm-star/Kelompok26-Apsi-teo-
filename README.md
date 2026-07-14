# Perpus Digital — PHP & MySQL

Website ini dibuat sesuai rancangan sistem perpustakaan pada laporan: dua aktor (Admin dan Anggota), login/verifikasi akun, manajemen buku, manajemen anggota, pencarian katalog, peminjaman dengan validasi stok/kuota/denda, pengembalian dan denda otomatis, riwayat/notifikasi jatuh tempo, serta laporan CSV dan cetak PDF.

## Cara menjalankan di XAMPP / VS Code
1. Salin folder `perpus-app` ke `C:/xampp/htdocs/`.
2. Jalankan Apache dan MySQL dari XAMPP.
3. Buka phpMyAdmin lalu import `database/perpus_app.sql`.
4. Pastikan `config/database.php` memakai host `localhost`, user `root`, password kosong, database `perpus_app`.
5. Buka `http://localhost/perpus-app/`.

## Cara hosting di cPanel / InfinityFree
1. Buat database MySQL di control panel.
2. Import `database/perpus_app.sql` melalui phpMyAdmin hosting. Bila database sudah dibuat oleh hosting, hapus/abaikan baris `CREATE DATABASE` dan `USE perpus_app` lalu pilih database hosting sebelum import.
3. Upload seluruh isi folder ke `htdocs` atau `public_html`.
4. Edit `config/database.php` sesuai DB Host, DB Username, DB Password, dan DB Name dari hosting.
5. Buka domain Anda.

## Akun demo
- Admin: `admin` / `admin123`
- Anggota: `anggota` / `anggota123`

## Aturan bisnis
- Maksimal 3 buku aktif per anggota.
- Lama pinjam default 7 hari.
- Denda keterlambatan Rp1.000/hari.
- Peminjaman ditolak bila stok habis, kuota penuh, atau ada denda belum dibayar.
