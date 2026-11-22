# Kedai Kopi Senja

Sistem informasi manajemen kafe untuk mengelola bahan baku, menu, resep, persediaan, pesanan, dan laporan penjualan

## 1. Ringkasan

Kedai Kopi Senja merupakan aplikasi manajemen kafe untuk membantu pengelolaan operasional, khususnya pesanan dan persediaan bahan baku

Aplikasi memiliki dua platform:

- Web Desktop: Digunakan Kasir dan Manajer untuk menjalankan operasional kafe
- Android APK: Digunakan Pelanggan untuk registrasi, login, pemesanan, dan memantau pesanan

Stok bahan baku dihitung berdasarkan resep setiap menu dan otomatis berkurang ketika pesanan dibuat. Sistem juga menyediakan perhitungan HPP, margin, dan laporan penjualan

## 2. Teknologi

| Bagian            | Teknologi                               |
| ----------------- | --------------------------------------- |
| Backend           | PHP, Laravel 13                         |
| Web               | Blade, Filament 5, Tailwind CSS 4       |
| Mobile Frontend   | Ionic React, TypeScript, Tailwind CSS 4 |
| Mobile Runtime    | Capacitor                               |
| Database          | MySQL                                   |
| Build APK         | Gradle                                  |

## 3. Cara Menjalankan Server (Laravel)

Source code backend dan web berada di folder `web/`

**Persyaratan:** PHP, Composer, MySQL, Node.js, dan NPM

### A. Instalasi

Clone repository dan masuk ke folder web:

```bash
git clone https://github.com/Gatoott/ujikom-cafe.git
cd ujikom-cafe/web
```

