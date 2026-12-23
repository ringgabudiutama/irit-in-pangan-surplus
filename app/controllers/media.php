<?php
declare(strict_types=1);

/** Foto profil, logo toko, dan foto produk yang diunggah (disimpan di database). */
function media_show(string $id): void
{
    $st = db()->prepare('SELECT mime, data FROM media WHERE id = ?');
    $st->execute([(int) $id]);
    $r = $st->fetch(PDO::FETCH_ASSOC);
    if (!$r) abort(404);
    $data = is_resource($r['data']) ? stream_get_contents($r['data']) : (string) $r['data'];
    header('Content-Type: ' . $r['mime']);
    header('Content-Length: ' . strlen($data));
    header('Cache-Control: public, max-age=31536000, immutable');
    header('X-Content-Type-Options: nosniff');
    echo $data;
}
