ORLIN FLAKES STOREFRONT

Frontend e-commerce dibuat untuk melengkapi ERP PHP Native + MySQL.

INSTALASI
1. Letakkan folder orlin_flakes_erp4 di htdocs XAMPP.
2. Impor database.sql melalui phpMyAdmin.
3. Pastikan config/database.php sesuai konfigurasi MySQL.
4. Impor storefront/migration_storefront.sql ke database orlin_flakes (menambahkan password pelanggan dan nomor resi).
5. Buka http://localhost/orlin_flakes_erp4/storefront/

FITUR
Beranda, katalog, detail produk, keranjang multi-produk, register/login pelanggan, checkout, metode pembayaran (opsi), COD, pengiriman/ambil sendiri, riwayat pesanan, lacak pesanan, wishlist, akun, tentang kami, kontak, FAQ, syarat dan ketentuan, kebijakan privasi, testimoni, blog, promo.

CATATAN PENTING
- Metode pembayaran transfer/QRIS adalah pilihan pencatatan; belum terhubung ke payment gateway dan tidak otomatis mengonfirmasi pembayaran.
- Biaya pengiriman Rp10.000 merupakan nilai awal contoh yang perlu disesuaikan oleh pengelola.
- Kontak, alamat, peta, dan konten legal perlu dilengkapi dengan informasi bisnis yang benar.
- Login media sosial belum diintegrasikan.
- Untuk produksi, aktifkan HTTPS, tambahkan CSRF protection, rate limiting, dan audit keamanan.
- File migration_storefront.sql menggunakan ALTER TABLE ADD COLUMN IF NOT EXISTS; bila versi MySQL lama tidak mendukung, tambahkan kolom tersebut manual sesuai instruksi pada file.


FITUR PEMBAYARAN DAN KONTAK (UPDATE)
- Setelah menyalin folder project, jalankan contact_settings_migration.sql melalui phpMyAdmin untuk mengisi informasi kontak default pada database yang sudah ada.
- Transfer BCA: 6825623721. Pelanggan mengunggah bukti dari halaman konfirmasi pesanan; admin melihatnya di ERP > Manajemen Pembayaran.
- QRIS yang tersedia adalah GAMBAR DUMMY, bukan QRIS aktif dan tidak boleh digunakan menerima pembayaran.
- Halaman Pengembalian & Penukaran tersedia di storefront/returns.php dan terhubung ke menu ERP Pengembalian & Penukaran.
- Testimoni pelanggan yang tampil adalah ulasan berstatus ditampilkan di tabel reviews.

PEMBARUAN ONGKIR BERDASARKAN JARAK
- Checkout tidak lagi memakai ongkir tetap Rp10.000.
- Pelanggan mengisi alamat, lalu klik "Hitung ongkir".
- Sistem mencari alamat dengan Nominatim (OpenStreetMap) dan menghitung rute jalan menggunakan OSRM, tanpa Google API key.
- Titik awal toko dari tautan peta yang diberikan: -6.2379649, 106.9787135.
- Tarif demo: Rp2.000 per kilometer, dibulatkan ke atas per kilometer, minimum Rp5.000. Ubah aturan tarif di storefront/shipping_quote.php bila diperlukan.
- Jarak dan biaya tersimpan pada orders.shipping_distance_km / orders.shipping_cost dan shipments.shipping_distance_km / shipments.shipping_cost.
- Import database versi baru orlin_flakes_updated.sql, ATAU jika database yang ada sudah terisi, jalankan migration_shipping_distance.sql satu kali melalui phpMyAdmin > database orlin_flakes > SQL. Jangan jalankan keduanya sekaligus, karena kolomnya akan duplikat.
- Perhitungan memerlukan koneksi internet dari komputer/server PHP. Nominatim/OSRM merupakan layanan publik, bisa memiliki batas penggunaan atau sewaktu-waktu tidak tersedia. Bila alamat tidak ditemukan, perjelas alamat dan coba lagi.
