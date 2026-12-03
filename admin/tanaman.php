<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$sql = "SELECT t.id_tanaman, t.nama_tanaman, t.jenis_koleksi, k.nama_kategori
        FROM tanaman t
        JOIN kategori k ON k.id_kategori = t.id_kategori
        WHERE t.status = 'aktif'
        ORDER BY t.nama_tanaman";
$plants = db()->query($sql)->fetchAll();

$pageTitle = 'Kelola Tanaman';
require __DIR__ . '/../includes/admin_header.php';
?>
<section class="admin-card">
  <div class="admin-top">
    <p>Tanaman yang tampil di katalog publik.</p>
    <a class="admin-btn" href="tambah_tanaman.php">+ Tambah Tanaman</a>
  </div>

  <?php if (isset($_GET['saved'])): ?>
    <p class="admin-alert admin-success" role="status">Data berhasil disimpan.</p>
  <?php endif; ?>
  <?php if (isset($_GET['deleted'])): ?>
    <p class="admin-alert admin-success" role="status">Tanaman dihapus permanen.</p>
  <?php endif; ?>
  <?php if (isset($_GET['diarsipkan'])): ?>
    <p class="admin-alert admin-success" role="status">
      Tanaman dipindahkan ke arsip dan tidak tampil lagi di katalog.
      <a href="arsip.php"><u>Buka arsip</u></a> untuk memulihkannya.
    </p>
  <?php endif; ?>

  <div class="admin-scroll">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Nama tanaman</th>
          <th>Kategori</th>
          <th>Keterkaitan</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($plants as $plant): ?>
          <?php $id = (int)$plant['id_tanaman']; ?>
          <tr>
            <td data-label="Nama tanaman"><?= e($plant['nama_tanaman']) ?></td>
            <td data-label="Kategori"><?= e($plant['nama_kategori']) ?></td>
            <td data-label="Keterkaitan">
              <?= $plant['jenis_koleksi'] === 'aku-hati' ? 'Tanaman Aku Hati' : 'Referensi relevan' ?>
            </td>
            <td data-label="Aksi">
              <div class="admin-actions">
                <a class="admin-btn secondary" href="edit_tanaman.php?id=<?= $id ?>">Edit</a>
                <form method="post" action="arsip.php">
                  <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                  <input type="hidden" name="id" value="<?= $id ?>">
                  <input type="hidden" name="aksi" value="arsipkan">
                  <button class="admin-btn secondary" type="submit">Arsipkan</button>
                </form>
                <form
                  method="post"
                  action="hapus_tanaman.php"
                  data-confirm-title="Hapus “<?= e($plant['nama_tanaman']) ?>”?"
                  data-confirm-body="Data dan foto tanaman ini hilang dan tidak bisa dikembalikan. Untuk menyembunyikannya dari katalog saja, pilih Arsipkan."
                  data-confirm-verb="Hapus tanaman"
                >
                  <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                  <input type="hidden" name="id" value="<?= $id ?>">
                  <button class="admin-btn admin-danger" type="submit">Hapus</button>
                </form>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>

        <?php if (!$plants): ?>
          <tr>
            <td colspan="4">
              <strong>Belum ada tanaman di katalog.</strong>
              Tambahkan tanaman pertama dengan tombol “Tambah Tanaman”.
            </td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</section>
<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
