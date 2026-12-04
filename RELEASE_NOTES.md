# Catatan Rilis

## Deskripsi

Pembaruan ini menyegarkan tampilan katalog publik dan area admin Aku Hati dengan tema gelap, animasi yang lebih halus, penanda navigasi aktif di desktop, serta tata letak yang lebih responsif. CSS admin kini dipisahkan per halaman dan template PHP dirapikan tanpa mengubah skema database.

## Topik

`katalog-tanaman` · `aku-hati` · `responsive-ui` · `dark-theme` · `admin-dashboard` · `php` · `mysql`

## Pembaruan antarmuka — 3 Desember 2026

### Website publik

- Memperbarui tampilan ke tema gelap dengan aksen biru dan cyan.
- Menambahkan animasi masuk bertahap pada header dan konten beranda, serta transisi antarhalaman.
- Menampilkan garis penanda halaman aktif di menu desktop/laptop. Pada ponsel, halaman aktif dibedakan melalui warna latar tanpa garis.
- Tetap menghormati preferensi perangkat untuk mengurangi gerakan.

### Area admin

- Menyamakan tampilan login, dashboard, pengelolaan tanaman, kategori, arsip, dan formulir dengan tema gelap.
- Menata dashboard dengan ringkasan jumlah data dan akses cepat.
- Membuat tabel menjadi kartu pada layar kecil agar lebih mudah dibaca tanpa menggulir tabel secara horizontal.
- Menjaga footer berada di bagian bawah viewport saat konten pendek dan tetap mengikuti konten saat halaman memanjang.
- Memisahkan CSS khusus halaman ke `css/admin/`, dengan `css/admin.css` sebagai gaya dasar bersama.
- Merapikan markup dan format beberapa template PHP tanpa mengubah alur pengelolaan data.

### Kompatibilitas dan verifikasi

- Tidak ada perubahan skema atau data database yang diperlukan.
- Pemeriksaan sintaks PHP pada halaman admin yang diperbarui berhasil.
- Halaman login diperiksa pada ukuran ponsel tanpa overflow horizontal; posisi footer admin diperiksa pada desktop dan ponsel.
