# Lootify

Lootify adalah etalase marketplace akun game berbasis Laravel. Pengunjung dapat mencari akun, memfilter berdasarkan game, mengurutkan harga atau tanggal, dan membuka halaman detail akun.

## Menjalankan aplikasi

Pastikan PHP dan ekstensi SQLite aktif. Di instalasi XAMPP Windows, jalankan perintah berikut dari folder proyek:

```powershell
C:\xampp\php\php.exe artisan migrate --seed
C:\xampp\php\php.exe artisan serve
```

Buka alamat yang ditampilkan Artisan, biasanya `http://127.0.0.1:8000`.

Untuk mengulang data contoh:

```powershell
C:\xampp\php\php.exe artisan db:seed
```

## Isi MVP

- Halaman marketplace responsif dengan pencarian akun.
- Filter berdasarkan game dan pengurutan populer, terbaru, atau harga.
- Halaman detail dengan rank, level, koleksi, platform, dan informasi seller.
- Data contoh akun disimpan melalui migration dan database seeder.

Gambar katalog menggunakan URL Unsplash, jadi perlu koneksi internet agar gambar tampil. Data seller dan listing yang tersedia adalah contoh untuk pengembangan; integrasi autentikasi, pembayaran, dan transaksi belum termasuk.

## Pengujian

```powershell
C:\xampp\php\php.exe artisan test
```
