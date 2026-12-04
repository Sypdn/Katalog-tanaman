# Katalog Digital Tanaman dan Bibit Aku Hati

Website katalog tanaman dan bibit untuk kelompok Aku Hati, Desa Wanasaba Daya. Pengunjung dapat mencari dan menelusuri tanaman, sedangkan pengurus mengelola datanya lewat dashboard admin. Dibuat dengan PHP dan MySQL, tanpa framework dan tanpa library JavaScript.

Katalog ini adalah media informasi dan dokumentasi. Tidak ada jual beli, pemesanan, atau pencatatan stok bibit.

## Daftar isi

1. [Fitur](#fitur)
2. [Kebutuhan](#kebutuhan)
3. [Struktur proyek](#struktur-proyek)
4. [Menjalankan di XAMPP](#menjalankan-di-xampp)
5. [Konfigurasi](#konfigurasi)
6. [Memakai dashboard admin](#memakai-dashboard-admin)
7. [Basis data](#basis-data)
8. [Keamanan](#keamanan)
9. [Animasi](#animasi)
10. [Deploy ke hosting](#deploy-ke-hosting)
11. [Batasan](#batasan)

## Fitur

### Halaman publik

| Halaman | Isi |
|---|---|
| Beranda | Pengenalan program, kategori, dan tanaman pilihan |
| Katalog Tanaman | Daftar semua tanaman aktif |
| Pencarian | Cari lewat nama, kategori, atau deskripsi singkat, lalu urutkan A–Z atau Z–A |
| Filter | Saring menurut kategori dan keterkaitan koleksi (Aku Hati atau referensi) |
| Detail Tanaman | Manfaat, cara menanam, perawatan, informasi bibit, dan dokumentasi |
| Panduan Menanam | Enam langkah dasar menanam di rumah |
| Tentang Aku Hati | Tujuan katalog dan catatan pengembangan |

Halaman publik berupa satu halaman (`index.php`) yang berpindah bagian lewat hash URL dan memuat data dari `api/tanaman.php`.

### Dashboard admin

| Halaman | Fungsi |
|---|---|
| Login Admin | Masuk dengan akun pengurus |
| Dashboard | Ringkasan jumlah tanaman, kategori, dan koleksi Aku Hati, plus akses cepat |
| Kelola Tanaman | Daftar tanaman aktif dengan aksi Edit, Arsipkan, dan Hapus |
| Tambah dan Edit Tanaman | Form data tanaman lengkap |
| Upload Foto | Unggah foto di dalam form tambah dan edit |
| Hapus Tanaman | Hapus permanen setelah konfirmasi yang menyebut nama tanaman |
| Kelola Kategori | Daftar kategori beserta jumlah tanaman |
| Tambah dan Hapus Kategori | Kategori yang masih dipakai tanaman tidak bisa dihapus |
| Arsip Tanaman | Sembunyikan tanaman dari katalog tanpa menghapus, lalu pulihkan atau hapus permanen |
| Akun Admin | Ubah nama admin, username, dan password setelah mengonfirmasi password saat ini |
| Logout Admin | Keluar dari sesi |

## Kebutuhan

- PHP 8.x dengan ekstensi `pdo_mysql`. Diuji pada PHP 8.3.
- MySQL atau MariaDB. Diuji pada MariaDB.
- Apache dengan `mod_headers` agar semua aturan di `.htaccess` berlaku.
- XAMPP untuk uji lokal.

## Struktur proyek

```
.
├── index.php                  Website publik
├── setup_admin.php            Membuat akun admin pertama (hapus setelah dipakai)
├── database.sql               Skema basis data
├── database_seed_contoh.sql   Delapan data contoh (opsional)
├── .htaccess                  Header keamanan dan pemblokiran berkas teknis
├── admin/                     Halaman dashboard dan aksi admin
├── api/
│   └── tanaman.php            Endpoint JSON data tanaman aktif
├── config/
│   └── database.php           Koneksi PDO dan variabel lingkungan
├── includes/                  Fungsi bersama, sesi, CSRF, upload, header dan footer admin
├── css/
│   ├── style.css              Gaya situs publik
│   ├── motion.css             Animasi situs publik
│   ├── admin.css              Gaya dasar dashboard
│   └── admin/                 Gaya per halaman admin
├── js/
│   ├── app.js                 Navigasi, pencarian, filter, dan detail
│   ├── motion.js              Animasi scroll dan 3D
│   └── admin.js               Dialog konfirmasi hapus
└── uploads/tanaman/           Foto yang diunggah
```

## Menjalankan di XAMPP

1. Aktifkan Apache dan MySQL di XAMPP.
2. Salin folder proyek ke `C:\xampp\htdocs\katalog_aku_hati_dinamis\`.
3. Buka `http://localhost/phpmyadmin`, pilih tab **Import**, lalu impor `database.sql`.
4. Impor `database_seed_contoh.sql` jika ingin delapan tanaman contoh. Semuanya bertanda "Referensi relevan", bukan koleksi nyata Aku Hati.
5. Periksa `config/database.php`. XAMPP standar memakai user `root` dengan password kosong.
6. Buka `http://localhost/katalog_aku_hati_dinamis/setup_admin.php` dan buat satu akun admin. Password minimal 10 karakter.
7. **Hapus `setup_admin.php`** setelah akun dibuat.

Alamat penting:

| Halaman | URL |
|---|---|
| Website | `http://localhost/katalog_aku_hati_dinamis/` |
| Dashboard | `http://localhost/katalog_aku_hati_dinamis/admin/login.php` |

## Konfigurasi

Atur lewat variabel lingkungan hosting. Jika panel tidak menyediakannya, ubah nilai fallback di `config/database.php`.

| Variabel | Default | Keterangan |
|---|---|---|
| `APP_ENV` | `local` | Isi `production` di hosting. Pesan error PHP lalu disembunyikan dari pengunjung |
| `DB_HOST` | `localhost` | Host MySQL |
| `DB_NAME` | `katalog_aku_hati` | Nama basis data |
| `DB_USER` | `root` (lokal) | Wajib diisi di production |
| `DB_PASS` | kosong | Wajib diisi di production |

## Memakai dashboard admin

- Pilih **Tanaman Aku Hati** hanya untuk tanaman yang sudah dikonfirmasi pengurus. Selain itu pilih **Referensi relevan**.
- Kolom manfaat, cara menanam, dan perawatan diisi satu poin per baris.
- Foto: JPG, PNG, atau WEBP, maksimal 2 MB. Pakai foto milik sendiri atau yang berizin.
- **Arsipkan** menyembunyikan tanaman dari katalog tanpa menghapus datanya. Tanaman bisa dipulihkan dari halaman **Arsip Tanaman**.
- **Hapus** bersifat permanen dan selalu meminta konfirmasi.
- Di halaman **Akun Admin**, nama admin dan username dapat diubah, sementara password baru bersifat opsional. Password saat ini wajib dikonfirmasi untuk menyimpan perubahan; password baru minimal 10 karakter.
- Kategori yang masih dipakai tanaman, termasuk yang diarsipkan, tidak bisa dihapus. Pindahkan tanamannya ke kategori lain lewat Edit.

## Basis data

Database `katalog_aku_hati` memakai `utf8mb4` dan InnoDB.

| Tabel | Isi |
|---|---|
| `admin` | Akun pengurus. Password disimpan sebagai hash |
| `kategori` | Nama kategori. Awalnya Sayuran, Buah, Tanaman hias, Tanaman obat |
| `tanaman` | Data tanaman, status `aktif` atau `arsip`, dan jenis koleksi `aku-hati` atau `referensi` |
| `admin_login_attempts` | Catatan percobaan login gagal (identitas dan IP disimpan sebagai hash) untuk pembatasan |

Relasi `tanaman.id_kategori` ke `kategori` memakai `ON DELETE RESTRICT`, sehingga kategori yang dipakai tidak bisa terhapus walau lewat jalur lain.

## Keamanan

| Area | Penerapan |
|---|---|
| Password | `password_hash()` dan `password_verify()` |
| Query | PDO prepared statements |
| Output | Teks di-escape sebelum ditampilkan |
| Form | Token CSRF pada semua perubahan data. Hapus, arsip, pulihkan, dan logout hanya menerima POST |
| Login | Maksimal 5 kegagalan per kombinasi IP dan username, dan 20 per IP, dalam 15 menit. Username yang tidak ada diproses selama waktu yang sama |
| Sesi | Cookie HttpOnly, SameSite, dan strict mode. Berakhir setelah 30 menit tanpa aktivitas atau 8 jam sejak login. ID sesi dirotasi |
| Upload | Isi file diperiksa (JPG, PNG, WEBP), maksimal 2 MB dan 25 juta piksel. Nama file diacak. Folder `uploads` tidak mengeksekusi PHP |
| Header | CSP tanpa skrip inline, `X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`, `Permissions-Policy`, dan HSTS saat HTTPS |
| Berkas teknis | `.htaccess` memblokir unduhan `.sql`, `.md`, `.log`, `.bak`, `.ini`, dan `README.txt`. Folder `config` dan `includes` ditutup dari web |
| Halaman setup | `setup_admin.php` otomatis tidak tersedia setelah ada akun admin, tetapi berkasnya tetap harus dihapus |

Aturan `.htaccess` dan header butuh Apache dengan `mod_headers`. Di Nginx atau IIS, pasang aturan setara di konfigurasi server. Semua poin di atas tetap perlu diuji ulang di hosting.

## Animasi

Situs publik memakai animasi tanpa library (`css/motion.css`, `js/motion.js`):

- Elemen muncul saat di-scroll.
- Hero 3D yang miring mengikuti kursor dan saat di-scroll.
- Kartu miring 3D mengikuti kursor (hanya mouse).
- Tombol **Jeda animasi** di hero menghentikan gerak hero.
- Perangkat dengan pengaturan "kurangi gerak" menampilkan halaman statis.

Untuk mematikan semuanya, hapus baris yang memuat `motion.css` dan `motion.js` di `index.php`.

## Deploy ke hosting

1. Buat basis data dan user di panel hosting.
2. Impor `database.sql` (dan seed jika perlu).
3. Atur `APP_ENV=production`, `DB_HOST`, `DB_NAME`, `DB_USER`, dan `DB_PASS`. Jika tidak ada variabel lingkungan, ubah fallback di `config/database.php` dan pastikan folder `config` terblokir dari web.
4. Unggah proyek ke document root.
5. Pastikan `uploads/tanaman/` dapat ditulisi PHP.
6. Aktifkan HTTPS.
7. Buat akun admin lewat `setup_admin.php`, lalu hapus berkasnya.
8. Jangan mengunggah kredensial database ke repositori publik.
9. Buat backup basis data secara berkala.

Uji setelah diunggah:

- [ ] `/database.sql` dan `/README.md` menampilkan 403 atau 404, bukan mengunduh berkas.
- [ ] Header respons memuat `Content-Security-Policy` (DevTools, tab Network). Jika tidak ada, `mod_headers` belum aktif.
- [ ] `/setup_admin.php` menampilkan "Halaman tidak tersedia" atau 404.
- [ ] Unggah foto berhasil dan foto tampil di katalog.

## Batasan

- Satu akun admin untuk pengurus Aku Hati. Tidak ada pendaftaran publik.
- Tidak ada transaksi, pemesanan, atau stok bibit.
- Konten halaman Panduan Menanam dan Tentang masih tetap dan belum bisa diubah dari dashboard.
- Delapan data contoh adalah referensi awal, bukan data nyata kelompok. Konfirmasi data tanaman, foto, manfaat, dan informasi bibit sebelum dipublikasikan.
- Hosting dapat punya pengaturan PHP, batas upload, dan kredensial database yang berbeda. Uji di XAMPP dulu sebelum mengunggah.
