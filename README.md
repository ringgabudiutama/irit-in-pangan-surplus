# Irit.in

![Irit.in](docs/gambar/sampul.jpg)

Aplikasi web tempat toko kelontong menjual pangan yang mendekati tanggal kedaluwarsa dengan harga lebih murah, dan mahasiswa di sekitar kampus mengambilnya sendiri di toko. Disiapkan untuk PKM-K 2027.

| | |
| --- | --- |
| **Peran** | Ketua tim, Full-stack, dan UI/UX |
| **Tim** | 5 mahasiswa |
| **Teknologi** | PHP native, PostgreSQL, JavaScript, Docker |
| **Tahun** | 2026–sekarang |

## Yang bisa dilakukan

- **Pembeli** mencari produk, bertanya ke Irit AI, membayar, lalu mengambil barang dengan kode QR atau PIN.
- **Toko** memindai barcode, memantau tanggal kedaluwarsa, dan mendapat saran potongan harga dari perkiraan laku.
- Produk yang lewat tanggal turun sendiri dari etalase.
- Bisa dipasang di HP seperti aplikasi biasa.

<p>
  <img src="docs/gambar/layar-1.jpg" width="24%" alt="Beranda pembeli">
  <img src="docs/gambar/layar-2.jpg" width="24%" alt="Halaman produk">
  <img src="docs/gambar/layar-3.jpg" width="24%" alt="Saran harga untuk toko">
  <img src="docs/gambar/layar-4.jpg" width="24%" alt="Laporan toko">
</p>

## Menjalankan di laptop

Butuh PHP 8.1 ke atas dan PostgreSQL 13 ke atas.

```bash
createdb -U postgres iritin
psql -U postgres -d iritin -f database/schema.sql
psql -U postgres -d iritin -f database/seed.sql
php -S localhost:8000 -t public public/index.php
```

Atur sandi database dulu di `config/config.php`. Pembayaran QRIS dan kode WhatsApp masih simulasi. Fitur lengkap, akun contoh, dan cara memasangnya online ada di [docs/PANDUAN.md](docs/PANDUAN.md).

## Perjalanan produk

[SELAGI](https://github.com/ringgabudiutama/selagi-pangan-surplus) (rencana bisnis), lalu [Panganova](https://github.com/ringgabudiutama/panganova-pangan-surplus) (tampilan dan sistem baru), lalu Irit.in.

## Pembuat

Ringga Budi Utama, mahasiswa D-IV Teknik Informatika Politeknik Negeri Malang.
[Portofolio](https://ringgabudiutama.vercel.app) | [LinkedIn](https://www.linkedin.com/in/ringgabudiutama) | [Email](mailto:ringgabudiutama819@gmail.com)
