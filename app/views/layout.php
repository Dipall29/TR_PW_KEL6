<?php
$nav = ['home' => ['', 'Beranda'], 'tentang' => ['tentang', 'Tentang'], 'katalog' => ['katalog', 'Katalog'],
        'galeri' => ['galeri', 'Galeri'], 'promo' => ['promo', 'Promo'], 'kontak' => ['kontak', 'Kontak']];
$shop = config('shop');
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?> | Lattea Coffee</title>
  <meta name="description" content="Lattea Coffee Salatiga: kopi, teh gula asli, dan toast homemade. Lihat menu dan pesan lewat WhatsApp atau ShopeeFood.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700&family=Figtree:wght@400;500;700&display=swap" rel="stylesheet">
  <link rel="icon" href="<?= asset('img/favicon.ico') ?>" sizes="any">
  <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
</head>
<body>
<a class="skip" href="#main">Lewati ke konten</a>
<header class="nav">
  <div class="wrap nav-in">
    <a class="brand" href="<?= url() ?>">
      <img src="<?= asset('img/logo-icon.png') ?>" alt="" width="40" height="28">
      Lattea
    </a>
    <button class="burger" id="burger" aria-label="Buka menu" aria-expanded="false" aria-controls="menu">Menu</button>
    <nav id="menu" class="menu" aria-label="Navigasi utama">
      <?php foreach ($nav as $key => [$path, $label]): ?>
        <a href="<?= url($path) ?>"<?= $active === $key ? ' class="on" aria-current="page"' : '' ?>><?= $label ?></a>
      <?php endforeach; ?>
    </nav>
  </div>
</header>

<main id="main"><?= $content ?></main>

<footer class="foot">
  <div class="wrap foot-in">
    <div class="foot-col">
      <h2 class="foot-h">Lattea Coffee</h2>
      <p><?= e($shop['address']) ?></p>
    </div>
    <?php if ($shop['hours']): ?>
      <div class="foot-col">
        <h2 class="foot-h">Jam buka</h2>
        <p><?= e($shop['hours']) ?></p>
      </div>
    <?php endif; ?>
    <div class="foot-col">
      <h2 class="foot-h">Pesan &amp; hubungi</h2>
      <ul class="foot-links">
        <li><a href="<?= e(wa_link()) ?>" target="_blank" rel="noopener">WhatsApp</a></li>
        <?php if ($shop['shopeefood']): ?>
          <li><a href="<?= e($shop['shopeefood']) ?>" target="_blank" rel="noopener">ShopeeFood</a></li>
        <?php endif; ?>
        <?php if ($shop['instagram']): ?>
          <li><a href="<?= e($shop['instagram']) ?>" target="_blank" rel="noopener">Instagram</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
  <div class="wrap foot-bottom">
    <small>&copy; <?= date('Y') ?> Lattea Coffee</small>
  </div>
</footer>
<script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>