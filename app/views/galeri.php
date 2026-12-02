<section class="sec">
  <div class="wrap">
    <h1>Galeri foto</h1>
    <?php if ($images): ?>
      <div class="grid g3 gal">
        <?php foreach ($images as $img): ?>
          <img src="<?= e(asset('img/gallery/' . $img)) ?>" alt="Foto Lattea Coffee" loading="lazy">
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <p class="empty">Belum ada foto. Simpan foto kedai dan produk (jpg, png, atau webp) di folder <code>assets/img/gallery/</code> dan foto akan tampil otomatis.</p>
    <?php endif; ?>
  </div>
</section>
