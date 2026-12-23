<?php require APP . '/views/partials/head.php'; $nav = $nav ?? null; $nc = user() ? cart_count() : 0; $uu = user(); ?>
<body class="ada-sisi">
<?php partial('flash'); ?>
<header class="atas-desktop" aria-label="Menu utama">
  <div class="ad-tipis"><div class="ad-wadah">
    <a href="/pasang"><?= icon('unduh', 14) ?> Pasang Irit.in di HP</a>
    <span class="ad-kanan"><a href="/tentang">Tentang Irit.in</a><a href="/daftar?peran=mitra">Jadi mitra toko</a><a href="/bantuan">Bantuan</a></span>
  </div></div>
  <div class="ad-wadah ad-utama">
    <a href="/beranda" class="merek"><span class="ubin-logo"><img src="/assets/img/logo.svg" alt="" width="30" height="30"></span>irit.in</a>
    <a href="/kategori" class="ad-link<?= $nav === 'kategori' ? ' on' : '' ?>">Kategori</a>
    <form action="/cari" class="ad-cari" role="search"><?= icon('search', 18) ?><input name="q" type="search" placeholder="Cari di Irit.in" aria-label="Cari produk" value="<?= e((string) ($_GET['q'] ?? '')) ?>"></form>
    <a href="/nova" class="ad-link<?= $nav === 'nova' ? ' on' : '' ?>"><?= nova_head(22) ?>Irit AI</a>
    <a href="/pesanan" class="ad-link<?= $nav === 'pesanan' ? ' on' : '' ?>"><?= icon('struk', 20) ?>Pesanan</a>
    <a href="/keranjang" class="ad-ikon" title="Keranjang" aria-label="Keranjang"><?= icon('cart', 24) ?><?php if ($nc): ?><span class="lencana-sisi"><?= $nc ?></span><?php endif; ?></a>
    <a href="<?= $uu ? '/notifikasi' : '/masuk' ?>" class="ad-ikon" title="Notifikasi" aria-label="Notifikasi"><?= icon('bell', 24) ?><?php if ($uu && ($nn = unread_count())): ?><span class="lencana-sisi"><?= $nn ?></span><?php endif; ?></a>
    <span class="ad-garis" aria-hidden="true"></span>
<?php if ($uu): ?>
    <a href="/saya" class="ad-profil<?= $nav === 'saya' ? ' on' : '' ?>"><?= avatar($uu, 32) ?><b><?= e(explode(' ', $uu['name'])[0]) ?></b></a>
<?php else: ?>
    <a href="/masuk" class="btn garis kecil">Masuk</a><a href="/daftar" class="btn kecil">Daftar</a>
<?php endif; ?>
  </div>
  <div class="ad-wadah ad-lokasi"><?= icon('pin', 15) ?> Ambil di sekitar <b><?= e($uu['pickup_address'] ?? 'Lowokwaru, Malang') ?></b></div>
</header>
<div class="hp<?= $nav ? '' : ' tanpa-nav' ?><?= !empty($adaBawah) ? ' ada-bawah' : '' ?><?= !empty($kelas) ? ' ' . e($kelas) : '' ?>">
<?= $content ?>
</div>
<?php if ($nav): ?>
<?php $items = [['beranda', '/beranda', 'home', 'Beranda'], ['kategori', '/kategori', 'grid', 'Kategori'], ['nova', '/nova', null, 'Irit AI'], ['pesanan', '/pesanan', 'struk', 'Pesanan'], ['saya', '/saya', 'user', 'Akun']]; ?>
<nav class="nav" aria-label="Menu bawah">
<?php foreach ($items as [$k, $href, $ic, $lab]): ?>
  <a href="<?= $href ?>" class="<?= $nav === $k ? 'on' : '' ?>"<?= $nav === $k ? ' aria-current="page"' : '' ?>><?= $ic === null ? '<span class="ikon-ai">' . nova_head(24) . '</span>' : icon($ic, 24) ?><span class="lbl"><?= $lab ?></span></a>
<?php endforeach; ?>
</nav>
<?php endif; ?>
</body>
</html>
