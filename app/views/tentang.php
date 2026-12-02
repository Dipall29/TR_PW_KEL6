<?php $shop = config('shop'); ?>
<section class="sec">
  <div class="wrap two">
    <div>
      <img class="logo-full" src="<?= asset('img/logo.png') ?>" alt="Logo Lattea Coffee and Toast" width="200" height="212">
      <h1>Tentang Lattea Coffee</h1>
      <p>Lattea Coffee mulai beroperasi pada tahun <?= (int)$shop['founded'] ?> di sebuah ruko di Jl. Kemiri Barat, Salatiga. Kedai ini dimiliki oleh Kak <?= e($shop['owner']) ?> dan dijalankan sehari-hari oleh tim di kedai.</p>
      <p>Kami menyajikan kopi, minuman non-kopi seperti coklat dan matcha, aneka teh, serta roti bakar. Menu terlaris kami adalah ButterScotch Latte, es teh, dan matcha.</p>
      <h2>Keunggulan</h2>
      <ul class="ticks">
        <li>Seluruh bahan baku berkualitas premium.</li>
        <li>Es teh memakai gula asli dan diseduh segar hingga lima kali sehari.</li>
        <li>Roti toast dibuat sendiri (homemade) tanpa bahan pengawet.</li>
      </ul>
      <p>Pelanggan kami adalah masyarakat umum, pelajar, dan mahasiswa di Salatiga. Kamu bisa makan di tempat, bawa pulang, atau pesan antar lewat ShopeeFood.</p>
      <a class="btn btn-primary" href="<?= url('katalog') ?>">Lihat katalog</a>
    </div>
    <img class="ph-hero" src="<?= asset('img/ruko.jpg') ?>" alt="Foto kedai Lattea Coffee" style="width: 100%; height: auto; border-radius: 16px; object-fit: cover;">
  </div>
</section>
<section class="sec alt">
  <div class="wrap two">
    <div>
      <h2>Lokasi dan layanan</h2>
      <dl class="info">
        <dt>Alamat</dt><dd><?= e($shop['address']) ?></dd>
        <dt>Pembayaran</dt><dd>Tunai (cash) dan QRIS. Tidak menerima transfer bank.</dd>
        <dt>Pesan antar</dt><dd>ShopeeFood (Lattea Coffee)</dd>
        <dt>Jam buka</dt><dd><?= $shop['hours'] ? e($shop['hours']) : 'Tanyakan lewat WhatsApp' ?></dd>
      </dl>
    </div>
    <iframe class="map" title="Peta lokasi Lattea Coffee" loading="lazy"
      src="https://maps.google.com/maps?q=<?= rawurlencode($shop['maps_query']) ?>&output=embed"></iframe>
  </div>
</section>