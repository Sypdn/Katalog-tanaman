<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$pdo = db();
$categories = $pdo->query('SELECT * FROM kategori ORDER BY nama_kategori')->fetchAll();
$plant = null;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim((string)($_POST['nama_tanaman'] ?? ''));
    $image = null;
    if ($name === '') {
        $error = 'Nama tanaman wajib diisi.';
    }

    if (!$error && !empty($_FILES['gambar']['name'])) {
        try {
            $image = upload_plant_image($_FILES['gambar']);
        } catch (RuntimeException $exception) {
            $error = $exception->getMessage();
        }
    }

    if (!$error) {
        $arr = static fn(string $key): string => json_encode(
            array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string)($_POST[$key] ?? ''))))),
            JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
        );
        try {
            $stmt = $pdo->prepare("INSERT INTO tanaman
                (id_kategori,nama_tanaman,icon,jenis_koleksi,catatan_keterkaitan,deskripsi,manfaat,cara_menanam,perawatan,informasi_bibit,catatan_dokumentasi,gambar,status)
                VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)");
            $stmt->execute([
                (int)($_POST['id_kategori'] ?? 0), $name,
                trim((string)($_POST['icon'] ?? '🌱')),
                ($_POST['jenis_koleksi'] ?? '') === 'aku-hati' ? 'aku-hati' : 'referensi',
                trim((string)($_POST['catatan_keterkaitan'] ?? '')),
                trim((string)($_POST['deskripsi'] ?? '')),
                $arr('manfaat'), $arr('cara_menanam'), $arr('perawatan'),
                trim((string)($_POST['informasi_bibit'] ?? '')),
                trim((string)($_POST['catatan_dokumentasi'] ?? '')),
                $image,
                ($_POST['status'] ?? '') === 'arsip' ? 'arsip' : 'aktif',
            ]);
            header('Location: tanaman.php?saved=1');
            exit;
        } catch (Throwable $exception) {
            delete_plant_image($image);
            $error = 'Data belum dapat disimpan. Periksa kategori dan isian, lalu coba kembali.';
        }
    }
}
require __DIR__ . '/form_tanaman.php';
