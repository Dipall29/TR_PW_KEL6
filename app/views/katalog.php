<section class="sec">
  <div class="wrap">
    <h1>Katalog menu</h1>
    <label class="sr" for="cari">Cari menu</label>
    <input id="cari" class="search" type="search" placeholder="Cari menu, mis. matcha" autocomplete="off">
    <div class="tabs" role="group" aria-label="Filter kategori">
      <button class="tab on" data-cat="all" type="button">Semua</button>
      <?php foreach ($categories as $c): ?>
        <button class="tab" data-cat="<?= e($c['slug']) ?>" type="button"><?= e($c['name']) ?></button>
      <?php endforeach; ?>
    </div>

    <div class="grid g4" id="list">
      <?php foreach ($products as $p): ?>
        <article class="card" data-cat="<?= e($p['category_slug']) ?>" data-name="<?= e(mb_strtolower($p['name'])) ?>">
          <?= product_image($p) ?>
          <div class="card-b">
            <h3><?= e($p['name']) ?></h3>
            <p class="price"><?= rupiah($p['price_reg']) ?><?= $p['price_large'] ? ' / ' . rupiah($p['price_large']) : '' ?></p>
            <p class="badge <?= $p['is_available'] ? 'ok' : 'no' ?>"><?= $p['is_available'] ? 'Tersedia' : 'Kosong' ?></p>
            <a class="btn btn-sm" href="<?= url('produk/' . $p['id']) ?>">Detail<span class="sr"> <?= e($p['name']) ?></span></a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
    <p id="kosong" class="empty" hidden>Menu tidak ditemukan. Coba kata kunci lain atau pilih kategori Semua.</p>
  </div>
</section>
