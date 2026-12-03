<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$pdo = db();
$totalPlants = (int)$pdo->query("SELECT COUNT(*) FROM tanaman")->fetchColumn();
$totalCategories = (int)$pdo->query("SELECT COUNT(*) FROM kategori")->fetchColumn();
$totalAkuHati = (int)$pdo->query("SELECT COUNT(*) FROM tanaman WHERE jenis_koleksi='aku-hati'")->fetchColumn();
$pageTitle = 'Dashboard';
require __DIR__ . '/../includes/admin_header.php';
?>
<section class="admin-card admin-welcome">
  <div><h2>Selamat datang, <?= e($_SESSION['admin_name'] ?? 'Admin') ?>!</h2><p>Kelola informasi tanaman dan bibit yang ditampilkan pada katalog publik.</p></div>
  <a class="admin-btn" href="tambah_tanaman.php">+ Tambah tanaman</a>
</section>
<section class="admin-stats" aria-label="Ringkasan katalog">
  <article class="admin-card">
    <span class="admin-stat-icon" aria-hidden="true">🌿</span>
    <div><span>Total tanaman</span><strong><?= $totalPlants ?></strong></div>
  </article>
  <article class="admin-card">
    <span class="admin-stat-icon" aria-hidden="true">▦</span>
    <div><span>Kategori</span><strong><?= $totalCategories ?></strong></div>
  </article>
  <article class="admin-card">
    <span class="admin-stat-icon" aria-hidden="true">🏡</span>
    <div><span>Koleksi Aku Hati</span><strong><?= $totalAkuHati ?></strong></div>
  </article>
</section>
<section class="admin-card">
  <h2>Akses cepat</h2>
  <div class="admin-shortcuts">
    <a class="admin-shortcut" href="tambah_tanaman.php"><span class="admin-shortcut-icon" aria-hidden="true">＋</span><span>Tambah tanaman</span></a>
    <a class="admin-shortcut" href="kategori.php"><span class="admin-shortcut-icon" aria-hidden="true">▦</span><span>Kelola kategori</span></a>
    <a class="admin-shortcut" href="arsip.php"><span class="admin-shortcut-icon" aria-hidden="true">↗</span><span>Lihat arsip tanaman</span></a>
  </div>
</section>
<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
