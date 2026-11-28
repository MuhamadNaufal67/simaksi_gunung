# Deploy SIMAKSI Gunung ke Vercel + Neon

Panduan untuk pemilik repo. Berkas ini hanya berisi **nama** variabel. Nilai rahasia disimpan di Vercel dan pengelola sandi, tidak pernah di Git.

Runtime: `vercel-php@0.8.0` (PHP komunitas), region `sin1`. Database: Neon Postgres. Upload foto identitas: Neon Object Storage (S3-compatible).

## 1. Sebelum deploy pertama

Deploy pertama project baru di Vercel **otomatis menjadi production**. Isi semua env di bawah sebelum deploy pertama.

1. Vercel → Project → Settings → Deployment Protection: pilih **Standard Protection** (production publik, preview terlindungi).
2. Isi semua env di bagian 2 untuk environment Production (dan Preview bila perlu).
3. Neon: siapkan database (URL pooled dan direct) dan bucket upload dengan akses `public_read`.
4. Google OAuth: tambahkan redirect URI `https://<domain-simaksi>/auth/google/callback`.
5. Ganti kunci Google Maps lama yang pernah bocor di riwayat Git, lalu batasi kunci baru dengan HTTP referrer dan daftar API.

## 2. Variabel lingkungan (nama saja)

Sudah diisi di `vercel.json`, tidak perlu diisi lagi: `APP_ENV=production`, `APP_DEBUG=false`, `APP_*_CACHE` (ke `/tmp`), `VIEW_COMPILED_PATH=/tmp`, `LOG_CHANNEL=stderr`, `SESSION_DRIVER=database`, `SESSION_SECURE_COOKIE=true`, `CACHE_STORE=database`, `QUEUE_CONNECTION=sync`.

Diisi di Vercel:

| Kelompok | Nama variabel |
|---|---|
| Aplikasi | `APP_NAME`, `APP_KEY`, `APP_URL`, `APP_TIMEZONE` (mis. `Asia/Jakarta`) |
| Database | `DB_CONNECTION=pgsql`, `DB_URL` (pooled, sertakan `?sslmode=require`), `DB_DIRECT_URL` (direct, untuk migrasi) |
| Upload | `UPLOAD_DRIVER=s3`, `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY`, `AWS_DEFAULT_REGION`, `AWS_BUCKET`, `AWS_URL` (`<endpoint>/<bucket>`), `AWS_ENDPOINT_URL_S3`, `AWS_USE_PATH_STYLE_ENDPOINT=true` |
| Midtrans (sandbox) | `MIDTRANS_MERCHANT_ID`, `MIDTRANS_CLIENT_KEY`, `MIDTRANS_SERVER_KEY`, `MIDTRANS_IS_PRODUCTION=false`, `MIDTRANS_IS_SANITIZED`, `MIDTRANS_IS_3DS` |
| Google | `GOOGLE_MAPS_KEY`, `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`, `GOOGLE_REDIRECT_URI` |
| Integrasi peminjaman | `WEBHOOK_SECRET`, `SIMAKSI_API_TOKEN`, `PEMINJAMAN_API_URL`, `PEMINJAMAN_BASE_URL`, `SIMAKSI_WEBHOOK_URL` |
| Email | `MAIL_MAILER=log` |
| Seeder demo | `DEMO_USER_EMAIL`, `DEMO_USER_PASSWORD`, `DEMO_ADMIN_EMAIL`, `DEMO_ADMIN_PASSWORD` |
| Opsional | `DOMPDF_TMP` (default direktori temp sistem), `DB_SSLMODE` (default `require` untuk `pgsql_direct`) |

Catatan:
- `WEBHOOK_SECRET` di SIMAKSI harus **sama nilainya** dengan `APP_WEBHOOK_SECRET` di layanan peminjaman. Jangan pakai ulang string dari berkas `test_*.php` lama, karena string itu dianggap bocor.
- `UPLOAD_DRIVER` kosong berarti disk lokal. Di Vercel upload akan gagal tanpa `UPLOAD_DRIVER=s3`.

## 3. Alamat webhook (penting)

`routes/api.php` **tidak dimuat** aplikasi. Webhook status peminjaman hanya ada di `routes/web.php`, tanpa awalan `/api`:

