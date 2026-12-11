# Warung Digital Pidie

Marketplace untuk mempertemukan pembeli dengan UMKM lokal Kabupaten Pidie.

## Dokumen proyek

- [Analisis kebutuhan dan SRS](./Analisis_Kebutuhan.md)
- [Desain UI/UX, wireframe, mockup, dan prototype](./Desain_UI_UX.md)
- [Diagram sistem](./DOKUMENTASI_DIAGRAM.md)
- [Source code, database SQL, dan repository](./PENGEMBANGAN_APLIKASI.md)
- [Laporan Pengujian Sistem dan Black Box](./Pengujian_Sistem.md)
- [Laporan Aplikasi Final, akun demo, dan video demonstrasi](./Aplikasi_Final.md)
- [Laporan Akhir lengkap (Markdown)](./Laporan_Akhir.md)
- [Laporan Akhir lengkap (PDF)](./Laporan_Akhir.pdf)

## Menjalankan secara lokal

Prasyarat: PHP 8.1+, Composer, Node.js, dan MySQL (atau SQLite untuk pengembangan cepat).

```bash
composer install
copy .env.example .env
php artisan key:generate
```

Untuk MySQL/XAMPP, buat database `warung_digital_pidie` lalu ubah koneksi di `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=warung_digital_pidie
DB_USERNAME=root
DB_PASSWORD=
```

Migrasikan dan isi katalog contoh, kemudian jalankan aplikasi:

```bash
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
php artisan serve
```

Buka `http://127.0.0.1:8000`. Gambar katalog contoh memakai URL gambar eksternal; unggahan lokal disimpan di `storage/app/public`.
Isi `WDP_CONTACT_EMAIL`, `WDP_CONTACT_WHATSAPP`, `WDP_INSTAGRAM_URL`, dan `WDP_FACEBOOK_URL` di `.env` untuk mengaktifkan tautan kontak dan media sosial pada footer.

### Foto unggahan saat hosting

Penyimpanan lokal `public` cocok untuk pengembangan, tetapi tidak menjamin foto tetap tersedia pada hosting yang instance-nya dapat berganti. Foto produk, profil, dan logo/banner toko memakai disk unggahan. Bukti pengiriman dapat dipisahkan ke disk privat agar tidak bisa diakses langsung sebagai gambar publik.

```dotenv
UPLOAD_DISK=s3
SHIPPING_PROOF_DISK=...
AWS_ACCESS_KEY_ID=...
AWS_SECRET_ACCESS_KEY=...
AWS_DEFAULT_REGION=...
AWS_BUCKET=...
AWS_URL=https://alamat-publik-bucket-atau-cdn
AWS_ENDPOINT=https://endpoint-s3
AWS_USE_PATH_STYLE_ENDPOINT=false
AWS_DEFAULT_VISIBILITY=public
```

`AWS_ENDPOINT` hanya diperlukan untuk layanan S3-compatible yang membutuhkannya. Atur akses baca publik hanya untuk folder `products/`, `stores/`, dan `profile-photos/`; jangan buka folder `shipping-proofs/`. Set `SHIPPING_PROOF_DISK` ke disk privat yang persisten (misalnya `s3` atau volume Wasmer `shipping-proofs`). Bukti pengiriman disajikan melalui route aplikasi yang memeriksa hak akses. Simpan kredensial sebagai secret hosting, jangan masukkan ke Git. `PRODUCT_IMAGE_DISK` lama tetap didukung sebagai fallback jika `UPLOAD_DISK` belum diatur.

Sebelum beralih dari lokal, salin unggahan lama ke bucket dengan mempertahankan struktur folder agar path di database tetap cocok:

```bash
aws s3 sync storage/app/public s3://NAMA_BUCKET
aws s3 sync storage/app/shipping-proofs s3://NAMA_BUCKET/shipping-proofs
```

Untuk layanan S3-compatible, tambahkan `--endpoint-url https://ENDPOINT`. Pastikan penyalinan selesai sebelum deploy dengan `UPLOAD_DISK=s3`; file lokal tidak dipindahkan otomatis.

#### Shared hosting / cPanel dengan disk lokal

Jika hosting menyimpan file secara persisten dan mengizinkan symbolic link, gunakan `UPLOAD_DISK=public`. Atur `APP_URL` ke domain produksi (misalnya `https://tokoku.example`) dan pertahankan `FILESYSTEM_DISK=local`; aplikasi menggunakan `UPLOAD_DISK` khusus untuk foto unggahan. URL disk `public` dibuat relatif sebagai `/storage/...`, sehingga tidak mengunci URL ke `localhost` atau `127.0.0.1`.

Setelah deploy:

1. Salin seluruh file lama dari `storage/app/public` komputer lokal ke `storage/app/public` di server, dengan struktur folder dan kapitalisasi nama file tetap sama. Database hanya menyimpan path, bukan isi file foto.
2. Pastikan document root domain menunjuk ke folder `public` Laravel. Dari terminal cPanel di root proyek, jalankan `php artisan storage:link`.
3. Jika cPanel memakai `public_html` sebagai document root terpisah, tautan harus berada di document root yang benar: `public_html/storage` harus menunjuk ke `storage/app/public` proyek. Buat tautan dari cPanel Terminal atau minta bantuan penyedia hosting; jangan mengganti file/folder `storage` yang sudah ada tanpa memeriksanya.
4. Jalankan `php artisan optimize:clear`, lalu uji URL `https://domain-anda/storage/products/nama-file.jpg` di browser.

