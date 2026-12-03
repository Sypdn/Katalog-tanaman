<?php
declare(strict_types=1);

$isHttps = (!empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS']) !== 'off')
    || (($_SERVER['SERVER_PORT'] ?? null) == 443);

// Header keamanan dasar untuk halaman PHP. CSP harus sama dengan yang ada di .htaccess.
if (!headers_sent()) {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
    header("Content-Security-Policy: default-src 'self'; img-src 'self' data:; style-src 'self' 'unsafe-inline'; script-src 'self'; object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'");
    if ($isHttps) {
        header('Strict-Transport-Security: max-age=15552000');
    }
}

// Cookie session aman; Secure otomatis aktif ketika situs memakai HTTPS.
if (session_status() !== PHP_SESSION_ACTIVE) {
    ini_set('session.use_only_cookies', '1');
    ini_set('session.use_strict_mode', '1');
    ini_set('session.cookie_httponly', '1');
    ini_set('session.cookie_samesite', 'Lax');
    session_name('AKUHATI_SESSION');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function e(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(): void
{
    $token = $_POST['csrf_token'] ?? '';
    $known = $_SESSION['csrf_token'] ?? '';
    if (!is_string($token) || !is_string($known) || $known === '' || !hash_equals($known, $token)) {
        http_response_code(419);
        exit('Permintaan tidak valid atau sesi telah berakhir. Muat ulang halaman lalu coba kembali.');
    }
}

function require_admin(): void
{
    if (empty($_SESSION['admin_id'])) {
        header('Location: login.php');
        exit;
    }

    // Sesi admin berakhir setelah 30 menit tidak aktif, atau 8 jam sejak login.
    $now = time();
    $lastActivity = (int)($_SESSION['last_activity'] ?? $now);
    if ($now - $lastActivity > 1800 || $now - (int)($_SESSION['login_at'] ?? 0) > 28800) {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires' => $now - 42000,
                'path' => $params['path'],
                'domain' => $params['domain'],
                'secure' => $params['secure'],
                'httponly' => $params['httponly'],
                'samesite' => $params['samesite'] ?? 'Lax',
            ]);
        }
        session_destroy();
        header('Location: login.php?expired=1');
        exit;
    }
    $_SESSION['last_activity'] = $now;

    // Rotasi ID sesi berkala untuk mengurangi risiko session fixation.
    if (empty($_SESSION['rotated_at']) || $now - (int)$_SESSION['rotated_at'] > 900) {
        session_regenerate_id(true);
        $_SESSION['rotated_at'] = $now;
    }

    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
}

/** Simpan gambar tanaman setelah validasi isi file, MIME, ukuran, dan dimensi. */
function upload_plant_image(array $file): string
{
    if (!isset($file['error'], $file['tmp_name'], $file['size']) || !is_uploaded_file((string)$file['tmp_name'])) {
        throw new RuntimeException('File foto tidak valid. Silakan pilih ulang.');
    }
    if ((int)$file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Upload foto gagal. Periksa ukuran file dan coba kembali.');
    }
    if ((int)$file['size'] <= 0 || (int)$file['size'] > 2 * 1024 * 1024) {
        throw new RuntimeException('Ukuran foto maksimal 2 MB.');
    }

    $imageInfo = @getimagesize((string)$file['tmp_name']);
    if ($imageInfo === false || empty($imageInfo['mime'])) {
        throw new RuntimeException('File yang dipilih bukan gambar yang valid.');
    }
    $mimeToExtension = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];
    $mime = (string)$imageInfo['mime'];
    if (!isset($mimeToExtension[$mime])) {
        throw new RuntimeException('Format foto harus JPG, PNG, atau WEBP.');
    }
    if (((int)$imageInfo[0] * (int)$imageInfo[1]) > 25000000) {
        throw new RuntimeException('Dimensi foto terlalu besar. Gunakan foto dengan dimensi lebih kecil.');
    }

    if (class_exists('finfo')) {
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        if ($finfo->file((string)$file['tmp_name']) !== $mime) {
            throw new RuntimeException('Isi file foto tidak sesuai dengan format gambar.');
        }
    }

    $directory = __DIR__ . '/../uploads/tanaman';
    if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
        throw new RuntimeException('Folder penyimpanan foto belum tersedia.');
    }
    $filename = bin2hex(random_bytes(16)) . '.' . $mimeToExtension[$mime];
    if (!move_uploaded_file((string)$file['tmp_name'], $directory . '/' . $filename)) {
        throw new RuntimeException('Foto gagal disimpan. Periksa izin folder uploads/tanaman.');
    }
    return $filename;
}

/** Hanya menghapus nama file buatan sistem, bukan path dari input pengguna. */
function delete_plant_image(?string $filename): void
{
    if (!$filename || !preg_match('/^[a-f0-9]{24,32}\.(jpg|png|webp)$/i', $filename)) {
        return;
    }
    $path = __DIR__ . '/../uploads/tanaman/' . $filename;
    if (is_file($path)) {
        @unlink($path);
    }
}
