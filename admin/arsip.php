<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$pdo = db();

// Arsipkan / pulihkan: hanya mengubah status, data dan foto tidak dihapus.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $aksi = (string)($_POST['aksi'] ?? '');
    if (!in_array($aksi, ['arsipkan', 'pulihkan'], true)) {
        http_response_code(400);
        exit('Aksi tidak dikenal.');
    }
    $pdo->prepare('UPDATE tanaman SET status = ? WHERE id_tanaman = ?')
        ->execute([$aksi === 'arsipkan' ? 'arsip' : 'aktif', (int)($_POST['id'] ?? 0)]);
    header('Location: ' . ($aksi === 'arsipkan' ? 'tanaman.php?diarsipkan=1' : 'arsip.php?dipulihkan=1'));
    exit;
}

$plants = $pdo->query(
    "SELECT t.id_tanaman, t.nama_tanaman, t.jenis_koleksi, t.diperbarui_pada, k.nama_kategori
     FROM tanaman t
     JOIN kategori k ON k.id_kategori = t.id_kategori
     WHERE t.status = 'arsip'
     ORDER BY t.diperbarui_pada DESC"
)->fetchAll();
$pageTitle = 'Arsip Tanaman';
require __DIR__ . '/../includes/admin_header.php';
?>
<section class="admin-card">
  <p class="archive-intro">Tanaman di arsip tidak tampil di katalog publik. Pulihkan untuk menampilkannya lagi.</p>

  <?php if (isset($_GET['dipulihkan'])): ?>
    <p class="admin-alert admin-success" role="status">Tanaman dipulihkan dan tampil lagi di katalog.</p>
  <?php endif; ?>
  <?php if (isset($_GET['deleted'])): ?>
    <p class="admin-alert admin-success" role="status">Tanaman dihapus permanen.</p>
  <?php endif; ?>

  <?php if (!$plants): ?>
    <div class="archive-empty">
      <p><strong>Arsip masih kosong.</strong> Arsipkan tanaman dari Kelola Tanaman untuk menyembunyikannya dari katalog tanpa menghapus datanya.</p>
      <a class="admin-btn" href="tanaman.php">Buka Kelola Tanaman</a>
    </div>
  <?php else: ?>
    <div class="admin-scroll">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Nama tanaman</th>
            <th>Kategori</th>
            <th>Keterkaitan</th>
            <th>Terakhir diubah</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($plants as $p): ?>
            <?php $id = (int)$p['id_tanaman']; ?>
            <tr>
              <td data-label="Nama tanaman"><?= e($p['nama_tanaman']) ?></td>
              <td data-label="Kategori"><?= e($p['nama_kategori']) ?></td>
              <td data-label="Keterkaitan">
                <?= $p['jenis_koleksi'] === 'aku-hati' ? 'Tanaman Aku Hati' : 'Referensi relevan' ?>
              </td>
              <td data-label="Terakhir diubah">
                <?= e(date('d/m/Y', strtotime((string)$p['diperbarui_pada']))) ?>
              </td>
              <td data-label="Aksi">
                <div class="admin-actions">
                  <form method="post">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="id" value="<?= $id ?>">
                    <input type="hidden" name="aksi" value="pulihkan">
                    <button class="admin-btn" type="submit">Pulihkan</button>
                  </form>
                  <form
                    method="post"
                    action="hapus_tanaman.php"
                    data-confirm-title="Hapus permanen “<?= e($p['nama_tanaman']) ?>”?"
                    data-confirm-body="Data dan foto tanaman ini hilang dan tidak bisa dikembalikan."
                    data-confirm-verb="Hapus tanaman"
                  >
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="id" value="<?= $id ?>">
                    <input type="hidden" name="dari" value="arsip">
                    <button class="admin-btn admin-danger" type="submit">Hapus</button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</section>
<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
