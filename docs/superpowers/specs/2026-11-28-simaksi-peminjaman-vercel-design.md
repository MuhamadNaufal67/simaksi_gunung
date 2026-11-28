# Design: Pindah SIMAKSI Gunung + Peminjaman Alat dari Railway ke Vercel + Neon

Tanggal: 2026-11-28 · Pemilik: Naufal (MuhamadNaufal67) · Status: **menunggu persetujuan**

Label keyakinan: [Pasti] terverifikasi dari kode/dokumentasi, [Kemungkinan Besar] masuk akal tapi belum diuji, [Menebak] perlu dicek saat pengerjaan.

## 1. Tujuan dan alasan

SIMAKSI Gunung (Laravel) dan layanan Peminjaman Alat (Laravel) saat ini berjalan di Railway dengan masa trial 30 hari. Setelah trial, plan Free hanya memberi kredit $1 per bulan dan layanan berhenti saat kredit habis. Tujuannya memindahkan keduanya ke hosting gratis yang tetap publik, seperti Tel-U Collab, supaya bisa dipasang sebagai kartu `live` di portofolio.

Berhasil jika:
- Dua URL Vercel publik, SIMAKSI dan Peminjaman, saling terhubung.
- Alur demo berjalan: login, pilih gunung dan rute, isi pendaftaran dan upload identitas, pilih sewa alat (data dari layanan peminjaman), bayar Midtrans sandbox, unduh PDF. Admin bisa melihat pendaftaran dan memverifikasi peminjaman.
- Semua data demo fiktif. Tidak ada rahasia di Git.

## 2. Sasaran, non-sasaran, anti-sasaran

Non-sasaran:
- Fitur komunitas (layanan Django `simaksi_community_django`) tidak ikut.
- Tidak ada Midtrans production, email nyata, atau redesain ulang.
- Data di Railway tidak dipindahkan.
- Logika bisnis tidak diubah.

Anti-sasaran (gagal walau secara teknis jalan):
- Data pribadi sungguhan (foto KTP/SIM) muncul di demo.
- Rahasia atau kunci ter-commit.
- Endpoint tulis terbuka tanpa autentikasi di internet publik.
- Perubahan masuk ke `master` tanpa review pemilik.

## 3. Kondisi saat ini (hasil pembacaan kode)

**SIMAKSI**, repo `MuhamadNaufal67/simaksi_gunung`, commit `b6d3d7f` (2026-09-01), 17 commit:
- [Pasti] Laravel 12, PHP ^8.2, MySQL, Blade + Bootstrap via CDN, Midtrans sandbox, DomPDF, Socialite (Google), Google Maps.
- [Pasti] Session, cache, dan queue memakai driver `database`, cocok untuk serverless.
- [Pasti] Aset Vite hanya dipakai `layouts/guest` (halaman lupa/reset password dan verifikasi email). Layout utama memakai CDN.
- [Pasti] Upload: `store(..., 'public')` dua kali di `PendaftaranController` dan dua kali di `AnggotaPendakianController`. Penghapusan lewat `Storage::disk('public')`. Gambar gunung oleh admin ditulis ke `public/images/gunung` (`Admin/GunungController`, `move()`). PDF membaca gambar lewat `public_path('storage/...')` (`pendaftaran/pdf.blade.php`). Tampilan admin memakai `asset('storage/...')`.
- [Pasti] Query `selectRaw('MIN(id_rute)...')` memakai `groupBy('nama_rute','harga')`, aman di Postgres. Tiga kolom `enum` ditangani Laravel.
- [Pasti] `POST /midtrans/callback` berada di dalam grup `auth`, jadi notifikasi server-ke-server Midtrans tidak bisa lolos autentikasi. Ini perilaku yang sudah ada, bukan akibat migrasi.
- [Pasti] `config/app.php` memakai timezone `UTC`.
- [Pasti] Ada seeder: Admin, User, Gunung, RutePendakian, KebutuhanAlat, Pembayaran, AnggotaPendakian.
- [Pasti] Riwayat Git berisi satu kunci Google API lama di `config/services.php` dan `admin/pendaftaran/show.blade.php`, sejak 2026-07-05. Sudah tidak ada di versi terbaru. Pemilik harus mengganti kuncinya (prasyarat, bagian 6).
- [Pasti] Folder lokal `C:\xampp9\htdocs\simaksi_gunung` bukan repo git. Isinya UI lama ditambah integrasi komunitas (30 berkas lokal-saja). Basis kerja adalah versi GitHub.

