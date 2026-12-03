<?php
// This form is included only after its parent page has checked the admin session.
if (!isset($categories)) {
    http_response_code(404);
    exit;
}

$pageTitle = $plant ? 'Edit Tanaman' : 'Tambah Tanaman';
require __DIR__ . '/../includes/admin_header.php';
$toLines = static fn($json) => implode("\n", json_decode($json ?: '[]', true) ?: []);
?>
<section class="admin-card">
  <?php if ($error): ?>
    <p class="admin-alert" role="alert"><?= e($error) ?></p>
  <?php endif; ?>

  <form class="admin-form" method="post" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <?php if ($plant): ?>
      <input type="hidden" name="id" value="<?= (int)$plant['id_tanaman'] ?>">
    <?php endif; ?>

    <label>
      Nama tanaman *
      <input name="nama_tanaman" required maxlength="120" value="<?= e($plant['nama_tanaman'] ?? '') ?>">
    </label>

    <label>
      Kategori *
      <select name="id_kategori" required>
        <option value="">Pilih kategori</option>
        <?php foreach ($categories as $category): ?>
          <option
            value="<?= (int)$category['id_kategori'] ?>"
            <?= (int)($plant['id_kategori'] ?? 0) === (int)$category['id_kategori'] ? 'selected' : '' ?>
          ><?= e($category['nama_kategori']) ?></option>
        <?php endforeach; ?>
      </select>
    </label>

    <label>
      Keterkaitan koleksi *
      <select name="jenis_koleksi">
        <option value="referensi" <?= ($plant['jenis_koleksi'] ?? 'referensi') === 'referensi' ? 'selected' : '' ?>>Referensi relevan</option>
        <option value="aku-hati" <?= ($plant['jenis_koleksi'] ?? '') === 'aku-hati' ? 'selected' : '' ?>>Tanaman Aku Hati (sudah dikonfirmasi)</option>
      </select>
      <span class="admin-help">Pilih Tanaman Aku Hati hanya jika sudah dikonfirmasi bersama pengurus.</span>
    </label>

    <label>
      Deskripsi
      <textarea name="deskripsi"><?= e($plant['deskripsi'] ?? '') ?></textarea>
    </label>

    <label>
      Manfaat <span class="admin-help">Satu poin per baris.</span>
      <textarea name="manfaat"><?= e($plant ? $toLines($plant['manfaat']) : '') ?></textarea>
    </label>

    <label>
      Cara menanam <span class="admin-help">Satu langkah per baris.</span>
      <textarea name="cara_menanam"><?= e($plant ? $toLines($plant['cara_menanam']) : '') ?></textarea>
    </label>

    <label>
      Perawatan <span class="admin-help">Satu poin per baris.</span>
      <textarea name="perawatan"><?= e($plant ? $toLines($plant['perawatan']) : '') ?></textarea>
    </label>

    <label>
      Informasi bibit (opsional)
      <textarea name="informasi_bibit" placeholder="Contoh: Bibit diperoleh dari biji dan disemai terlebih dahulu."><?= e($plant['informasi_bibit'] ?? '') ?></textarea>
      <span class="admin-help">Isi jika informasi bibit diketahui, misalnya asal bibit atau cara memperoleh bibit. Boleh dikosongkan jika belum ada informasi.</span>
    </label>

    <label>
      Catatan koleksi Aku Hati (opsional)
      <textarea name="catatan_keterkaitan" placeholder="Contoh: Tanaman ini merupakan salah satu koleksi yang dirawat oleh anggota Aku Hati."><?= e($plant['catatan_keterkaitan'] ?? '') ?></textarea>
      <span class="admin-help">Isi hanya jika ada informasi khusus yang sudah diketahui atau dikonfirmasi, misalnya tanaman koleksi kelompok atau pernah ditampilkan dalam kegiatan. Boleh dikosongkan.</span>
    </label>

    <label>
      Catatan dokumentasi
      <textarea name="catatan_dokumentasi"><?= e($plant['catatan_dokumentasi'] ?? '') ?></textarea>
    </label>

    <label>
      Emoji ilustrasi
      <input name="icon" maxlength="20" value="<?= e($plant['icon'] ?? '🌱') ?>">
    </label>

    <label>
      Foto tanaman
      <input type="file" name="gambar" accept="image/jpeg,image/png,image/webp">
      <span class="admin-help">Format JPG, PNG, atau WEBP. Maksimal 2 MB. Foto opsional.</span>
    </label>

    <?php if (!empty($plant['gambar'])): ?>
      <p>Foto saat ini: <?= e($plant['gambar']) ?></p>
      <label>
        <input type="checkbox" name="hapus_gambar" value="1">
        Hapus foto saat ini
      </label>
    <?php endif; ?>

    <label>
      Status tampilan
      <select name="status">
        <option value="aktif" <?= ($plant['status'] ?? 'aktif') === 'aktif' ? 'selected' : '' ?>>Aktif (tampil di katalog)</option>
        <option value="arsip" <?= ($plant['status'] ?? '') === 'arsip' ? 'selected' : '' ?>>Arsip (tidak tampil)</option>
      </select>
    </label>

    <div class="admin-actions">
      <button class="admin-btn" type="submit">Simpan Data</button>
      <a class="admin-btn secondary" href="tanaman.php">Batal</a>
    </div>
  </form>
</section>
<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
