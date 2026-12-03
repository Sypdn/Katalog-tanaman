<?php
/*
 * JALANKAN SEKALI untuk membuat akun admin pertama.
 * Setelah akun berhasil dibuat, HAPUS file setup_admin.php dari hosting.
 */
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$count = (int)db()->query('SELECT COUNT(*) FROM admin')->fetchColumn();
if ($count > 0) {
    http_response_code(404);
    exit('Halaman tidak tersedia.');
}

$message = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $username = trim($_POST['username'] ?? '');
    $name = trim($_POST['nama_admin'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $name === '' || strlen($password) < 10) {
        $error = 'Lengkapi nama dan username. Password minimal 10 karakter.';
    } else {
        $stmt = db()->prepare('INSERT INTO admin (username, password_hash, nama_admin) VALUES (?, ?, ?)');
        $stmt->execute([$username, password_hash($password, PASSWORD_DEFAULT), $name]);
        $message = 'Akun admin berhasil dibuat. HAPUS file setup_admin.php sebelum website dipublikasikan.';
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Setup Admin Aku Hati</title>
  <link rel="stylesheet" href="css/style.css?v=2">
  <link rel="stylesheet" href="css/admin.css?v=3">
  <link rel="stylesheet" href="css/admin/setup.css?v=1">
</head>
<body class="admin-setup-page">
  <main class="setup">
    <span class="eyebrow">AREA PENGELOLA</span>
    <h1>Buat Admin Pertama</h1>
    <p>Halaman setup hanya untuk membuat satu akun pengurus Aku Hati.</p>
    <?php if ($message): ?>
      <p class="admin-alert admin-success" role="status"><?= e($message) ?></p>
    <?php endif; ?>
    <?php if ($error): ?>
      <p class="admin-alert" role="alert"><?= e($error) ?></p>
    <?php endif; ?>
    <?php if ($count === 0 && !$message): ?>
      <form method="post">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <label>
          Nama admin
          <input name="nama_admin" maxlength="120" required>
        </label>
        <label>
          Username
          <input name="username" maxlength="80" required>
        </label>
        <label>
          Password (minimal 10 karakter)
          <input type="password" name="password" minlength="10" required>
        </label>
        <button class="btn btn-primary" type="submit">Buat Akun Admin</button>
      </form>
    <?php endif; ?>
  </main>
</body>
</html>
