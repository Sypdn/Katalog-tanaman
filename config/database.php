<?php
declare(strict_types=1);

/*
 * KONFIGURASI DATABASE
 * Lokal XAMPP: biarkan nilai default.
 * Hosting: atur variabel lingkungan APP_ENV=production, DB_HOST, DB_NAME,
 * DB_USER, dan DB_PASS melalui panel hosting jika tersedia. Jika tidak,
 * ubah nilai fallback di bawah dan lindungi folder config dari akses web.
 */
$appEnv = getenv('APP_ENV') ?: 'local';
// Di hosting, pesan error PHP tidak boleh tampil ke pengunjung (bisa membocorkan path dan isi query).
ini_set('display_errors', $appEnv === 'production' ? '0' : '1');
$DB_HOST = getenv('DB_HOST') ?: 'localhost';
$DB_NAME = getenv('DB_NAME') ?: 'katalog_aku_hati';
$DB_USER = getenv('DB_USER') ?: ($appEnv === 'production' ? '' : 'root');
$DB_PASS = getenv('DB_PASS') !== false ? (string)getenv('DB_PASS') : '';

function db(): PDO
{
    static $pdo = null;
    global $DB_HOST, $DB_NAME, $DB_USER, $DB_PASS, $appEnv;
    if ($pdo instanceof PDO) {
        return $pdo;
    }
    if ($DB_USER === '' || ($appEnv === 'production' && $DB_PASS === '')) {
        throw new RuntimeException('Konfigurasi database hosting belum lengkap. Periksa DB_USER dan DB_PASS.');
    }
    $dsn = "mysql:host={$DB_HOST};dbname={$DB_NAME};charset=utf8mb4";
    $pdo = new PDO($dsn, $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    return $pdo;
}
