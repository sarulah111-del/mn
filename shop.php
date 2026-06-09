<?php
require_once 'includes/config.php';
require_once 'includes/products.php';
requireLogin();

$user = getCurrentUser();
$activeCat = $_GET['cat'] ?? 'all';
$search    = trim($_GET['q'] ?? '');

// Filter produk
$filtered = array_filter($products, function($p) use ($activeCat, $search) {
    $matchCat    = ($activeCat === 'all') || ($p['cat'] === $activeCat);
    $matchSearch = empty($search) || stripos($p['name'], $search) !== false;
    return $matchCat && $matchSearch;
});

$categories = [
    'all'        => '🛍️ Semua',
    'fashion'    => '👘 Fashion',
    'kuliner'    => '🍱 Kuliner',
    'kerajinan'  => '🏺 Kerajinan',
    'elektronik' => '📱 Elektronik',
    'kecantikan' => '💄 Kecantikan',
];

$featured = array_slice($products, 0, 3);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>NusaBeli — Belanja Online</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- NAVBAR -->
<nav>
  <a href="shop.php" class="nav-brand">NusaBeli</a>

  <form class="nav-search" method="GET" action="shop.php">
    <?php if ($activeCat !== 'all'): ?>
      <input type="hidden" name="cat" value="<?= htmlspecialchars($activeCat) ?>">
    <?php endif; ?>
    <input
      type="text"
      name="q"
      placeholder="Cari produk favoritmu..."
      value="<?= htmlspecialchars($search) ?>"
    />
    <button type="submit">🔍</button>
  </form>

  <div class="nav-actions">
    <span style="color:rgba(255,255,255,.6); font-size:13px;">Halo, <?= htmlspecialchars($user['nama']) ?>!</span>
    <a href="logout.php" class="nav-btn outline">Keluar</a>
    <button class="cart-btn" onclick="toggleCart()">
      🛒 Keranjang
      <span class="cart-count" id="cart-count">0</span>
    </button>
  </div>
</nav>

<!-- HERO -->
<div class="hero">
  <div>
    <h1 class="hero-headline">Belanja lebih<br>cerdas, hidup<br><em>lebih baik</em></h1>
    <p class="hero-sub">Produk berkualitas dari ribuan penjual terpercaya. Gratis ongkos kirim untuk setiap pembelian di atas Rp 100.000.</p>
    <div class="hero-btns">
      <a href="#produk" class="btn-primary">Mulai Belanja</a>
      <a href="#" class="btn-ghost">Lihat Promo</a>
    </div>
    <div class="hero-stats">
      <div class="stat-item">
        <div class="stat-num">50K+</div>
        <div class="stat-label">Produk tersedia</div>
      </div>
      <div class="stat-item">
        <div class="stat-num">12K+</div>
        <div class="stat-label">Penjual aktif</div>
      </div>
      <div class="stat-item">
        <div class="stat-num">4.9★</div>
        <div class="stat-label">Rating kepuasan</div>
      </div>
    </div>
  </div>

  <div class="hero-card">
    <div class="hero-card-title">🔥 Produk terlaris hari ini</div>
    <div class="featured-mini">
      <?php foreach ($featured as $f): ?>
      <a class="featured-item" href="#" onclick="addToCart('<?= htmlspecialchars(addslashes($f['name'])) ?>', <?= $f['price'] ?>, '<?= $f['icon'] ?>'); return false;">
        <div class="featured-img"><?= $f['icon'] ?></div>
        <div class="featured-info">
          <div class="featured-name"><?= htmlspecialchars($f['name']) ?></div>
          <div class="featured-price"><?= formatRupiah($f['price']) ?></div>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<!-- KATEGORI -->
<div class="section">
  <h2 class="section-title">Jelajahi Kategori</h2>
  <p class="section-sub">Temukan apa yang kamu cari</p>
  <div class="categories">
    <?php foreach ($categories as $key => $label): ?>
      <a
        href="shop.php?cat=<?= $key ?><?= $search ? '&q='.urlencode($search) : '' ?>"
        class="cat-chip <?= $activeCat === $key ? 'active' : '' ?>"
      ><?= $label ?></a>
    <?php endforeach; ?>
  </div>