**Peminjaman Alat**, repo `MuhamadNaufal67/peminjaman-alat` (Private), commit `b3f6af0`:
- [Pasti] Laravel 12, Sanctum, 3 tabel data (alats, peminjamans, peminjaman_details) plus users dan token. Tipe kolom sederhana, aman di Postgres.
- [Pasti] Tampilan admin memakai CDN Tailwind. Tidak ada Vite dan tidak ada upload file.
- [Pasti] Web hanya untuk admin (`Gate admin`). Registrasi API selalu membuat role `pendaki`.
- [Pasti] Di `routes/api.php`, rute berikut di luar `auth:sanctum`: `apiResource alats` (termasuk tambah, ubah, hapus), `POST /peminjaman`, `PATCH /peminjaman/{id}/status`. `AlatController` tidak memeriksa auth.
- [Pasti] Nama env berbeda dari SIMAKSI: peminjaman memakai `APP_WEBHOOK_SECRET`, SIMAKSI memakai `WEBHOOK_SECRET`. Nilainya harus sama. `config/app.php` punya nilai default untuk secret ini.
- [Pasti] Tiga berkas `test_*.php` memuat string rahasia webhook yang tertulis langsung. Anggap bocor dan jangan dipakai ulang.
- [Pasti] Folder lokal `C:\xampp9\htdocs\peminjaman_alat` adalah salinan yang jalan di XAMPP. Jangan diubah.

**Pola dari Tel-U Collab** (dipakai ulang): `vercel-php@0.8.0` (komunitas, repo diarsipkan 2026-10-29), region `sin1`, `api/index.php` + `vercel.json`, direktori tulis diarahkan ke `/tmp`, Neon pooled untuk aplikasi dan direct untuk migrasi, Neon Object Storage path-style dengan `visibility => private` (ACL `public-read` ditolak 501), bucket `public_read`, Deployment Protection Standard (production publik, preview terlindungi). Pelajaran: deploy pertama project baru otomatis menjadi production; jangan cetak atau commit nilai rahasia; `.env.local` di-ignore secara eksplisit.

## 4. Pendekatan yang dipertimbangkan

| Pendekatan | Biaya | Kekurangan | Keputusan |
|---|---|---|---|
| A. Tetap di Railway Free | $0 | Layanan tidur, berhenti kalau $1 habis, dua layanan memakan kredit yang sama | Ditolak |
| **B. Vercel + Neon, dua project** | $0 | Runtime `vercel-php` komunitas, perlu penyesuaian upload dan PDF | **Dipilih pemilik** |
| C. Railway Hobby | $5/bulan | Tidak gratis | Ditolak |
| D. Tidak di-host, hanya screenshot/video | $0 | Tidak ada demo hidup | Cadangan |

## 5. Keputusan

Keputusan pemilik:
- Pendekatan B, deploy kedua layanan (SIMAKSI dan Peminjaman).
- Basis SIMAKSI adalah versi GitHub (redesain). Fitur komunitas tidak ikut.
- Kerja di klon baru: `Documents\PORTOFOLIO\simaksi_gunung` dan `Documents\PORTOFOLIO\peminjaman-alat`, branch `deploy-vercel`. `master`/`main` tidak disentuh.
- Claude tidak ditambahkan sebagai kontributor: tanpa trailer `Co-Authored-By`, tanpa collaborator.
- Folder `htdocs` dan zip-nya tidak dihapus.

Keputusan saya (ubah kalau tidak setuju):
- Upload SIMAKSI dialihkan lewat **konfigurasi** (`config/filesystems.php`, disk `public` bisa diganti driver via env), sehingga controller tidak berubah. Dua view diubah: `pendaftaran/pdf.blade.php` dan `admin/pendaftaran/show.blade.php`.
- Upload gambar gunung oleh admin **tidak didukung** di demo. Gambar bawaan (16 file, 6 MB) tetap tampil.
- DomPDF: folder font dan cache diarahkan ke `/tmp`, dan gambar identitas di PDF dimuat dari storage jarak jauh (cara persisnya diputuskan saat pengerjaan).
- Hasil build Vite untuk halaman guest di-commit (`public/build` dikeluarkan dari `.gitignore`), karena konfigurasi `builds` Vercel tidak menjalankan perintah build Node.
- Timezone lewat env `APP_TIMEZONE` (default `Asia/Jakarta`) di kedua layanan.
- Data demo: seeder Gunung, Rute, KebutuhanAlat (SIMAKSI) dan AlatSeeder (Peminjaman). Akun demo user publik dengan data fiktif. **Akun admin tidak dipublikasikan**, hanya dipegang pemilik.
- Kunci API peminjaman: `GET /alats` dan `GET /peminjaman/{id}/status` tetap publik karena dipakai SIMAKSI. `alats` (tambah, ubah, hapus), `POST /peminjaman`, dan `PATCH /peminjaman/{id}/status` dipindah ke `auth:sanctum`. `/register` diberi `throttle`.
- CORS peminjaman membatasi origin ke domain SIMAKSI, karena form SIMAKSI memanggil `/alats` langsung dari browser.
- Email tetap `log` (tidak terkirim).

## 6. Rencana kerja

**Prasyarat (pemilik):**
1. Ganti kunci Google Maps yang bocor dan buat yang baru dengan pembatasan HTTP referrer dan API.
2. Pastikan `peminjaman-alat` Private.
3. Neon: dua database (atau branch) baru dan bucket baru untuk upload SIMAKSI. Cek batas plan gratis di console.
4. Dua project Vercel kosong (region `sin1`).
5. Midtrans sandbox: client key, server key, merchant id.
6. Google OAuth: tambah redirect URI untuk domain SIMAKSI baru.
7. Rahasia baru: `WEBHOOK_SECRET`/`APP_WEBHOOK_SECRET` (nilai sama di kedua layanan), `SIMAKSI_API_TOKEN`, `APP_KEY` masing-masing. Dibuat dan dipegang pemilik, tidak ditempel di chat.

