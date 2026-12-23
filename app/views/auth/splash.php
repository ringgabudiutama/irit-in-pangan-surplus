<?php $c = $contoh ?? []; ?>
<div class="splash">
  <div class="gelombang" aria-hidden="true"></div>
  <header class="splash-atas">
    <span class="merek"><span class="ubin-logo"><img src="/assets/img/logo.svg" alt="" width="30" height="30"></span>irit.in</span>
    <a href="/beranda" class="lewati">Lewati</a>
  </header>
  <main class="splash-isi">
    <div class="splash-maskot">
      <div class="gelembung-sapa pop" id="sapa" aria-live="polite" data-sapa>Halo!</div>
      <button type="button" class="nova-badan" data-colek aria-label="Ketuk Irit AI untuk sapaan lain"><?php require APP . '/views/partials/nova_badan.php'; ?></button>
      <span class="colek-petunjuk">Ketuk aku 👆</span>
    </div>
    <div class="splash-teks">
      <h1>Aku Irit AI, teman belanja hematmu</h1>
      <p>Aku bantu cari pangan yang masih layak dengan harga lebih ramah di toko kelontong dekat kampusmu. Pesan di sini, ambil sendiri di toko.</p>
      <div class="splash-tombol">
        <a href="/beranda" class="btn">Mulai belanja hemat</a>
        <a href="/daftar?peran=mitra" class="btn garis">Daftar sebagai mitra toko</a>
        <p>Sudah punya akun? <a href="/masuk" class="tautan">Masuk</a></p>
      </div>
      <?php if ($c): ?>
      <div class="splash-intip" aria-label="Contoh produk hari ini">
        <span class="si-judul">Lagi murah hari ini</span>
        <div class="si-baris">
          <?php foreach (array_slice($c, 0, 4) as $l): ?>
            <a href="/produk/<?= (int) $l['id'] ?>" class="si-item"><span class="si-foto"><img src="<?= e(img_produk($l['image'])) ?>" alt=""><?php if ($l['discount_pct']): ?><b><?= (int) $l['discount_pct'] ?>%</b><?php endif; ?></span><span class="si-harga"><?= rupiah($l['price']) ?></span></a>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endif; ?>
      <div class="splash-sdg"><img src="/assets/img/sdg8.png" alt="SDG 8" width="40" height="40"><img src="/assets/img/sdg12.png" alt="SDG 12" width="40" height="40"><span>Mendukung SDG 8 dan SDG 12: bantu toko kelontong tumbuh, kurangi sampah pangan.</span></div>
    </div>
  </main>
</div>
