<?php
require_once __DIR__ . '/functions.php';

$pageTitle = $pageTitle ?? 'Dashboard Admin';
$currentPage = basename($_SERVER['PHP_SELF']);

$pageStyles = [
    'dashboard.php' => 'dashboard',
    'tanaman.php' => 'tanaman',
    'kategori.php' => 'kategori',
    'arsip.php' => 'arsip',
    'tambah_tanaman.php' => 'form-tanaman',
    'edit_tanaman.php' => 'form-tanaman',
];
$pageStyle = $pageStyles[$currentPage] ?? null;
$pageClass = $pageStyle === null ? '' : ' admin-page--' . $pageStyle;

$plantPages = ['tanaman.php', 'tambah_tanaman.php', 'form_tanaman.php', 'edit_tanaman.php', 'hapus_tanaman.php'];
$categoryPages = ['kategori.php', 'hapus_kategori.php'];
$navigation = [
    ['label' => 'Dashboard', 'href' => 'dashboard.php', 'active' => $currentPage === 'dashboard.php'],
    ['label' => 'Kelola Tanaman', 'href' => 'tanaman.php', 'active' => in_array($currentPage, $plantPages, true)],
    ['label' => 'Kategori', 'href' => 'kategori.php', 'active' => in_array($currentPage, $categoryPages, true)],
    ['label' => 'Arsip Tanaman', 'href' => 'arsip.php', 'active' => $currentPage === 'arsip.php'],
    ['label' => 'Akun Admin', 'href' => 'akun.php', 'active' => $currentPage === 'akun.php'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?> | Admin Aku Hati</title>
  <link rel="stylesheet" href="../css/style.css?v=2">
  <link rel="stylesheet" href="../css/admin.css?v=3">
  <?php if ($pageStyle !== null): ?>
    <link rel="stylesheet" href="../css/admin/<?= e($pageStyle) ?>.css?v=1">
  <?php endif; ?>
  <script src="../js/admin.js" defer></script>
</head>
<body class="admin-page<?= e($pageClass) ?>">
  <header class="site-header">
    <div class="container nav-wrap">
      <a class="brand" href="../index.php">
        <span class="brand-mark">🌱</span>
        <span><strong>AKU HATI</strong><small>Area Pengelola Katalog</small></span>
      </a>
      <a class="btn btn-light" href="../index.php">Lihat Website</a>
    </div>
  </header>

  <main class="admin-shell">
    <div class="admin-top">
      <div>
        <span class="eyebrow">PENGELOLAAN KATALOG</span>
        <h1><?= e($pageTitle) ?></h1>
      </div>
    </div>
    <nav class="admin-nav" aria-label="Navigasi admin">
      <?php foreach ($navigation as $item): ?>
        <a
          class="<?= $item['active'] ? 'active' : '' ?>"
          href="<?= e($item['href']) ?>"
          <?= $item['active'] ? 'aria-current="page"' : '' ?>
        ><?= e($item['label']) ?></a>
      <?php endforeach; ?>
      <form class="admin-logout-form" method="post" action="logout.php">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <button class="logout-btn" type="submit">Keluar</button>
      </form>
    </nav>
