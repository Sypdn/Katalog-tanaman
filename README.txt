KATALOG DIGITAL TANAMAN DAN BIBIT – AKU HATI
Versi dinamis PHP + MySQL

ISI PAKET
- index.php: website publik, mempertahankan struktur dan desain prototype revisi.
- css/style.css: stylesheet asli dari ZIP revisi (dipertahankan).
- js/app.js: pencarian, filter, navigasi, detail, dan pemuatan data dari API PHP.
- api/tanaman.php: endpoint untuk mengambil data tanaman dari MySQL.
- config/database.php: konfigurasi koneksi PDO; mendukung variabel lingkungan untuk hosting.
- admin/: login, dashboard, pengelolaan tanaman, kategori, dan logout.
- database.sql: membuat database dan tabel.
- database_seed_contoh.sql: data contoh dari prototype revisi (opsional).
- setup_admin.php: membuat satu akun admin pertama; hapus setelah selesai.
- uploads/tanaman/: lokasi penyimpanan foto yang diunggah.

CARA MENJALANKAN DI XAMPP
1. Pastikan Apache dan MySQL aktif di XAMPP.
2. Ekstrak folder katalog_aku_hati_dinamis ke C:\xampp\htdocs\
3. Buka http://localhost/phpmyadmin
4. Pilih tab Import, lalu impor database.sql.
5. (Opsional) impor database_seed_contoh.sql untuk memasukkan 8 tanaman contoh.
   Semua data contoh ditandai sebagai "Referensi relevan", bukan koleksi aktual Aku Hati.
6. Periksa config/database.php. XAMPP standar biasanya memakai user root dan password kosong.
7. Buka http://localhost/katalog_aku_hati_dinamis/setup_admin.php
8. Buat satu akun admin untuk pengurus Aku Hati. Gunakan password unik minimal 10 karakter.
9. Setelah akun dibuat, HAPUS setup_admin.php.
10. Buka website: http://localhost/katalog_aku_hati_dinamis/
11. Dashboard admin: http://localhost/katalog_aku_hati_dinamis/admin/login.php

PENGGUNAAN DASHBOARD
- Login menggunakan akun pengurus.
- Kelola Tanaman: tambah, edit, arsipkan, atau hapus data (hapus selalu meminta konfirmasi yang menyebut nama tanaman).
- Arsip Tanaman: daftar tanaman yang disembunyikan dari katalog. Bisa dipulihkan atau dihapus permanen.
- Kategori: tambah dan hapus kategori. Kategori yang masih dipakai tanaman (termasuk yang diarsipkan) tidak bisa dihapus.
- Pilih "Tanaman Aku Hati" hanya jika sudah dikonfirmasi dengan pengurus.
- Gunakan foto milik sendiri/berizin. Maksimal 2 MB, JPG/PNG/WEBP.
- Baris manfaat, cara menanam, dan perawatan diisi satu poin per baris.
- Status Arsip menyembunyikan data dari katalog publik tanpa menghapusnya.

PENTING SEBELUM HOSTING
1. Buat database dan user database di panel hosting.
2. Impor database.sql (dan seed bila memang dibutuhkan).
3. Atur APP_ENV=production serta DB_HOST, DB_NAME, DB_USER, dan DB_PASS melalui variabel lingkungan hosting. Jika panel tidak menyediakan variabel lingkungan, ubah nilai fallback pada config/database.php, ubah $appEnv menjadi production, dan pastikan folder config diblokir dari akses web.
4. Unggah file proyek ke document root hosting.
5. Pastikan folder uploads/tanaman dapat ditulisi oleh PHP.
6. Gunakan HTTPS.
7. Buat akun admin melalui setup_admin.php, lalu segera hapus file tersebut. Halaman setup otomatis tidak tersedia lagi setelah akun admin dibuat, tetapi file tetap harus dihapus.
8. Jangan mengunggah kredensial database ke repositori publik.
9. Buat backup database secara berkala.

KEAMANAN YANG SUDAH DITERAPKAN (TETAP WAJIB DIUJI PADA HOSTING)
- Password admin disimpan menggunakan password_hash().
- Verifikasi password menggunakan password_verify().
- Query menggunakan PDO prepared statements.
- Halaman admin dilindungi session.
- Form perubahan data memakai token CSRF.
- Output teks di-escape sebelum ditampilkan.
- Upload memvalidasi gambar asli (JPG/PNG/WEBP), maksimal 2 MB dan batas dimensi.
- Session memakai cookie HttpOnly, SameSite, strict mode, masa tidak aktif 30 menit, dan rotasi ID.
- Login dibatasi maksimal 5 kegagalan per kombinasi IP+username dalam 15 menit.
- Logout menggunakan POST + CSRF; header keamanan dasar diterapkan.
- Folder config, includes, dan uploads memiliki aturan akses server melalui .htaccess.
- .htaccess di folder utama memblokir unduhan database.sql, README.txt, dan berkas .sql/.md/.log/.bak/.ini, serta memasang header keamanan (CSP, X-Frame-Options, HSTS saat HTTPS). Perlu Apache dengan mod_headers; di server lain (Nginx/IIS) atur setara di konfigurasi server.
- Login juga dibatasi 20 kegagalan per IP dalam 15 menit (agar tebakan tidak lolos dengan mengganti username), dan username yang tidak ada tetap diproses selama waktu yang sama.
- Sesi admin berakhir 30 menit tanpa aktivitas atau 8 jam sejak login.
- Hapus tanaman, hapus kategori, arsipkan, dan pulihkan hanya menerima POST dengan token CSRF; hapus kategori diperiksa ulang di server.
- Dengan APP_ENV=production, pesan error PHP tidak ditampilkan ke pengunjung.

ANIMASI KATALOG PUBLIK
- css/motion.css dan js/motion.js: muncul saat scroll, hero 3D, kartu miring 3D mengikuti kursor, cahaya hero yang bergeser. Tanpa library.
- Tombol "Jeda animasi" di hero menghentikan gerak hero. Pengguna dengan pengaturan "kurangi gerak" di perangkatnya melihat halaman tanpa animasi.
- Untuk mematikan semua animasi, hapus dua baris yang memuat motion.css dan motion.js di index.php.

YANG PERLU DIUJI SETELAH DIUNGGAH KE HOSTING
- Buka alamat /database.sql dan /README.txt di browser: harus menampilkan 403/404, bukan mengunduh file.
- Periksa header respons (DevTools > Network) memuat Content-Security-Policy. Jika tidak ada, mod_headers belum aktif.

BATASAN VERSI AWAL
- Satu akun admin untuk pengurus Aku Hati.
- Tidak ada pendaftaran akun publik, transaksi, pemesanan, atau stok bibit.
- Informasi panduan umum dan halaman tentang masih mengikuti konten prototype.
- Delapan data contoh adalah referensi awal, bukan data aktual kelompok.
- Konfirmasi data tanaman, foto, manfaat, dan informasi bibit sebelum publikasi.

CATATAN
Paket ini merupakan fondasi pengembangan. Uji dahulu di XAMPP sebelum diunggah ke hosting. Hosting dapat memiliki pengaturan PHP, batas upload, dan kredensial database yang berbeda.
