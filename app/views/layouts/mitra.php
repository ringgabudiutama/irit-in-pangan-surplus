<?php require APP . '/views/partials/head.php'; $nav = $nav ?? 'beranda'; $ss = user() ? my_store() : null; ?>
<body class="ada-sisi">
<?php partial('flash'); ?>
<?php $items = [['beranda', '/mitra', 'home', 'Beranda'], ['stok', '/mitra/stok', 'box', 'Stok'], ['prediksi', '/mitra/prediksi', 'pred', 'Saran harga'], ['laporan', '/mitra/laporan', 'lap', 'Laporan'], ['akun', '/mitra/akun', 'user', 'Akun']]; ?>
<header class="atas-desktop" aria-label="Menu mitra">
  <div class="ad-tipis"><div class="ad-wadah">
    <span>Irit.in untuk mitra toko</span>
    <span class="ad-kanan"><a href="/bantuan">Bantuan</a></span>
  </div></div>
  <div class="ad-wadah ad-utama">
    <a href="/mitra" class="merek"><span class="ubin-logo"><img src="/assets/img/logo.svg" alt="" width="30" height="30"></span>irit.in<small class="lencana-mitra">Mitra</small></a>
<?php foreach ($items as [$k, $href, $ic, $lab]): if ($k === 'akun') continue; ?>
    <a href="<?= $href ?>" class="ad-link<?= $nav === $k ? ' on' : '' ?>"<?= $nav === $k ? ' aria-current="page"' : '' ?>><?= icon($ic, 20) ?><?= $lab ?></a>
<?php endforeach; ?>
    <span class="ad-isi"></span>
    <a href="/mitra/pesanan" class="ad-link"><?= icon('struk', 20) ?>Pesanan</a>
    <a href="/mitra/verifikasi" class="btn kecil"><?= icon('check', 18) ?>Cek kode ambil</a>
    <a href="/mitra/chat" class="ad-ikon" title="Chat pembeli" aria-label="Chat pembeli"><?= icon('chat', 24) ?></a>
    <a href="/mitra/notifikasi" class="ad-ikon" title="Notifikasi" aria-label="Notifikasi"><?= icon('bell', 24) ?><?php if (user() && ($nn = unread_count())): ?><span class="lencana-sisi"><?= $nn ?></span><?php endif; ?></a>
    <span class="ad-garis" aria-hidden="true"></span>
<?php if ($ss): ?>
    <a href="/mitra/akun" class="ad-profil<?= $nav === 'akun' ? ' on' : '' ?>"><?= logo_toko($ss, 32) ?><b><?= e($ss['name']) ?></b></a>
<?php endif; ?>
  </div>
</header>
<div class="hp<?= !empty($adaBawah) ? ' ada-bawah' : '' ?><?= !empty($tanpaNavHp) ? ' tanpa-nav' : '' ?><?= !empty($kelas) ? ' ' . e($kelas) : '' ?>">
<?= $content ?>
</div>
<?php if (empty($adaBawah) && empty($tanpaNavHp)): ?>
<nav class="nav" aria-label="Menu bawah mitra">
<?php foreach ($items as [$k, $href, $ic, $lab]): ?>
  <a href="<?= $href ?>" class="<?= $nav === $k ? 'on' : '' ?>"<?= $nav === $k ? ' aria-current="page"' : '' ?>><?= icon($ic, 24) ?><span class="lbl"><?= $lab ?></span></a>
<?php endforeach; ?>
</nav>
<?php endif; ?>
</body>
</html>
