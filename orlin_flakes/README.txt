ORLIN FLAKES ERP - PHP NATIVE + MYSQL
=====================================

FITUR YANG SUDAH DIBUAT
- Login admin dengan password_hash/password_verify
- Dashboard ringkasan
- CRUD Produk
- CRUD Kategori
- CRUD Pelanggan
- CRUD Bahan Baku
- Pembuatan pesanan (satu produk per pesanan pada versi awal)
- Stok produk berkurang saat pesanan dibuat
- Pembayaran dan perubahan status pembayaran
- Pengiriman/self-pickup dan perubahan status
- Pencatatan pengeluaran
- Database mencakup tabel pendukung retur, promo, testimoni, CRM, dan riwayat stok

CARA INSTAL DI XAMPP
1. Ekstrak folder orlin_flakes_erp ke C:\xampp\htdocs\
   Hasilnya: C:\xampp\htdocs\orlin_flakes_erp\
2. Jalankan Apache dan MySQL dari XAMPP Control Panel.
3. Buka http://localhost/phpmyadmin
4. Pilih tab Import, pilih file database.sql dari folder project, lalu klik Import/Go.
   Alternatif: buka database.sql, salin isinya ke tab SQL dan jalankan.
5. Buka http://localhost/orlin_flakes_erp/setup_admin.php
6. Gunakan login:
   Username: admin
   Password: AdminOF123!
7. Buka http://localhost/orlin_flakes_erp/login.php
8. Setelah setup berhasil, HAPUS setup_admin.php.

KONFIGURASI DATABASE
File config/database.php menggunakan:
Host: localhost
Database: orlin_flakes
Username: root
Password: kosong (default XAMPP)
Jika konfigurasi MySQL berbeda, ubah file itu.

PENTING
- Harga produk, stok, dan data supplier awal adalah data contoh. Sesuaikan dengan laporan/data UMKM yang benar.
- Sistem ini adalah starter project untuk pembelajaran, bukan aplikasi produksi yang telah diaudit.
- Versi pesanan saat ini mendukung satu jenis produk dalam satu order. Untuk keranjang multi-produk, perlu modul lanjutan.
- Stok produk dikurangi saat pesanan dibuat. Pembatalan pesanan belum otomatis mengembalikan stok; perlu prosedur pembatalan yang aman sebelum penggunaan operasional.
- Sebelum dipakai sungguhan, tambahkan CSRF protection, validasi otorisasi per role, logging, backup, dan HTTPS.


MODUL TAMBAHAN ERP (paket pengembangan)
=======================================
Paket ini menambahkan:
- Manajemen Stok produk dan peringatan stok minimum
- Pengembalian dan Penukaran
- Riwayat Pesanan Pelanggan
- Lacak Pesanan untuk pelanggan (track_order.php)
- Pengguna/Administrator dan pengaturan role
- Pengaturan Website
- Laporan Keuangan (pendapatan dan pengeluaran)
- CRM: interaksi dan analisis pelanggan
- Analitik penjualan dan produk terlaris
- Upload gambar produk dan kategori

PENTING - UNTUK DATABASE YANG SUDAH ADA:
1. Backup database orlin_flakes melalui phpMyAdmin > Ekspor.
2. Pilih database orlin_flakes > tab Impor.
3. Import file upgrade_modules.sql satu kali untuk menambah kolom gambar kategori dan tabel pengaturan/kunjungan.
   Jangan jalankan file ini berulang kali karena perintah ALTER TABLE menambah kolom satu kali.
4. Salin/ekstrak semua file proyek ke folder htdocs, backup folder lama terlebih dahulu.
5. Pastikan config/database.php menunjuk ke database orlin_flakes.
6. Pastikan folder proyek dapat menulis ke folder uploads; aplikasi akan membuat uploads/products dan uploads/categories saat gambar diunggah.
7. Login admin lalu gunakan menu di sidebar untuk membuka modul tambahan.

Untuk instalasi database BARU, gunakan database.sql yang sudah mencakup tabel/kolom tambahan; tidak perlu menjalankan upgrade_modules.sql.
Catatan analitik: jumlah kunjungan saat ini dihitung dari halaman lacak pesanan yang dibuka. Jika ingin analitik pengunjung seluruh website pelanggan, halaman frontend perlu memasang pencatatan kunjungan juga.


PEMBARUAN CRM, PESAN KONTAK, TESTIMONI, DAN AMBIL SENDIRI
1. Import file migration_pickup_contact_reviews.sql melalui phpMyAdmin setelah memilih database orlin_flakes.
2. Pastikan migration berhasil sebelum menguji formulir Kontak, Manajemen Pesan Kontak, dan checkout Ambil Sendiri.
3. Menu ERP baru: Manajemen Pesan Kontak dan Manajemen Testimoni.
4. CRM menampilkan pesan kontak yang terhubung ke data pelanggan berdasarkan email/nomor telepon; catatan tindak lanjut dikelola dari Manajemen Pesan Kontak.
5. Alur Ambil Sendiri: pelanggan memilih tanggal/jam, admin mengonfirmasi melalui Pengiriman & Ambil Sendiri (status diproses), lalu mengubah status ke siap_diambil dan sudah_diambil sesuai proses.
6. QRIS pada proyek tetap merupakan dummy untuk demo, bukan kode pembayaran aktif.

PEMBARUAN ONGKIR DAN LAPORAN (21 Oktober 2026)
- Ongkir: Instant Rp3.500/km, Reguler Rp2.000/km, Ambil Sendiri gratis.
- Checkout menggunakan estimasi jarak manual (km); ongkir dihitung dan perlu diverifikasi kedai.
- Jika memakai database lama, jalankan migration_shipping_service.sql sekali di database orlin_flakes.
- cart.php diperbaiki agar jumlah produk dapat diperbarui dan form hapus tidak bertumpuk.
- analytics.php kini dapat difilter berdasarkan bulan/tahun dan menampilkan nama produk, jumlah terjual, jumlah pesanan, dan nilai penjualan.
