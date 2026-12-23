<?php
// Salin file ini menjadi config.php lalu sesuaikan isinya.
// Di hosting (mis. Vercel), pengaturan diambil dari environment variable:
//   DATABASE_URL  = postgres://user:password@host/dbname?sslmode=require  (dari Neon / penyedia PostgreSQL)
//   APP_DEBUG     = 0 untuk produksi (error PHP disembunyikan)
//   OTP_DEMO      = 1 selama OTP WhatsApp masih simulasi (kode tampil di layar)
//   NOVA_AI_PROVIDER, NOVA_AI_KEY = kunci Irit AI (opsional)
// Koneksi langsung (unpooled) dipakai lebih dulu: pengaturan zona waktu per koneksi tetap berlaku.
$dbUrl = getenv('DATABASE_URL_UNPOOLED') ?: (getenv('DATABASE_URL') ?: (getenv('POSTGRES_URL') ?: ''));
$u = $dbUrl !== '' ? parse_url($dbUrl) : [];
parse_str($u['query'] ?? '', $q);
$env = fn (string $k, $d) => getenv($k) === false || getenv($k) === '' ? $d : getenv($k);
return [
    'app_name' => 'Irit.in',
    'app_url'  => 'http://localhost:8000',   // tanpa garis miring di akhir
    'timezone' => 'Asia/Jakarta',

    // Mode pengembangan: kode OTP ditampilkan di layar, error PHP ditampilkan.
    // Ubah ke false saat aplikasi dipakai sungguhan.
    'debug' => (bool) (int) $env('APP_DEBUG', '1'),

    // Kode OTP ditampilkan di layar (selama pengiriman WhatsApp masih simulasi).
    'otp_demo' => (bool) (int) $env('OTP_DEMO', '1'),

    'db' => $u ? [
        'host'     => $u['host'] ?? '127.0.0.1',
        'port'     => (int) ($u['port'] ?? 5432),
        'name'     => ltrim($u['path'] ?? '/iritin', '/'),
        'user'     => urldecode($u['user'] ?? 'postgres'),
        'password' => urldecode($u['pass'] ?? ''),
        'sslmode'  => $q['sslmode'] ?? 'require',
    ] : [
        'host'     => '127.0.0.1',
        'port'     => 5432,
        'name'     => 'iritin',
        'user'     => 'postgres',
        'password' => 'postgres',
    ],

    // Komisi Irit.in dari setiap penjualan mitra (persen)
    'commission_pct' => 12,

    // Lama waktu bayar QRIS (menit)
    'qris_minutes' => 15,

    // Irit AI sungguhan (bisa ditanya apa saja). Pilih penyedia: 'gemini' (ada kuota gratis, kunci dari
    // https://aistudio.google.com/apikey), 'claude', atau 'openai' (atau layanan lain yang kompatibel OpenAI: isi base_url).
    // Model boleh dikosongkan: untuk Gemini, model "flash" terbaru dipilih otomatis.
    // Cara termudah: buat file config/ai-lokal.txt berisi baris 1 = penyedia, baris 2 = API key.
    'ai' => [
        'provider' => getenv('NOVA_AI_PROVIDER') ?: '',
        'key'      => getenv('NOVA_AI_KEY') ?: '',
        'model'    => '',
        'base_url' => '',
    ],

    // (Versi lama, tetap didukung) API key Claude langsung.
    // Kosongkan untuk memakai aturan bawaan (tetap berfungsi tanpa internet).
    'anthropic_api_key' => getenv('ANTHROPIC_API_KEY') ?: '',
    'anthropic_model'   => 'claude-sonnet-5-5',
];