</div>

<!-- PRODUK -->
<div class="section" id="produk" style="padding-top:0">
  <h2 class="section-title">
    <?php if ($search): ?>
      Hasil pencarian: "<?= htmlspecialchars($search) ?>"
    <?php else: ?>
      Produk Pilihan
    <?php endif; ?>
  </h2>
  <p class="section-sub">
    <?= count($filtered) ?> produk ditemukan
  </p>

  <?php if (empty($filtered)): ?>
    <div style="text-align:center; padding:60px 20px; color:#8A7B6F;">
      <div style="font-size:52px; margin-bottom:16px;">😕</div>
      <h3 style="font-size:18px; margin-bottom:8px; color:#2A1E14;">Produk tidak ditemukan</h3>
      <p>Coba kata kunci lain atau <a href="shop.php" style="color:#9B7E3A;">lihat semua produk</a>.</p>
    </div>
  <?php else: ?>
    <div class="products-grid">
      <?php foreach ($filtered as $p): ?>
      <div class="product-card" data-cat="<?= $p['cat'] ?>">
        <div class="product-img">
          <?php if ($p['badge'] === 'new'): ?>
            <div class="badge-new">BARU</div>
          <?php elseif ($p['badge'] === 'sale'): ?>
            <div class="badge-sale">DISKON</div>
          <?php endif; ?>
          <div class="wishlist-btn" onclick="toggleWish(this)">♡</div>
          <span style="font-size:52px"><?= $p['icon'] ?></span>
        </div>
        <div class="product-info">
          <div class="product-cat"><?= $p['cat'] ?></div>
          <div class="product-name"><?= htmlspecialchars($p['name']) ?></div>
          <div class="product-rating">
            <span class="stars"><?= renderStars($p['rating']) ?></span>
            &nbsp;<?= $p['rating'] ?> (<?= number_format($p['reviews']) ?>)
          </div>
          <div class="product-footer">
            <div>
              <span class="price"><?= formatRupiah($p['price']) ?></span>
              <?php if ($p['old_price']): ?>
                <span class="price-old"><?= formatRupiah($p['old_price']) ?></span>
              <?php endif; ?>
            </div>
            <button
              class="add-btn"
              onclick="addToCart('<?= htmlspecialchars(addslashes($p['name'])) ?>', <?= $p['price'] ?>, '<?= $p['icon'] ?>')"
            >+</button>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>

<!-- FOOTER -->
<footer>
  <div>
    <div class="footer-brand">NusaBeli</div>
    <div style="margin-top:6px;">© <?= date('Y') ?> NusaBeli · Belanja terpercaya dari seluruh nusantara</div>
  </div>
  <div style="display:flex; gap:24px;">
    <a href="#">Tentang Kami</a>
    <a href="#">Bantuan</a>
    <a href="#">Kontak</a>
  </div>
</footer>

<!-- CART PANEL -->
<div class="cart-overlay" id="cart-overlay" onclick="toggleCart()"></div>
<div class="cart-panel" id="cart-panel">
  <div class="cart-header">
    <h2 class="cart-title">Keranjang Belanja</h2>
    <button class="close-btn" onclick="toggleCart()">✕</button>
  </div>
  <div class="cart-items" id="cart-items"></div>
  <div class="cart-footer" id="cart-footer" style="display:none">
    <div class="cart-total-row">
      <span class="cart-total-label">Total</span>
      <span class="cart-total-val" id="cart-total">Rp 0</span>
    </div>
    <button class="btn-checkout" onclick="checkout()">Lanjutkan Pembayaran →</button>
  </div>
</div>

<!-- TOAST -->
<div id="toast"></div>

<script src="assets/js/app.js"></script>
</body>
</html>
