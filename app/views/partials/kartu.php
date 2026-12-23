<?php
// Kartu produk gaya marketplace. $l: baris listing, $kelas opsional
$h = sisa_hari($l['expiry_date']);
$teksH = $h <= 0 ? 'Hari ini terakhir' : ($h === 1 ? 'Besok terakhir' : 'Sisa ' . $h . ' hari');
$terjual = (int) ($l['terjual'] ?? 0);
?>
<a href="/produk/<?= (int) $l['id'] ?>" class="kartu-produk<?= !empty($kelas) ? ' ' . e($kelas) : '' ?>">
  <span class="foto">
    <img src="<?= e(img_produk($l['image'])) ?>" alt="" loading="lazy">
    <?php if ($l['discount_pct']): ?><span class="diskon"><?= (int) $l['discount_pct'] ?>%</span><?php endif; ?>
  </span>
  <span class="info">
    <span class="nama"><?= e($l['name']) ?></span>
    <b class="harga"><?= rupiah($l['price']) ?></b>
    <?php if ($l['discount_pct']): ?><span class="baris-coret"><s class="coret"><?= rupiah($l['normal_price']) ?></s></span><?php endif; ?>
    <span class="sisa-hari<?= $h <= 2 ? ' segera' : '' ?>"><?= icon('jam', 13) ?><?= $teksH ?></span>
    <span class="toko-mini"><?= icon('toko', 14) ?><?= e($l['store']) ?> · <?= (int) $l['distance_m'] ?> m</span>
  </span>
</a>
