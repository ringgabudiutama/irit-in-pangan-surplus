<?php
// Hiasan daun (selaras dengan logo). $warna, $urat, $kelas
$warna = $warna ?? '#13513D'; $urat = $urat ?? '#0B3B2C'; $kelas = $kelas ?? 'hias-daun';
?>
<svg class="<?= e($kelas) ?>" viewBox="0 0 420 420" aria-hidden="true" focusable="false"><g transform="rotate(38 220 200)"><path d="M220 35C370 127 343 312 220 365C97 312 70 127 220 35Z" fill="<?= $warna ?>"/><path d="M220 75V405" stroke="<?= $urat ?>" stroke-width="8" stroke-linecap="round" fill="none"/><path d="M220 174Q272 150 313 117M220 174Q168 150 127 117M220 240Q272 216 313 183M220 240Q168 216 127 183M220 299Q268 277 304 247M220 299Q172 277 136 247" stroke="<?= $urat ?>" stroke-width="5" stroke-linecap="round" fill="none"/></g><g transform="rotate(-28 90 330)"><path d="M90 255C156 286 150 371 90 405C30 371 24 286 90 255Z" fill="<?= $warna ?>"/><path d="M90 273V423" stroke="<?= $urat ?>" stroke-width="5" stroke-linecap="round" fill="none"/></g></svg>
