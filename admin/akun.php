<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$pdo = db();
$adminId = (int)$_SESSION['admin_id'];
$adminStmt = $pdo->prepare('SELECT nama_admin, username, password_hash FROM admin WHERE id_admin = ? LIMIT 1');
$adminStmt->execute([$adminId]);
$admin = $adminStmt->fetch();
if (!$admin) {
    http_response_code(403);
    exit('Akun admin tidak ditemukan. Silakan masuk kembali.');
}

$message = '';
$error = '';
$name = (string)$admin['nama_admin'];
$username = (string)$admin['username'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim((string)($_POST['nama_admin'] ?? ''));
    $username = trim((string)($_POST['username'] ?? ''));
    $currentPassword = (string)($_POST['current_password'] ?? '');
    $newPassword = (string)($_POST['new_password'] ?? '');
    $confirmPassword = (string)($_POST['confirm_password'] ?? '');

    if (!password_verify($currentPassword, (string)$admin['password_hash'])) {
        $error = 'Password saat ini tidak sesuai.';
    } elseif ($name === '' || mb_strlen($name) > 120) {
        $error = 'Nama admin wajib diisi dan maksimal 120 karakter.';
    } elseif ($username === '' || mb_strlen($username) > 80) {
        $error = 'Username wajib diisi dan maksimal 80 karakter.';
    } elseif ($newPassword !== '' && strlen($newPassword) < 10) {
        $error = 'Password baru minimal 10 karakter.';
    } elseif ($newPassword !== '' && $newPassword !== $confirmPassword) {
        $error = 'Konfirmasi password baru tidak cocok.';
    } else {
        $duplicateStmt = $pdo->prepare('SELECT COUNT(*) FROM admin WHERE username = ? AND id_admin <> ?');
        $duplicateStmt->execute([$username, $adminId]);

        if ((int)$duplicateStmt->fetchColumn() > 0) {
            $error = 'Username tersebut sudah digunakan.';
        } else {
            try {
                if ($newPassword === '') {
                    $updateStmt = $pdo->prepare('UPDATE admin SET nama_admin = ?, username = ? WHERE id_admin = ?');
                    $updateStmt->execute([$name, $username, $adminId]);
                } else {
                    $updateStmt = $pdo->prepare('UPDATE admin SET nama_admin = ?, username = ?, password_hash = ? WHERE id_admin = ?');
                    $updateStmt->execute([$name, $username, password_hash($newPassword, PASSWORD_DEFAULT), $adminId]);
                }

                session_regenerate_id(true);
                $_SESSION['admin_name'] = $name;
                $_SESSION['rotated_at'] = time();
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                $message = 'Kredensial admin berhasil diperbarui.';
            } catch (PDOException $exception) {
                if (($exception->errorInfo[1] ?? null) === 1062) {
                    $error = 'Username tersebut sudah digunakan.';
                } else {
                    throw $exception;
                }
            }
        }
    }
}

$pageTitle = 'Akun Admin';
require __DIR__ . '/../includes/admin_header.php';
?>
<section class="admin-card">
  <h2>Ubah nama admin dan kredensial</h2>
  <p>Masukkan password saat ini untuk mengonfirmasi perubahan. Password baru boleh dikosongkan jika tidak ingin menggantinya.</p>
  <?php if ($message): ?>
    <p class="admin-alert admin-success" role="status"><?= e($message) ?></p>
  <?php endif; ?>
  <?php if ($error): ?>
    <p class="admin-alert" role="alert"><?= e($error) ?></p>
  <?php endif; ?>

  <form method="post" class="admin-form">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <label>
      Nama admin
      <input name="nama_admin" required maxlength="120" autocomplete="name" value="<?= e($name) ?>">
    </label>
    <label>
      Username
      <input name="username" required maxlength="80" autocomplete="username" value="<?= e($username) ?>">
    </label>
    <label>
      Password saat ini
      <input type="password" name="current_password" required autocomplete="current-password">
    </label>
    <label>
      Password baru <span class="admin-help">Minimal 10 karakter. Kosongkan jika tidak ingin mengganti password.</span>
      <input type="password" name="new_password" minlength="10" autocomplete="new-password">
    </label>
    <label>
      Konfirmasi password baru
      <input type="password" name="confirm_password" minlength="10" autocomplete="new-password">
    </label>
    <button class="admin-btn" type="submit">Simpan Perubahan</button>
  </form>
</section>
<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
