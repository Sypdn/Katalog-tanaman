<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Katalog Digital Tanaman dan Bibit Aku Hati, Desa Wanasaba Daya.">
  <title>Katalog Tanaman | Aku Hati Wanasaba Daya</title>
  <link rel="stylesheet" href="css/style.css?v=2">
  <link rel="stylesheet" href="css/motion.css?v=2">
  <link rel="icon" href="data:,">
</head>
<body>
  <header class="site-header">
    <div class="container nav-wrap">
      <a class="brand" href="#beranda" aria-label="Aku Hati - Beranda">
        <span class="brand-mark">🌱</span>
        <span><strong>AKU HATI</strong><small>Katalog Tanaman & Bibit</small></span>
      </a>
      <button class="menu-toggle" id="menuToggle" aria-label="Buka menu" aria-expanded="false">☰</button>
      <nav class="main-nav" id="mainNav">
        <a href="#beranda" data-nav="beranda">Beranda</a>
        <a href="#katalog" data-nav="katalog">Katalog Tanaman</a>
        <a href="#panduan" data-nav="panduan">Panduan Menanam</a>
        <a href="#tentang" data-nav="tentang">Tentang Aku Hati</a>
      </nav>
    </div>
  </header>

  <main>
    <section class="page active" id="page-beranda">
      <section class="hero">
        <div class="container hero-grid">
          <div class="hero-copy">
            <span class="eyebrow">🌿 PROGRAM AKU HATI</span>
            <h1>Kenali Tanaman,<br><em>Mulai dari Rumah.</em></h1>
            <p>Kenali tanaman yang ditanam dan dikembangkan oleh kelompok Aku Hati, lengkap dengan informasi manfaat serta panduan perawatannya.</p>
            <div class="hero-actions">
              <a class="btn btn-primary" href="#katalog">Jelajahi Katalog <span>→</span></a>
              <a class="btn btn-light" href="#panduan">Lihat Panduan</a>
            </div>
            <div class="hero-note">Mengenal dan mendokumentasikan tanaman yang berkaitan dengan kegiatan Aku Hati.</div>
            <button class="motion-toggle" id="motionToggle" type="button" aria-pressed="false">Jeda animasi</button>
          </div>
          <div class="hero-art" aria-label="Ilustrasi tanaman">
            <div class="sun"></div><div class="art-leaf leaf-one">🌿</div>
            <div class="art-leaf leaf-two">🪴</div><div class="art-leaf leaf-three">🌱</div>
            <div class="art-caption">Tumbuh bersama<br>alam sekitar</div>
          </div>
        </div>
      </section>

      <section class="container section">
        <div class="section-heading">
          <div><span class="eyebrow">MULAI MENJELAJAH</span><h2>Jelajahi Kategori</h2></div>
          <a class="text-link" href="#katalog">Lihat semua tanaman →</a>
        </div>
        <div class="category-grid" id="homeCategories"></div>
      </section>

      <section class="soft-section">
        <div class="container section">
          <div class="section-heading">
            <div><span class="eyebrow">PILIHAN KATALOG</span><h2>Kenali Tanaman Pilihan</h2></div>
            <a class="text-link" href="#katalog">Buka katalog →</a>
          </div>
          <div class="plant-grid" id="featuredPlants"></div>
        </div>
      </section>
      <section class="container callout">
        <div><span class="eyebrow">LANGKAH KECIL, MANFAAT BESAR</span><h2>Yuk, mulai menanam!</h2>
          <p>Tanaman di sekitar rumah dapat menjadi sumber pangan, penghijauan, dan lingkungan yang lebih nyaman.</p></div>
        <a class="btn btn-primary" href="#panduan">Pelajari caranya →</a>
      </section>
    </section>

    <section class="page" id="page-katalog">
      <div class="page-banner"><div class="container"><span class="eyebrow">KOLEKSI AKU HATI</span><h1>Katalog Tanaman</h1><p>Utamakan tanaman yang ditanam atau dikembangkan Aku Hati, serta referensi tanaman yang relevan dengan kegiatannya.</p></div></div>
      <section class="container section">
        <div class="catalog-toolbar">
          <label class="search-box"><span>⌕</span><input id="searchInput" type="search" placeholder="Cari nama tanaman..." autocomplete="off"></label>
          <label class="sort-box"><span>Urutkan</span><select id="sortSelect"><option value="az">Nama A–Z</option><option value="za">Nama Z–A</option></select></label>
        </div>
        <div class="filter-group"><span class="filter-label">Keterkaitan koleksi</span><div class="filter-row" id="relationButtons" aria-label="Filter keterkaitan koleksi"></div></div>
        <div class="filter-group"><span class="filter-label">Kategori tanaman</span><div class="filter-row" id="filterButtons" aria-label="Filter kategori"></div></div>
        <p class="result-count" id="resultCount" aria-live="polite"></p>
        <div class="plant-grid" id="catalogGrid"></div>
        <div class="empty-state hidden" id="emptyState"><span>🌱</span><h3>Tanaman tidak ditemukan</h3><p>Coba kata kunci atau kategori lainnya.</p></div>
      </section>
    </section>

    <section class="page" id="page-detail">
      <div class="container section">
        <a class="back-link" href="#katalog">← Kembali ke katalog</a>
        <div id="detailContent"></div>
      </div>
    </section>

    <section class="page" id="page-panduan">
      <div class="page-banner"><div class="container"><span class="eyebrow">BELAJAR BERSAMA</span><h1>Panduan Menanam</h1><p>Langkah sederhana untuk memulai kegiatan menanam di rumah.</p></div></div>
      <section class="container section">
        <div class="guide-intro"><span class="guide-icon">🧤</span><div><h2>Mulai dari hal sederhana</h2><p>Menanam tidak harus memiliki lahan luas. Beberapa tanaman dapat ditanam menggunakan pot atau wadah bekas yang aman.</p></div></div>
        <div class="guide-grid">
          <article class="guide-card"><span>01</span><div class="guide-emoji">🪴</div><h3>Siapkan media tanam</h3><p>Gunakan tanah yang gembur dan wadah yang memiliki lubang drainase agar air tidak menggenang.</p></article>
          <article class="guide-card"><span>02</span><div class="guide-emoji">🌰</div><h3>Pilih benih atau bibit</h3><p>Pilih benih atau bibit yang sehat dan sesuai dengan kondisi lingkungan tempat menanam.</p></article>
          <article class="guide-card"><span>03</span><div class="guide-emoji">💧</div><h3>Lakukan penyiraman</h3><p>Siram secukupnya sesuai kebutuhan tanaman. Hindari media tanam terlalu kering atau tergenang.</p></article>
          <article class="guide-card"><span>04</span><div class="guide-emoji">☀️</div><h3>Perhatikan cahaya</h3><p>Letakkan tanaman di tempat dengan pencahayaan yang sesuai dengan karakteristiknya.</p></article>
          <article class="guide-card"><span>05</span><div class="guide-emoji">🌿</div><h3>Rawat secara berkala</h3><p>Periksa kondisi daun dan batang, bersihkan gulma, serta berikan nutrisi sesuai kebutuhan.</p></article>
          <article class="guide-card"><span>06</span><div class="guide-emoji">🧺</div><h3>Panen atau manfaatkan</h3><p>Untuk tanaman yang dapat dipanen, ikuti waktu panen dan cara pemanfaatan yang tepat.</p></article>
        </div>
        <p class="notice">Catatan: kebutuhan air, cahaya, media tanam, dan waktu panen berbeda pada setiap jenis tanaman. Periksa panduan pada halaman detail tanaman.</p>
      </section>
    </section>

    <section class="page" id="page-tentang">
      <div class="page-banner"><div class="container"><span class="eyebrow">MENGENAL PROGRAM</span><h1>Tentang Aku Hati</h1><p>Ruang informasi tanaman dan bibit untuk masyarakat.</p></div></div>
      <section class="container section about-layout">
        <div class="about-symbol">🌳</div>
        <div><span class="eyebrow">AKU HATI · WANASABA DAYA</span><h2>Katalog untuk berbagi pengetahuan tanaman</h2>
          <p>Katalog Digital Tanaman dan Bibit Aku Hati merupakan media informasi sekaligus dokumentasi tanaman yang dimiliki, ditanam, atau dikembangkan oleh kelompok Aku Hati di Desa Wanasaba Daya.</p>
          <p>Koleksi tanaman Aku Hati menjadi prioritas. Tanaman lain dapat dimasukkan sebagai referensi apabila memiliki keterkaitan dengan kegiatan penanaman, pembibitan, atau penghijauan kelompok.</p>
          <div class="about-facts"><div><strong>Pengenalan</strong><span>Nama, manfaat, dan perawatan</span></div><div><strong>Dokumentasi</strong><span>Tanaman terkait Aku Hati</span></div><div><strong>Akses</strong><span>Terbuka untuk masyarakat</span></div></div>
        </div>
      </section>
      <section class="soft-section"><div class="container section about-note"><h2>Catatan pengembangan</h2><p>Data tanaman utama diisi berdasarkan observasi dan konfirmasi bersama kelompok Aku Hati/PKK Desa Wanasaba Daya, dengan target awal sekitar 10–15 entri sesuai data yang berhasil dihimpun. Tanaman referensi hanya ditambahkan jika relevan dengan kegiatan kelompok. Katalog ini merupakan media informasi dan dokumentasi, bukan layanan jual beli, pemesanan, atau pencatatan stok bibit.</p></div></section>
    </section>
  </main>

  <footer class="site-footer">
    <div class="container footer-inner"><a class="brand footer-brand" href="#beranda"><span class="brand-mark">🌱</span><span><strong>AKU HATI</strong><small>Katalog Tanaman & Bibit</small></span></a><p>Media informasi tanaman · Desa Wanasaba Daya</p></div>
    <div class="container copyright">© <span id="year"></span> Sypdn. Dikembangkan sebagai media informasi masyarakat.</div>
  </footer>
  <script src="js/app.js"></script>
  <script src="js/motion.js"></script>
</body>
</html>
