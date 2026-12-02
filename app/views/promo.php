<section class="sec">
  <div class="wrap">
    <h1>Promo dan paket</h1>
    <?php if (!$promos): ?><p class="empty">Belum ada promo saat ini.</p><?php endif; ?>
    <div class="grid g2">
      <?php foreach ($promos as $pr): ?>
        <article class="note <?= $pr['type'] === 'pengumuman' ? 'info-n' : '' ?>">
          <p class="badge"><?= $pr['type'] === 'combo' ? 'Paket' : ($pr['type'] === 'promo' ? 'Promo' : 'Pengumuman') ?></p>
          <h2><?= e($pr['title']) ?></h2>
          <p><?= e($pr['description']) ?></p>
          <?php if ($pr['price']): ?><p class="price"><?= rupiah($pr['price']) ?></p><?php endif; ?>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
