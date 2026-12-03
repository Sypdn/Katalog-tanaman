<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: kategori.php');
    exit;
}
verify_csrf();
$id = (int)($_POST['id'] ?? 0);
$pdo = db();

// Kategori yang masih dipakai tanaman (termasuk yang diarsipkan) tidak boleh dihapus.
$stmt = $pdo->prepare('SELECT COUNT(*) FROM tanaman WHERE id_kategori = ?');
$stmt->execute([$id]);
if ((int)$stmt->fetchColumn() > 0) {
    header('Location: kategori.php?dipakai=1');
    exit;
}
try {
    $pdo->prepare('DELETE FROM kategori WHERE id_kategori = ?')->execute([$id]);
} catch (PDOException $e) {
    // Foreign key menolak jika tanaman baru terlanjur memakai kategori ini.
    header('Location: kategori.php?dipakai=1');
    exit;
}
header('Location: kategori.php?deleted=1');
exit;
