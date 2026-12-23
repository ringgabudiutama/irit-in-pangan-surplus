<?php
$daftar = $mode === 'daftar';
$peran = old('peran', $peran);
$mitra = $peran === 'mitra';
$err = errors();
$q = fn ($m, $p) => ($m === 'daftar' ? '/daftar' : '/masuk') . ($p === 'mitra' ? '?peran=mitra' : '');
?>
<div class="auth-bar">
  <a href="/" class="btn-ikon polos" aria-label="Kembali ke halaman awal" data-kembali><?= icon('back', 22) ?></a>
  <a href="/" class="merek kecil"><span class="ubin-logo"><img src="/assets/img/logo.svg" alt="" width="26" height="26"></span>irit.in</a>
</div>
<div class="auth-sapa">
  <h1><?= $daftar ? 'Buat akun dulu, yuk' : 'Senang ketemu lagi!' ?></h1>
  <p><?= $daftar ? ($mitra ? 'Daftarkan tokomu untuk mencatat stok, dapat saran harga dari Irit AI, dan menjual produk surplus.' : 'Dengan akun, kamu bisa memesan, menyimpan toko favorit, dan melihat dampak belanjamu.') : 'Masuk untuk melanjutkan pesanan dan melihat riwayat belanjamu.' ?></p>
</div>
<form method="post" action="<?= $daftar ? '/daftar' : '/masuk' ?>" class="form" style="padding: 14px 20px 28px" novalidate>
  <?= csrf_field() ?>
  <div class="tabs" role="tablist">
    <a href="<?= $q('daftar', $peran) ?>" class="<?= $daftar ? 'on' : '' ?>" role="tab" aria-selected="<?= $daftar ? 'true' : 'false' ?>">Daftar</a>
    <a href="<?= $q('masuk', $peran) ?>" class="<?= !$daftar ? 'on' : '' ?>" role="tab" aria-selected="<?= !$daftar ? 'true' : 'false' ?>">Masuk</a>
  </div>
  <?php if (!empty($err['_form'])): ?><div class="kabar err" role="alert"><?= icon('warn', 18) ?><span><?= e($err['_form']) ?></span></div><?php endif; ?>
  <div class="field">
    <span class="label"><?= $daftar ? 'Daftar sebagai' : 'Masuk sebagai' ?></span>
    <div class="peran" data-peran>
      <label><input type="radio" name="peran" value="pembeli" <?= !$mitra ? 'checked' : '' ?> data-ganti="<?= $q($mode, 'pembeli') ?>"><span><b>Pembeli</b><small>Belanja hemat</small></span></label>
      <label><input type="radio" name="peran" value="mitra" <?= $mitra ? 'checked' : '' ?> data-ganti="<?= $q($mode, 'mitra') ?>"><span><b>Mitra toko</b><small>Jual stok surplus</small></span></label>
    </div>
  </div>
  <?php if ($daftar): ?>
    <?php partial('field', ['name' => 'nama', 'label' => $mitra ? 'Nama toko' : 'Nama lengkap', 'value' => old('nama'), 'ph' => $mitra ? 'Contoh: Toko Berkah' : 'Nama kamu', 'attr' => 'autocomplete="' . ($mitra ? 'organization' : 'name') . '" required']); ?>
    <?php partial('field', ['name' => 'hp', 'label' => 'Nomor WhatsApp', 'type' => 'tel', 'value' => old('hp'), 'ph' => '0812 3456 7890', 'hint' => 'Kode verifikasi dikirim lewat WhatsApp.', 'attr' => 'inputmode="tel" autocomplete="tel" required']); ?>
    <?php if ($mitra) partial('field', ['name' => 'alamat', 'label' => 'Alamat toko', 'value' => old('alamat'), 'ph' => 'Jalan, kelurahan, kecamatan', 'hint' => 'Dipakai pembeli untuk mencari dan mengambil pesanan.', 'attr' => 'autocomplete="street-address" required']); ?>
    <?php partial('field', ['name' => 'sandi', 'label' => 'Kata sandi', 'type' => 'password', 'ph' => 'Minimal 8 karakter, huruf dan angka', 'attr' => 'autocomplete="new-password" required minlength="8"']); ?>
    <label class="cek<?= isset($err['setuju']) ? ' merah' : '' ?>"><input type="checkbox" name="setuju" value="1" <?= old('setuju') ? 'checked' : '' ?>><span>Saya setuju dengan <a href="/syarat" class="merah tebal">Syarat Layanan</a> dan <a href="/syarat#privasi" class="merah tebal">Kebijakan Privasi</a> Irit.in.<?php if (isset($err['setuju'])): ?><br><b class="pesan-salah"><?= e($err['setuju']) ?></b><?php endif; ?></span></label>
    <button class="btn">Daftar</button>
  <?php else: ?>
    <?php partial('field', ['name' => 'identitas', 'label' => 'Nomor WhatsApp atau email', 'value' => old('identitas'), 'ph' => '0812 3456 7890 / nama@email.com', 'attr' => 'autocomplete="username" required']); ?>
    <?php partial('field', ['name' => 'sandi', 'label' => 'Kata sandi', 'type' => 'password', 'ph' => 'Kata sandimu', 'attr' => 'autocomplete="current-password" required']); ?>
    <a href="/lupa-sandi" class="tautan" style="align-self: flex-end">Lupa kata sandi?</a>
    <button class="btn">Masuk</button>
  <?php endif; ?>
  <a href="/beranda" class="tautan" style="align-self: center">Lihat-lihat dulu tanpa akun</a>
  <p class="petunjuk" style="text-align: center">Akun baru dibutuhkan saat kamu memesan.</p>
  <?php if (config('otp_demo', config('debug')) && !$daftar): ?>
    <div class="kabar info"><?= icon('info', 18) ?><span>Akun contoh: pembeli <b>0812 3456 7890</b> / <b>nova12345</b>, mitra <b>0812 0000 0001</b> / <b>mitra12345</b>.</span></div>
  <?php endif; ?>
</form>
