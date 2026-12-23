<?php require APP . '/views/partials/head.php';
$tplNow = $tpl ?? '';
$layarAuth = in_array($tplNow, ['auth/form', 'auth/otp', 'auth/forgot', 'auth/reset', 'auth/hasil'], true);
$layarSplash = $tplNow === 'auth/splash';
?>
<body class="<?= $layarAuth ? 'layar-auth' : ($layarSplash ? 'layar-splash' : '') ?>">
<?php partial('flash'); ?>
<?php if ($layarAuth): ?>
<div class="auth-wrap">
  <aside class="auth-hero">
    <a href="/" class="merek-terang"><span class="ubin-logo"><img src="/assets/img/logo.svg" alt="" width="32" height="32"></span>irit.in</a>
    <div class="auth-hero-isi">
      <h2>Belanja irit, pangan nggak kebuang.</h2>
      <ul class="auth-poin">
        <li><?= icon('check', 18) ?>Harga 20–70% lebih murah dari harga normal</li>
        <li><?= icon('check', 18) ?>Ambil sendiri di toko dekat kampus, tanpa ongkir</li>
        <li><?= icon('check', 18) ?>Toko kelontong dapat pemasukan dari stok yang hampir terbuang</li>
      </ul>
    </div>
    <div class="auth-hero-sdg"><img src="/assets/img/sdg8.png" alt="SDG 8" width="40" height="40"><img src="/assets/img/sdg12.png" alt="SDG 12" width="40" height="40"><span>Mendukung SDG 8 dan SDG 12</span></div>
  </aside>
<?php endif; ?>
<div class="hp tanpa-nav <?= e($kelas ?? 'putih') ?><?= !empty($adaBawah) ? ' ada-bawah' : '' ?>">
<?= $content ?>
</div>
<?php if ($layarAuth): ?></div><?php endif; ?>
</body>
</html>
