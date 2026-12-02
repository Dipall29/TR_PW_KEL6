<section class="hero">
  <div class="wrap hero-in">
    <div class="hero-copy">
      <h1>Kopi, teh gula asli, dan toast homemade di Salatiga.</h1>
      <p>Bahan premium, teh diseduh segar sampai lima kali sehari, roti toast dibuat sendiri tanpa pengawet. Es teh mulai Rp 3.000.</p>
      <div class="btns">
        <a class="btn btn-primary" href="<?= url('katalog') ?>">Lihat katalog</a>
        <a class="btn btn-ghost" href="<?= e(wa_link('Halo Lattea Coffee, saya mau pesan.')) ?>" target="_blank" rel="noopener">Pesan via WhatsApp</a>
      </div>
    </div>
    <aside class="board" aria-labelledby="board-t">
      <h2 id="board-t">Papan harga</h2>
      <p class="muted">Harga mulai dari</p>
      <ul>
        <?php foreach ($board as $b): ?>
          <li><span><?= e($b['name']) ?></span><i aria-hidden="true"></i><b><?= rupiah($b['price']) ?></b></li>
        <?php endforeach; ?>
      </ul>
    </aside>
  </div>
</section>

<section class="sec">
  <div class="wrap">
    <h2>Menu favorit</h2>
    <p class="lead">Tiga menu yang paling sering dipesan pelanggan.</p>
    <div class="grid g3">
      <?php foreach ($favorites as $p): ?>
        <a class="card" href="<?= url('produk/' . $p['id']) ?>">
          <?= product_image($p) ?>
          <div class="card-b">
            <h3><?= e($p['name']) ?></h3>
            <p class="price">Mulai <?= rupiah($p['price_reg']) ?></p>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php if ($combo): ?>
<section class="wrap">
  <a class="combo" href="<?= url('promo') ?>">
    <strong>Paket combo toast <?= rupiah($combo['price']) ?></strong>
    <span>Reg coffee atau matcha + toast pilihan topping. Lihat semua paket</span>
  </a>
</section>
<?php endif; ?>

<section class="sec">
  <div class="wrap">
    <h2>Kenapa Lattea</h2>
    <div class="grid g3">
      <div class="note"><h3>Bahan premium</h3><p>Seluruh bahan baku dipilih berkualitas untuk menjaga rasa.</p></div>
      <div class="note"><h3>Gula asli</h3><p>Es teh dibuat dengan gula asli dan diseduh segar hingga lima kali sehari.</p></div>
      <div class="note"><h3>Toast homemade</h3><p>Roti bakar diproduksi sendiri tanpa bahan pengawet.</p></div>
    </div>
  </div>
</section>