**Urutan:**
1. **Peminjaman dulu** (tidak bergantung pada SIMAKSI): `vercel.json`, `api/index.php`, env, kunci rute, CORS, migrasi, seed alat, deploy, uji endpoint.
2. **SIMAKSI**: `vercel.json`, `api/index.php`, konfigurasi storage, dua view, build Vite, timezone, env, migrasi, seed, deploy preview, uji, lalu production.
3. **Integrasi**: isi `PEMINJAMAN_API_URL` dan `SIMAKSI_WEBHOOK_URL`, uji alur sewa alat dari awal sampai webhook balik.
4. **Pengerasan**: Deployment Protection Standard, `APP_DEBUG=false`, periksa tidak ada rahasia di Git.
5. **Penutup**: update README, ubah kartu portofolio ke `live`.

**Pembagian kerja:** Claude Code di komputer pemilik mengedit di klon dan membuat commit di branch `deploy-vercel`. Pemilik menjalankan push, perintah Vercel, dan memegang semua kunci. Claude (di chat) menulis prompt, meninjau diff dan hasil uji, dan mencocokkan dengan dokumen ini. Tidak ada yang di-push ke `master`/`main` tanpa review.

## 7. Batas perubahan

Boleh diubah: `vercel.json`, `api/index.php`, `config/*` terkait storage, DB, timezone, dompdf, CORS, dua view SIMAKSI, `routes/api.php` peminjaman, `.gitignore`, README, seeder demo.

Tidak boleh diubah tanpa persetujuan baru: logika controller dan service, alur pendaftaran dan pembayaran, status dan webhook, skema tabel.

## 8. Checklist verifikasi

- [ ] Kedua URL production membalas 200 dan berstyle. URL preview dilindungi.
- [ ] Peminjaman: `GET /api/alats` mengembalikan data demo. `POST/PUT/DELETE /api/alats` tanpa token ditolak 401.
- [ ] SIMAKSI: register dan login, daftar gunung dan rute tampil, form pendaftaran dengan upload PNG di bawah 2 MB berhasil, file tampil di halaman detail.
- [ ] Pilih sewa alat di form: daftar alat muncul (CORS benar), peminjaman terbentuk di layanan peminjaman.
- [ ] Verifikasi peminjaman oleh admin: status tampil di SIMAKSI (webhook dan polling).
- [ ] Bayar Midtrans sandbox: halaman Snap terbuka. Perilaku status pembayaran dicatat apa adanya (lihat risiko).
- [ ] PDF terunduh dan gambar identitas tampil.
- [ ] Waktu tampil WIB.
- [ ] `git log -p` kedua repo: tidak ada `.env`, kunci privat, atau nilai rahasia baru.
- [ ] Logika bisnis tidak berubah: `git diff` tidak menyentuh controller dan service di luar daftar bagian 7.
- [ ] Database demo tidak berisi data pribadi sungguhan.

## 9. Risiko

- `vercel-php` adalah runtime komunitas yang repo-nya diarsipkan. [Pasti] Risiko sama dengan Tel-U Collab.
- Cold start Neon sekitar 2,5 detik pada permintaan pertama setelah idle. [Pasti]
- Notifikasi Midtrans server-ke-server memerlukan auth sehingga tidak lolos. [Pasti] Status pembayaran di demo mungkin tidak berubah otomatis. Memperbaikinya mengubah logika bisnis dan butuh persetujuan terpisah.
- Pengunjung bisa mengubah atau menghapus data demo (registrasi terbuka). [Pasti] Mitigasi: seeder bisa dijalankan ulang.
- Registrasi bisa terkunci jika `User` memakai `MustVerifyEmail` dan email tidak terkirim. [Menebak] Dicek pertama kali di tahap SIMAKSI.
- Trial Railway berakhir. Backup database Railway tetap dilakukan, tapi data tidak dipindah.

## 10. Pemeriksaan sebagai pembangun

Pertanyaan yang muncul saat membaca dokumen ini sebagai orang yang akan mengerjakan:

| Pertanyaan | Jawaban |
|---|---|
| Berapa database Neon yang boleh dibuat? | Belum diketahui. Pemilik cek di console sebelum tahap 1. |
| Isi `vercel.json` dan `api/index.php`? | Salin pola dari klon Tel-U Collab milik pemilik (`PORTOFOLIO\colab_telu`). Repo itu Private, tidak terbaca dari sandbox Claude. |
| Apakah `User` memakai `MustVerifyEmail`? | Belum dicek. Tahap 2 mulai dari sini. |
| Apakah seeder SIMAKSI menaruh password di kode? | Belum dibaca. Ganti dengan nilai dari env atau acak. |
| Siapa yang membuat akun admin demo? | Pemilik, lewat perintah artisan atau seeder dengan password dari env. |
