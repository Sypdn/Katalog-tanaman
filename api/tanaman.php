<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/database.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');

try {
    $sql = "SELECT t.id_tanaman AS id, t.nama_tanaman AS name,
                   k.nama_kategori AS category, t.icon, t.jenis_koleksi AS relation,
                   t.catatan_keterkaitan AS relationNote, t.deskripsi AS short,
                   t.deskripsi AS description, t.manfaat AS benefits_json,
                   t.cara_menanam AS planting_json, t.perawatan AS care_json,
                   t.informasi_bibit AS seedInfo, t.catatan_dokumentasi AS documentation,
                   t.gambar AS image
            FROM tanaman t
            INNER JOIN kategori k ON k.id_kategori = t.id_kategori
            WHERE t.status = 'aktif'
            ORDER BY t.nama_tanaman ASC";
    $rows = db()->query($sql)->fetchAll();
    $plants = [];
    foreach ($rows as $row) {
        $row['benefits'] = json_decode($row['benefits_json'] ?: '[]', true) ?: [];
        $row['planting'] = json_decode($row['planting_json'] ?: '[]', true) ?: [];
        $row['care'] = json_decode($row['care_json'] ?: '[]', true) ?: [];
        unset($row['benefits_json'], $row['planting_json'], $row['care_json']);
        $plants[] = $row;
    }
    $categories = db()->query('SELECT nama_kategori AS name FROM kategori ORDER BY nama_kategori')->fetchAll();
    echo json_encode(['success' => true, 'plants' => $plants, 'categories' => $categories], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Data katalog belum dapat dimuat. Periksa koneksi database.']);
}