Instal dependency dan konfigurasi aplikasi:

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Konfigurasi .env:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kedai-kopi-senja
DB_USERNAME=root
DB_PASSWORD=
```

Tambahkan konfigurasi Supplier:

```env
LAYANAN_URL=
LAYANAN_API_KEY=
```

Jalankan migrasi, seeder akun, dan build aset:

```bash
php artisan migrate --seed
npm run build
```

### B. Impor Data Awal

Impor dilakukan melalui fitur Import pada halaman pengelolaan data di web. Proses ini menggunakan Laravel Queue

1. Pastikan `QUEUE_CONNECTION=database` sudah diatur pada `.env`
2. Jalankan server pada terminal pertama:

```bash
php artisan serve --host=0.0.0.0
```

3. Jalankan queue worker pada terminal kedua:

```bash
php artisan queue:work
```

4. Login sebagai Manajer, kemudian unggah CSV melalui halaman yang sesuai

| File CSV    | Halaman           |
| ----------- | ----------------- |
| `bahan.csv` | Kelola Bahan Baku |
| `menu.csv`  | Kelola Menu       |
| `resep.csv` | Kelola Resep      |

File CSV tersedia di `web/database/data/Data_Awal/`

Biarkan server dan queue worker tetap berjalan selama proses impor

### C. Seeder Data Demo

Setelah seluruh data awal berhasil diimpor, jalankan:

```bash
php artisan db:seed --class=StokDemoSeeder
```

Seeder ini menyiapkan stok Susu UHT sesuai kebutuhan demonstrasi

## 4. Cara Memasang dan Membangun APK

Source code Android berada di `mobile/`, sedangkan APK siap instalasi berada di `apk/`

### A. Konfigurasi API

Masuk ke folder mobile dan instal dependency:

```bash
cd mobile
npm install
cp .env.example .env
```

Atur alamat server pada `.env`:

```env
VITE_API_URL=http://IP_SERVER:8000/api
```

Ganti IP_SERVER dengan alamat IP perangkat yang menjalankan Laravel.

### B. Build APK

Jika ingin menggunakan alamat API baru atau membangun ulang aplikasi:

```bash
ionic build
npx cap sync android
cd android
./gradlew assembleDebug
```

Hasil build tersedia di:

```text
mobile/android/app/build/outputs/apk/debug/
```

### C. Instalasi

APK yang sudah tersedia di folder `apk/` dapat langsung dipasang pada perangkat Android 8.0 atau lebih baru, selama alamat API di dalamnya dapat dijangkau

Perubahan alamat API memerlukan build ulang APK

## 5. Akun Uji

| Peran     | Username / Nomor HP | Password  |
| --------- | ------------------- | --------- |
| Manajer   | manager             | manager   |
| Kasir     | kasir               | kasir     |
| Pelanggan | 0891234567          | pelanggan |

## 6. Letak Berkas

Lokasi berikut ditulis relatif terhadap root repository

| Kebutuhan               | Lokasi                               |
| ----------------------- | ------------------------------------ |
| Source code Web dan API | `web/`                               |
| Data awal CSV           | `web/database/data/Data_Awal/`       |
| Data seeder CSV         | `web/database/data/Data_Seeder_CSV/` |
| Source code Android     | `mobile/`                            |
| APK                     | `apk/`                               |
| ERD                     | `docs/erd`                           |
| Class Diagram           | `docs/uml`                           |

## 7. Keputusan Implementasi

| Topik                        | Keputusan                                                                  |
| ---------------------------- | -------------------------------------------------------------------------- |
| Format dan validasi nomor HP | Menggunakan string, diawali 08, hanya angka, dan panjang 10–15 digit       |
| Nomor meja                   | Satu meja dapat digunakan beberapa pelanggan                               |
| Reset password               | Password sementara menggunakan format CAFE-XXXX dengan empat karakter acak |
| Penghapusan data             | Bahan, menu, dan resep tidak dapat dihapus                                 |
| Pengelolaan bahan            | Hanya nama, satuan, dan batas minimum yang dapat diedit                    |

### Penanganan Data Awal

- Satuan dinormalisasi menjadi gram (g), mililiter (ml), dan pieces (pcs)
- Kilogram dikonversi ke gram dan liter ke mililiter. Harga disesuaikan dengan satuan dasar
- Nama bahan dianggap sama apabila hanya berbeda kapitalisasi atau spasi di awal dan akhir
- Nama kategori dicocokkan tanpa membedakan huruf besar dan kecil
- Nama bahan pada resep dicocokkan secara tepat atau dengan toleransi kesalahan maksimal satu karakter
- Resep dengan bahan yang tidak ditemukan atau resep duplikat ditolak
- Batas minimum stok awal ditetapkan sebesar 0

## 8. Lembar Self-Check

Klaim diisi berdasarkan pengujian aplikasi yang telah dilakukan

| No. | Butir Penerimaan                                  | Klaim | Langkah Uji                                                                                                   |
| --- | ------------------------------------------------- | ----- | ------------------------------------------------------------------------------------------------------------- |
| 1   | Kelola bahan, menu, dan resep                     | Ya    | Menambah, melihat, dan mengubah bahan, menu, serta resep lalu menguji validasi dan penonaktifan menu          |
| 2   | Stok masuk dan batas minimum bahan                | Ya    | Menambah stok satu bahan dan memeriksa dashboard serta laporan saat stok mencapai batas minimum               |
| 3   | Pesanan multi-item dan pengurangan stok           | Ya    | Membuat pesanan dengan beberapa menu dan memeriksa pengurangan stok sesuai resep serta jumlah porsi           |
| 4   | Validasi kekurangan stok gabungan                 | Ya    | Memesan beberapa menu dengan bahan yang sama untuk menguji jumlah kebutuhan gabungan terhadap stok            |
| 5   | Status menu otomatis Habis                        | Ya    | Mengurangi stok sampai tidak cukup untuk satu porsi lalu memeriksa status menu otomatis menjadi Habis         |
| 6   | Status pesanan dan pembatalan                     | Ya    | Mengubah status pesanan dan membatalkan pesanan melalui akun Kasir                                            |
| 7   | Struk, service charge, pajak, dan snapshot harga  | Ya    | Memeriksa subtotal, service 5%, pajak 10%, total, diskon, dan snapshot harga pada struk                       |
| 8   | Perhitungan HPP dan margin                        | Ya    | Menghitung HPP dari harga bahan dan resep, lalu memeriksa hasil margin penjualan                              |
| 9   | Laporan dan pembatasan hak akses                  | Ya    | Menguji laporan dengan filter tanggal serta hak akses setiap role akun                                       |
| 10  | Impor dan normalisasi data CSV                    | Ya    | Mengimpor CSV dan menguji perbedaan huruf besar atau kecil, spasi, serta typo satu karakter pada nama data              |
| 11  | Integrasi Supplier dan fallback harga             | Ya    | Memperbarui harga melalui Supplier lalu menguji fallback menggunakan harga terakhir beserta tanggal pembaruan |
| 12  | Registrasi, login, dan pengelolaan akun pelanggan | Ya    | Mencoba registrasi, login, ganti password, reset password oleh Kasir, dan logout                              |
| 13  | Pemesanan melalui APK                             | Ya    | Memesan melalui APK lalu memeriksa masuknya pesanan ke database dan antrean Kasir                             |
| 14  | Pemantauan status dan struk melalui APK           | Ya    | Memeriksa status dan struk melalui akun pelanggan serta memastikan pesanan pelanggan lain tidak dapat dibuka  |

### Fitur Opsional

| No. | Fitur                                                                                      | Dikerjakan |
| --- | ------------------------------------------------------------------------------------------ | ---------- |
| O1  | Ukuran Reguler dan Large                                                                   | Tidak      |
| O2  | Promo Happy Hour (diskon 20% untuk item kategori Minuman pukul 14.00 sampai sebelum 16.00) | Ya         |
| O3  | Penyesuaian stok karena bahan rusak atau opname                                            | Tidak      |
| O4  | Laporan jam ramai                                                                          | Tidak      |
| O5  | Reset password melalui email                                                               | Tidak      |

## 9. Belum Selesai / Keterbatasan

- Stok masuk hanya mencatat satu jenis bahan dalam setiap transaksi
- Antrean pesanan dari APK muncul setelah Kasir melakukan refresh
- Perubahan status pesanan tidak diperbarui secara real-time pada halaman struk. Pelanggan perlu membuka kembali halaman Riwayat untuk melihat status terbaru

## 10. Referensi dan Bantuan

- Dokumentasi resmi Laravel, Filament, Ionic, dan Capacitor
- GitHub untuk penyimpanan kode
- AI sebagai alat bantu untuk memahami konsep, melakukan debugging, mencari alternatif solusi, serta memeriksa kesesuaian implementasi kode dengan ketentuan soal. Setiap saran disesuaikan dengan kebutuhan aplikasi, dipahami, dan diuji kembali secara mandiri