Jika symlink dilarang, jangan membuat route/script publik sementara untuk mengekspos folder storage. Gunakan disk S3-compatible persisten seperti konfigurasi di atas, atau minta penyedia hosting mengaktifkan symlink. Folder `shipping-proofs/` berisi file privat dan tidak boleh dibuat dapat diakses publik.

### Deploy ke Wasmer

Repositori menyediakan `wasmer.toml` untuk PHP 8.3.4 dan `app.yaml.example` untuk Edge. Sebelum deploy:

1. Salin `app.yaml.example` menjadi `app.yaml`. Isi `owner` dan `APP_URL` dengan namespace dan domain Wasmer Anda.
2. Pertahankan `UPLOAD_DISK=public` dan `SHIPPING_PROOF_DISK=shipping-proofs`. Manifest memasang volume persisten Wasmer terpisah pada `/app/storage/app/public` untuk foto publik dan `/app/storage/app/shipping-proofs` untuk bukti privat. Jangan mengandalkan filesystem sementara aplikasi.
3. Pastikan secret `APP_KEY` tersedia di pengaturan app Wasmer. Kredensial database dibuat oleh capability MySQL Wasmer; aplikasi membaca `DB_NAME` dan `DB_USERNAME` yang disediakan platform.
4. Build aset dengan `npm ci && npm run build`, lalu deploy dari root proyek menggunakan `wasmer deploy --publish-package`. `wasmer.toml` memakai daftar putih `[fs]`: hanya kode Laravel, `vendor/`, migrasi, `public/build`, dan `public/images` yang dipetakan. Folder lain seperti `.git`, `node_modules`, `tests`, `docs`, SQL lokal, unggahan lokal, dan cache runtime tidak masuk paket. Jangan mengubahnya menjadi pemetaan seluruh root (`"/app/" = "."`).
5. Migrasi skema dijalankan oleh job `php artisan migrate --force` pada manifest. Untuk membawa data lama, impor data hanya ke database tujuan yang telah dipastikan kosong atau telah dicadangkan. Jangan mengimpor dump skema penuh ke database yang sudah memiliki tabel/migrasi.
6. Untuk memindahkan foto lama satu kali, deploy volume dahulu, aktifkan akses S3 volume lewat `wasmer app volume enable-s3`, lalu unggah isi `storage/app/public` dengan struktur folder yang sama. Route `/storage/...` hanya menyajikan folder foto publik dan tidak menyajikan `shipping-proofs`. Setelah selesai, matikan lagi akses S3 volume bila tidak diperlukan. Akses tulis aplikasi berjalan melalui mount volume, bukan melalui credential S3.

`wasmer.toml` menjalankan PHP dengan `server.php` sebagai router. Router ini memastikan permintaan foto yang belum ada di symlink storage tetap masuk ke route Laravel `/storage/...`, bukan langsung mendapat 404 dari server PHP.

Dokumentasi resmi Wasmer menjelaskan pemetaan folder di `[fs]`, tetapi tidak mendokumentasikan sintaks `exclude` atau file `.wasmerignore`. Karena itu daftar putih pemetaan di atas dipakai agar file yang tidak diperlukan tidak dikemas. Lihat [Wasmer manifest: filesystem mappings](https://docs.wasmer.io/registry/manifest#fs).

Database dan volume pada konfigurasi contoh berada di region `fr-roub1`, yang dapat menambah latensi bagi pengguna di Pidie. Volume Wasmer hanya untuk berkas; database tetap menggunakan MySQL terkelola.

## Akun demo lokal

Seeder membuat akun demo dengan kata sandi `password`:

- Admin: `admin@warungpidie.test`
- Penjual: `umkm@warungpidie.test`
- Pembeli: `pembeli@warungpidie.test`

Akun pembeli dapat dibuat dari halaman Daftar. Jangan gunakan akun demo atau kata sandi tersebut di server publik.

## Fitur saat ini

- Halaman beranda, katalog dengan pencarian/filter/pengurutan/paginasi, detail produk, dan halaman toko.
- Registrasi pembeli/penjual, login, logout, serta dashboard berdasarkan peran.
- Akun pembeli mencakup profil/foto, perubahan dan reset kata sandi, alamat utama, statistik, filter pesanan, pembatalan pesanan yang belum diproses, serta konfirmasi pesanan diterima.
- Penjual dapat membuat toko dan melakukan CRUD produk termasuk unggah gambar.
- Keranjang tersimpan per pengguna; checkout memvalidasi dan mengunci stok, membuat pesanan serta catatan pembayaran, dan menyimpan alamat pengiriman.
- Pembeli dapat menyimpan favorit dan mengulas produk setelah pesanan berstatus selesai.
- Penjual dapat memperbarui pemenuhan produknya; admin dapat mengelola pengguna, katalog, kategori, toko, pesanan, ulasan, dan status pembayaran.
- Seeder berisi kategori, toko, dan produk contoh; menambahkan alamat contoh pada akun pembeli yang sudah ada, dan tidak membuat transaksi fiktif.

Reset kata sandi mengirim email melalui konfigurasi mail Laravel. Atur kredensial mail di `.env` untuk mengaktifkan pengiriman di lingkungan operasional.

Pembayaran transfer dan dompet digital dicatat untuk konfirmasi manual; gerbang pembayaran dan integrasi jasa kurir eksternal belum tersedia.