- Di layanan **peminjaman**: `SIMAKSI_WEBHOOK_URL=https://<domain-simaksi>/webhooks/peminjaman-status`
- Di **SIMAKSI**: isi juga `SIMAKSI_WEBHOOK_URL` dengan alamat yang sama. Nilai bawaannya di `config/services.php` memakai `/api/webhooks/...`, yang akan 404.

Webhook ini dikecualikan dari CSRF dan diautentikasi dengan header `X-Webhook-Signature` (HMAC sha256 atas body JSON dengan `WEBHOOK_SECRET`).

## 4. Migrasi dan seed (dari komputer pemilik)

Jalankan dengan `DB_DIRECT_URL` milik Neon di shell lokal (jangan ditulis ke berkas yang di-commit):

```
php artisan migrate --database=pgsql_direct --force
php artisan db:seed --class=DemoSeeder --database=pgsql_direct --force
```

`DemoSeeder` aman dijalankan ulang: katalog gunung dan rute hanya diisi saat tabel kosong, dan akun demo di-upsert berdasarkan email. Seeder ini gagal (tanpa membuat akun) jika `DEMO_*_PASSWORD` kosong. Ia tidak memanggil `AdminSeeder`, `UserSeeder`, atau `PembayaranSeeder`, yang berisi kata sandi tertulis di kode. Jangan jalankan `DatabaseSeeder` di Neon.

## 5. Batasan demo

- **Upload gambar gunung oleh admin tidak didukung.** `Admin/GunungController` menulis ke `public/images/gunung`, yang read-only di Vercel. Gambar bawaan tetap tampil.
- **Email tidak terkirim.** `MAIL_MAILER=log`, email hanya masuk log.
- **Status pembayaran mungkin tidak berubah otomatis.** `POST /midtrans/callback` ada di dalam grup `auth`, jadi notifikasi server-ke-server Midtrans tidak lolos autentikasi. Memperbaikinya mengubah logika bisnis dan butuh persetujuan terpisah.
- **Fitur anggota pendakian dan kebutuhan alat tidak punya rute.** `AnggotaPendakianController` dan `KebutuhanAlatController` tidak terdaftar di `routes/web.php`, jadi halamannya tidak bisa dibuka.
- **Halaman lupa sandi, reset sandi, dan verifikasi email tidak aktif.** `routes/auth.php` (scaffolding Breeze) sengaja tidak dimuat.
- Pengunjung bisa mengubah data demo. Jalankan ulang `DemoSeeder` untuk memulihkan akun demo.
- Cold start Neon sekitar 2,5 detik pada permintaan pertama setelah idle.

## 6. Setelah deploy: periksa

- [ ] URL production membalas 200 dan berstyle. URL preview meminta login Vercel.
- [ ] `GET /up` membalas 200.
- [ ] Register dan login. Daftar gunung dan rute tampil.
- [ ] Form pendaftaran dengan upload PNG di bawah 2 MB berhasil. Foto tampil lewat tautan di halaman detail admin.
- [ ] Pilih sewa alat di form: daftar alat muncul (CORS layanan peminjaman benar), dan peminjaman terbentuk di layanan peminjaman.
- [ ] Verifikasi peminjaman oleh admin di layanan peminjaman: status tampil di SIMAKSI (webhook dan polling).
- [ ] Bayar Midtrans sandbox: halaman Snap terbuka. Catat perilaku status pembayaran apa adanya.
- [ ] **Cek GD untuk DomPDF:** unduh satu PDF pendaftaran yang punya foto identitas. Jika foto tidak tampil atau muncul error, runtime belum menyediakan ekstensi GD.
- [ ] Waktu tampil WIB.
- [ ] `git log -p`: tidak ada `.env`, kunci privat, atau nilai rahasia baru.
- [ ] Database demo tidak berisi data pribadi sungguhan.

## 7. Risiko teknis yang perlu dicek saat deploy

- `composer.lock` memuat `symfony/filesystem` v8 (turunan `aws/aws-sdk-php`) yang butuh **PHP 8.4.1 atau lebih baru**. Pastikan runtime `vercel-php@0.8.0` memakai PHP 8.4.x.
- `.vercelignore` mengecualikan `/vendor`, dengan anggapan `vercel-php` menjalankan `composer install` saat build. Jika build gagal karena `vendor/autoload.php` hilang, hapus baris itu.
- `vercel-php` adalah runtime komunitas yang repo-nya sudah diarsipkan.
