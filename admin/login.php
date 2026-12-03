<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

if (!empty($_SESSION['admin_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error = isset($_GET['expired']) ? 'Sesi telah berakhir. Silakan masuk kembali.' : '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $username = trim((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $pdo = db();

    // Pembatasan percobaan login: maksimal 5 kegagalan per kombinasi IP+username dalam 15 menit.
    $pdo->exec("CREATE TABLE IF NOT EXISTS admin_login_attempts (
        id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        identity_hash CHAR(64) NOT NULL,
        ip_hash CHAR(64) NOT NULL,
        attempted_at DATETIME NOT NULL,
        INDEX idx_login_identity_time (identity_hash, attempted_at),
        INDEX idx_login_ip_time (ip_hash, attempted_at)
    ) ENGINE=InnoDB");
    $pdo->exec('DELETE FROM admin_login_attempts WHERE attempted_at < DATE_SUB(NOW(), INTERVAL 1 DAY)');
    $identityHash = hash('sha256', strtolower($username));
    $ipHash = hash('sha256', (string)($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
    $since = date('Y-m-d H:i:s', time() - 900);
    $attemptStmt = $pdo->prepare('SELECT COUNT(*) FROM admin_login_attempts WHERE identity_hash = ? AND ip_hash = ? AND attempted_at >= ?');
    $attemptStmt->execute([$identityHash, $ipHash, $since]);
    $attempts = (int)$attemptStmt->fetchColumn();
    // Batas per IP (20 kegagalan) agar tebakan tidak bisa lolos dengan mengganti username.
    $ipStmt = $pdo->prepare('SELECT COUNT(*) FROM admin_login_attempts WHERE ip_hash = ? AND attempted_at >= ?');
    $ipStmt->execute([$ipHash, $since]);
    $ipAttempts = (int)$ipStmt->fetchColumn();

    if ($attempts >= 5 || $ipAttempts >= 20) {
        $error = 'Terlalu banyak percobaan login. Silakan tunggu 15 menit sebelum mencoba kembali.';
    } else {
        $stmt = $pdo->prepare('SELECT id_admin, username, password_hash, nama_admin FROM admin WHERE username = ? LIMIT 1');
        $stmt->execute([$username]);
        $admin = $stmt->fetch();
        // Hash palsu: username yang tidak ada tetap memakan waktu verifikasi yang sama.
        $hash = $admin['password_hash'] ?? '$2y$10$eMYDKsqK.X2aE59KYkieu.pP1fS8EqwS.1WOkW6NyO.mdfNdn62Ri';
        if (password_verify($password, $hash) && $admin) {
            $pdo->prepare('DELETE FROM admin_login_attempts WHERE identity_hash = ? AND ip_hash = ?')->execute([$identityHash, $ipHash]);
            session_regenerate_id(true);
            $_SESSION = [];
            $_SESSION['admin_id'] = (int)$admin['id_admin'];
            $_SESSION['admin_name'] = $admin['nama_admin'];
            $_SESSION['last_activity'] = time();
            $_SESSION['login_at'] = time();
            $_SESSION['rotated_at'] = time();
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            header('Location: dashboard.php');
            exit;
        }
        $insertAttempt = $pdo->prepare('INSERT INTO admin_login_attempts (identity_hash, ip_hash, attempted_at) VALUES (?, ?, NOW())');
        $insertAttempt->execute([$identityHash, $ipHash]);
        $error = 'Username atau password tidak sesuai.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login Admin | Aku Hati</title>
  <link rel="stylesheet" href="../css/style.css?v=2">
  <link rel="stylesheet" href="../css/admin.css?v=3">
  <link rel="stylesheet" href="../css/admin/login.css?v=1">
</head>
<body class="admin-login-page">
  <main class="login-wrap">
    <a class="brand" href="../index.php">
      <span class="brand-mark">🌱</span>
      <span><strong>AKU HATI</strong><small>Katalog Tanaman & Bibit</small></span>
    </a>
    <section class="login-card" aria-labelledby="loginTitle">
      <span class="eyebrow">AREA PENGELOLA</span>
      <h1 id="loginTitle">Login Admin</h1>
      <p>Masuk untuk mengelola informasi katalog tanaman.</p>
      <?php if ($error): ?><p class="login-error" role="alert"><?= e($error) ?></p><?php endif; ?>
      <form method="post">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <label>Username<input name="username" required maxlength="80" autocomplete="username"></label>
        <label>Password<input type="password" name="password" required autocomplete="current-password"></label>
        <button class="btn btn-primary" type="submit">Masuk Dashboard</button>
      </form>
    </section>
    <a class="login-back" href="../index.php">← Kembali ke katalog</a>
  </main>
</body>
</html>
