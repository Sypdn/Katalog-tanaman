<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$pdo = db();
$message = '';
$error = '';

if (isset($_GET['deleted'])) {
    $message = 'Kategori dihapus.';
}
if (isset($_GET['dipakai'])) {
    $error = 'Kategori masih dipakai tanaman, jadi belum bisa dihapus. Pindahkan tanamannya ke kategori lain lewat Edit, lalu hapus lagi.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim($_POST['nama_kategori'] ?? '');

    if ($name === '') {
        $error = 'Nama kategori wajib diisi.';
    } elseif (mb_strlen($name) > 80) {
        $error = 'Nama kategori maksimal 80 karakter. Persingkat namanya.';
    } else {
        try {
            $stmt = $pdo->prepare('INSERT INTO kategori (nama_kategori) VALUES (?)');
            $stmt->execute([$name]);
            $message = 'Kategori berhasil ditambahkan.';
        } catch (PDOException $exception) {
            $error = 'Kategori sudah ada atau tidak dapat ditambahkan.';
        }
    }
}

$categories = $pdo->query(
    'SELECT k.id_kategori, k.nama_kategori, COUNT(t.id_tanaman) jumlah
     FROM kategori k
     LEFT JOIN tanaman t ON t.id_kategori = k.id_kategori
     GROUP BY k.id_kategori
     ORDER BY k.nama_kategori'
)->fetchAll();

$pageTitle = 'Kelola Kategori';
require __DIR__ . '/../includes/admin_header.php';
?>
<section class="admin-card">
  <h2>Tambah kategori</h2>
  <?php if ($message): ?>
    <p class="admin-alert admin-success" role="status"><?= e($message) ?></p>
  <?php endif; ?>
  <?php if ($error): ?>
    <p class="admin-alert" role="alert"><?= e($error) ?></p>
  <?php endif; ?>

  <form method="post" class="admin-form">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <label>
      Nama kategori
      <input name="nama_kategori" required maxlength="80" placeholder="Contoh: Tanaman hias">
    </label>
    <button class="admin-btn" type="submit">Tambah Kategori</button>
  </form>
</section>

<section class="admin-card">
  <h2>Daftar kategori</h2>
  <div class="admin-scroll">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Nama kategori</th>
          <th>Jumlah tanaman</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($categories as $category): ?>
          <tr>
            <td data-label="Nama kategori"><?= e($category['nama_kategori']) ?></td>
            <td data-label="Jumlah tanaman"><?= (int)$category['jumlah'] ?></td>
            <td data-label="Aksi">
              <?php if ((int)$category['jumlah'] === 0): ?>
                <form
                  method="post"
                  action="hapus_kategori.php"
                  data-confirm-title="Hapus kategori “<?= e($category['nama_kategori']) ?>”?"
                  data-confirm-body="Kategori ini belum dipakai tanaman mana pun, jadi tidak ada tanaman yang terpengaruh."
                  data-confirm-verb="Hapus kategori"
                >
                  <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                  <input type="hidden" name="id" value="<?= (int)$category['id_kategori'] ?>">
                  <button class="admin-btn admin-danger" type="submit">Hapus</button>
                </form>
              <?php else: ?>
                <span class="admin-help">Masih dipakai, belum bisa dihapus</span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>

        <?php if (!$categories): ?>
          <tr>
            <td colspan="3"><strong>Belum ada kategori.</strong> Tambahkan kategori pertama lewat formulir di atas.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</section>
<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
