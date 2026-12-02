<?php $shop = config('shop'); ?>
<section class="sec">
  <div class="wrap two">
    <div>
      <h1>Hubungi kami</h1>
      <form id="kontak-form" class="form">
        <label for="nama">Nama</label>
        <input id="nama" name="nama" required>
        <label for="hp">Nomor HP / WhatsApp</label>
        <input id="hp" name="hp" inputmode="tel" required>
        <label for="pesan">Pesan</label>
        <textarea id="pesan" name="pesan" rows="4" required></textarea>
        <button class="btn btn-primary" type="submit" data-wa="<?= e($shop['wa']) ?>">Kirim lewat WhatsApp</button>
      </form>
    </div>
    <div>
      <h2>Informasi kontak</h2>
      <dl class="info">
        <dt>WhatsApp</dt><dd><a href="<?= e(wa_link()) ?>" target="_blank" rel="noopener"><?= e($shop['wa_display']) ?> (<?= e($shop['owner']) ?>)</a></dd>
        <dt>ShopeeFood</dt><dd><a href="<?= e($shop['shopeefood']) ?>" target="_blank" rel="noopener">Lattea Coffee</a></dd>
        <?php if ($shop['instagram']): ?><dt>Instagram</dt><dd><a href="<?= e($shop['instagram']) ?>" target="_blank" rel="noopener">Akun Instagram</a></dd><?php endif; ?>
        <dt>Alamat</dt><dd><?= e($shop['address']) ?></dd>
        <?php if ($shop['hours']): ?><dt>Jam buka</dt><dd><?= e($shop['hours']) ?></dd><?php endif; ?>
        <dt>Pembayaran</dt><dd>Tunai (cash) dan QRIS</dd>
      </dl>
      <a class="btn btn-ghost" href="<?= e(wa_link('Halo Lattea Coffee, saya mau bertanya.')) ?>" target="_blank" rel="noopener">Chat WhatsApp</a>
    </div>
  </div>
  <div class="wrap">
    <iframe class="map wide" title="Peta lokasi Lattea Coffee" loading="lazy"
      src="https://maps.google.com/maps?q=<?= rawurlencode($shop['maps_query']) ?>&output=embed"></iframe>
  </div>
</section>