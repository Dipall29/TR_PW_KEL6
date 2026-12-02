<?php
$wa = config('shop.wa');
$sizes = [['reg', $p['price_large'] ? 'Regular' : 'Standar', (int)$p['price_reg']]];
if ($p['price_large']) $sizes[] = ['large', 'Large', (int)$p['price_large']];
?>
<section class="sec">
  <div class="wrap">
    <nav class="crumb" aria-label="Breadcrumb">
      <a href="<?= url('katalog') ?>">Katalog</a> / <?= e($p['category_name']) ?> / <span><?= e($p['name']) ?></span>
    </nav>
    <div class="two detail">
      <?= product_image($p, 'hero-img') ?>
      <div>
        <h1><?= e($p['name']) ?></h1>
        <p class="badge <?= $p['is_available'] ? 'ok' : 'no' ?>"><?= $p['is_available'] ? 'Tersedia' : 'Stok kosong' ?></p>
        <p><?= e($p['description']) ?></p>

        <div id="order" data-wa="<?= e($wa) ?>" data-name="<?= e($p['name']) ?>">
          <fieldset class="sizes">
            <legend><?= $p['price_large'] ? 'Ukuran cup' : 'Harga' ?></legend>
            <?php foreach ($sizes as $i => [$val, $label, $price]): ?>
              <label class="size">
                <input type="radio" name="size" value="<?= $val ?>" data-price="<?= $price ?>" data-label="<?= e($label) ?>"<?= $i === 0 ? ' checked' : '' ?>>
                <span><?= e($label) ?> (<?= rupiah($price) ?>)</span>
              </label>
            <?php endforeach; ?>
          </fieldset>

          <div class="qty">
            <span id="qty-l">Jumlah</span>
            <button type="button" id="minus" aria-label="Kurangi">-</button>
            <output id="qty" aria-labelledby="qty-l">1</output>
            <button type="button" id="plus" aria-label="Tambah">+</button>
            <strong id="total"><?= rupiah($p['price_reg']) ?></strong>
          </div>

          <?php if ($p['is_available']): ?>
            <a id="wa-btn" class="btn btn-primary" href="<?= e(wa_link()) ?>" target="_blank" rel="noopener">Pesan via WhatsApp</a>
            <a class="btn btn-ghost" href="<?= e(config('shop.shopeefood')) ?>" target="_blank" rel="noopener">Pesan via ShopeeFood</a>
          <?php else: ?>
            <p class="empty">Menu ini sedang kosong. Tanyakan jadwal tersedia lewat <a href="<?= e(wa_link('Halo Lattea Coffee, kapan ' . $p['name'] . ' tersedia lagi?')) ?>" target="_blank" rel="noopener">WhatsApp</a>.</p>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <?php if ($related): ?>
      <h2>Menu lainnya</h2>
      <div class="grid g4">
        <?php foreach ($related as $r): ?>
          <a class="card" href="<?= url('produk/' . $r['id']) ?>">
            <?= product_image($r) ?>
            <div class="card-b"><h3><?= e($r['name']) ?></h3><p class="price"><?= rupiah($r['price_reg']) ?></p></div>
          </a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
