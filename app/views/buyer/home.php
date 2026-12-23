<?php $u = user(); $nc = cart_count(); ?>
<header class="beranda-atas">
  <form action="/cari" class="kotak-cari" role="search">
    <?= icon('search', 18) ?>
    <input name="q" type="search" placeholder="Cari di Irit.in" aria-label="Cari produk">
  </form>
  <a href="<?= $u ? '/notifikasi' : '/masuk' ?>" class="btn-ikon polos" aria-label="Notifikasi"><?= icon('bell', 24) ?><?php if ($u && ($n = unread_count())): ?><span class="lencana"><?= $n ?></span><?php endif; ?></a>
  <a href="/keranjang" class="btn-ikon polos" aria-label="Keranjang"><?= icon('cart', 24) ?><?php if ($nc): ?><span class="lencana"><?= $nc ?></span><?php endif; ?></a>
</header>
<p class="lokasi-hp"><?= icon('pin', 15) ?> Ambil di sekitar <b><?= e($u['pickup_address'] ?? 'Lowokwaru, Malang') ?></b></p>

<section class="ringkas">
  <div class="ringkas-hemat">
    <span class="rh-ikon"><?= icon('tag', 22) ?></span>
    <span class="rh-teks"><small>Hemat bulan ini</small><b><?= $hemat ? rupiah((int) $hemat['hemat']) : ($u ? 'Rp0' : 'Masuk dulu') ?></b></span>
    <?php if (!$u): ?><a href="/masuk" class="btn garis kecil">Masuk</a><?php endif; ?>
  </div>
  <a href="/nova?tanya=<?= urlencode('Aku punya Rp25.000 buat 2 hari') ?>" class="ringkas-ai">
    <?= nova_head(32) ?>
    <span class="rh-teks"><small>Bingung pilih?</small><b>Minta Irit AI susun paket hemat</b></span>
    <?= icon('chev', 18) ?>
  </a>
</section>

<section class="kategori-ikon" aria-label="Kategori">
  <h2>Kategori</h2>
  <div class="ki-baris">
    <?php foreach ($cats as $c): ?>
      <a href="/cari?kategori=<?= e($c['slug']) ?>"><span><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="<?= e($c['icon']) ?>"/></svg></span><?= e($c['name']) ?></a>
    <?php endforeach; ?>
  </div>
</section>

<section class="seksi">
  <div class="seksi-judul">
    <h2>Segera habis</h2>
    <a href="/cari?urut=tanggal&hampir=1" class="tautan">Lihat semua</a>
  </div>
  <?php if (!$flash): ?>
    <p class="muted kecil">Belum ada produk yang mendekati tanggal kedaluwarsa di sekitarmu.</p>
  <?php else: ?>
  <div class="geser">
    <?php foreach ($flash as $l) partial('kartu', ['l' => $l, 'kelas' => 'kartu-geser']); ?>
  </div>
  <?php endif; ?>
</section>

<section class="seksi">
  <div class="tab-garis-polos"><span class="on">Untukmu</span></div>
  <?php if (!$all): ?>
    <?php partial('kosong', ['ikon' => 'box', 'judul' => 'Belum ada produk hemat hari ini', 'teks' => 'Toko di sekitarmu belum menayangkan produk. Coba lagi nanti sore.']); ?>
  <?php else: ?>
  <div class="grid-produk">
    <?php foreach ($all as $l) partial('kartu', ['l' => $l]); ?>
  </div>
  <?php endif; ?>
</section>

<a href="/tentang" class="sdg-pita">
  <img src="/assets/img/sdg8.png" alt="SDG 8" width="36" height="36"><img src="/assets/img/sdg12.png" alt="SDG 12" width="36" height="36">
  <span><b>Belanjamu mendukung SDG 8 dan 12</b><small>Toko kelontong dapat pemasukan, pangan tidak terbuang.</small></span>
  <?= icon('chev', 18) ?>
</a>
