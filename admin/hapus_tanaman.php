<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: tanaman.php');
    exit;
}
verify_csrf();
$id = (int)($_POST['id'] ?? 0);
$stmt = db()->prepare('SELECT gambar FROM tanaman WHERE id_tanaman = ?');
$stmt->execute([$id]);
$row = $stmt->fetch();
if ($row) {
    db()->prepare('DELETE FROM tanaman WHERE id_tanaman = ?')->execute([$id]);
    delete_plant_image($row['gambar'] ?? null);
}
header('Location: ' . (($_POST['dari'] ?? '') === 'arsip' ? 'arsip.php' : 'tanaman.php') . '?deleted=1');
exit;
