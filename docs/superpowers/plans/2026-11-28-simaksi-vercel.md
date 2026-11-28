# SIMAKSI Gunung → Vercel + Neon Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:executing-plans to implement this plan task-by-task (pelaksana: Claude Code di komputer pemilik, native). Steps use checkbox (`- [ ]`) syntax.

**Goal:** SIMAKSI Gunung (versi GitHub, redesain) siap di-deploy ke Vercel (PHP) dengan Neon Postgres dan Neon Object Storage, dan terhubung ke layanan Peminjaman Alat.

**Architecture:** Laravel 12 tetap apa adanya. Upload dialihkan lewat konfigurasi disk `public` (controller tidak berubah). Dua view berhenti memakai jalur disk lokal. DomPDF memakai `/tmp`. Berkas runtime Vercel menyalin pola Tel-U Collab.

**Tech Stack:** Laravel 12, PHP ^8.2, Blade + Bootstrap (CDN), barryvdh/laravel-dompdf, Midtrans (sandbox), Vite (hanya halaman guest), PHPUnit (sqlite in-memory), `vercel-php@0.8.0`, Neon Postgres + Object Storage.

**Spec:** `docs/superpowers/specs/2026-11-28-simaksi-peminjaman-vercel-design.md` (bagian 3, 5, 7, 8).

## Global Constraints

- Branch kerja `deploy-vercel` di klon `Documents\PORTOFOLIO\simaksi_gunung`, basis `master` (commit `b6d3d7f`). Jangan menyentuh `master`. Jangan `git push`.
- Pesan commit tanpa trailer `Co-Authored-By` atau `Claude-Session`.
- Jangan membuka, mencetak, atau meng-commit `.env`, `.env.backup`, `.env.bak`, `private-key.pem`, `temp_user_dump.php`. Hanya nama variabel yang boleh tertulis.
- Tes hanya di sqlite in-memory. Tidak ada panggilan jaringan di tes (pakai `Http::fake`, `Storage::fake`).
- Tidak boleh diubah: logika controller dan service (`PendaftaranController`, `AnggotaPendakianController`, `Admin/*`, `PeminjamanApiService`, `WebhookController`), alur pembayaran Midtrans, skema tabel, migration yang ada. Perubahan hanya yang tercantum di tugas.
- Runtime `vercel-php@0.8.0`, region `sin1`. Direktori tulis ke `/tmp`.
- Disk upload Neon: `visibility => private`, path-style endpoint. ACL `public-read` ditolak Neon (501).
- Zona waktu lewat env `APP_TIMEZONE`, default `Asia/Jakarta`.
- Upload gambar gunung oleh admin (`Admin/GunungController`, `public_path('images/gunung')`) **tidak didukung** di demo. Jangan diubah, cukup dicatat sebagai batasan.
- Batas foto identitas untuk uji: PNG di bawah 2 MB.

## Review Focus

- Pendaftar baru terkunci karena verifikasi email tidak terkirim (`MustVerifyEmail`): pelaksana memeriksa dan melaporkan, tidak mengubah (Task 7).
- Foto identitas hilang di storage: PDF dan halaman detail admin tetap tampil tanpa error 500 (Task 3).
- Layanan peminjaman tidak terjangkau: pengambilan daftar alat mengembalikan daftar kosong, bukan error (Task 3).
- Foto di atas batas ukuran atau bukan gambar: ditolak validasi, bukan 500 (Task 3).
- `PEMINJAMAN_API_URL` kosong: halaman form pendaftaran tetap tampil (Task 8).

## Prasyarat pemilik (bukan tugas pelaksana)

1. Kunci Google Maps lama sudah diganti dan kunci baru dibatasi (spec bagian 6).
2. Salin berkas referensi Tel-U Collab ke `simaksi_gunung\_ref\` dan kecualikan dari git: `vercel.json`, `api\`, `config\filesystems.php`, `config\database.php`, `bootstrap\app.php`, `phpunit.xml`, `tests\TestCase.php` dari `Documents\PORTOFOLIO\colab_telu`. Lalu `Add-Content .git\info\exclude "_ref/"`.
3. Spec dan plan ini ditaruh di `docs/superpowers/specs/` dan `docs/superpowers/plans/`, di-commit sebagai commit pertama branch.

---

### Task 1: Baseline dan pengaman tes

**Files:**
- Modify: `phpunit.xml`, `tests/TestCase.php`
- Test: `tests/Unit/TestSafetyTest.php`

**Interfaces:**
- Produces: tes selalu memakai `sqlite` `:memory:` walau `.env` berisi `DB_URL` atau koneksi MySQL.

- [ ] **Step 1:** `composer install`, `php artisan test`. Catat tes yang gagal sebelum perubahan (jangan diperbaiki). Catat juga apakah `App\Models\User` mengimplementasikan `MustVerifyEmail`, dan baca `database/seeders/*` untuk password yang tertulis di kode.
- [ ] **Step 2: Tes gagal dulu.** `TestSafetyTest::test_default_connection_is_in_memory_sqlite` (default `sqlite`, database `:memory:`) dan `test_sqlite_connection_has_no_url`.
- [ ] **Step 3:** `phpunit.xml` memaksa `DB_CONNECTION=sqlite`, `DB_DATABASE=:memory:`, `DB_URL` dan `DB_DIRECT_URL` kosong (`force="true"`), `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY`, `AWS_ENDPOINT_URL_S3` kosong, `UPLOAD_DRIVER=local`, `MAIL_MAILER=array`, `SESSION_DRIVER=array`, `CACHE_STORE=array`, `QUEUE_CONNECTION=sync`. Penjaga ditaruh di `tests/TestCase.php::createApplication()` (bukan `setUp()`): setelah `parent::createApplication()`, urai koneksi bawaan dengan `Illuminate\Support\ConfigurationUrlParser` dan lempar `RuntimeException` jika bukan driver `sqlite` dengan database `:memory:`. Alasan: `RefreshDatabase` jalan di dalam `parent::setUp()`, jadi penjaga di `setUp()` datang terlambat dan migrasi sudah menyentuh database. Ikuti `_ref\tests\TestCase.php`. Catatan penting: `<env force="true">` di PHPUnit hanya mengisi `$_ENV` dan `putenv`, sedangkan Laravel membaca `$_SERVER` lebih dulu, sehingga variabel dari shell (mis. `DB_URL` Neon) tetap menang. Karena itu untuk `DB_CONNECTION`, `DB_DATABASE`, `DB_URL`, `DB_DIRECT_URL`, `UPLOAD_DRIVER`, `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY`, `AWS_ENDPOINT_URL_S3` tambahkan juga `<server name="..." value="..." force="true"/>`. Verifikasi: `DB_URL=postgres://x php artisan test --filter=TestSafetyTest` harus PASS, dan tanpa `<server>` penjaga harus membuat tes ERROR (bukan menyentuh database).
- [ ] **Step 4:** `php artisan test --filter=TestSafetyTest` → PASS.
- [ ] **Step 5: Commit** `test: force sqlite in-memory and guard against remote DB`.

### Task 2: Disk upload dan zona waktu lewat konfigurasi

**Files:**
- Modify: `config/filesystems.php`, `config/app.php` (hanya `timezone`)
- Test: `tests/Feature/FilesystemConfigTest.php`

**Interfaces:**
- Produces: env `UPLOAD_DRIVER` (default `local`), `AWS_*` untuk S3. Disk `public` memakai `driver => env('UPLOAD_DRIVER','local')`; saat `s3`: `use_path_style_endpoint => true`, `visibility => 'private'`, `request_checksum_calculation => 'when_required'`, `response_checksum_validation => 'when_required'`, `endpoint` dari `AWS_ENDPOINT_URL_S3`, `url` dari `AWS_URL`, `throw => true`. Dua opsi checksum wajib: tanpa keduanya AWS SDK terbaru mengirim checksum yang bisa ditolak storage S3-compatible Neon. Salin dari `_ref\config\filesystems.php`. `config('app.timezone')` dari `APP_TIMEZONE`.

- [ ] **Step 1: Tulis tes.**
  - `test_public_disk_defaults_to_local`: `config('filesystems.disks.public.driver') === 'local'`.
  - `test_public_disk_switches_to_s3_with_env`: muat `config/filesystems.php` dengan `UPLOAD_DRIVER=s3` (set via `Illuminate\Support\Env::getRepository()->set`), assert `driver === 's3'`, `use_path_style_endpoint === true`, `visibility === 'private'`, kedua opsi checksum bernilai `'when_required'`.
  - `test_timezone_defaults_to_jakarta`.
- [ ] **Step 2:** Jalankan → FAIL.
- [ ] **Step 3:** Ubah `config/filesystems.php` (ikuti `_ref\config\filesystems.php`) dan `timezone` di `config/app.php`. Controller tidak disentuh.
- [ ] **Step 4:** `php artisan test` → PASS, tidak ada kegagalan baru dibanding baseline.
- [ ] **Step 5: Commit** `feat(config): env-switchable public disk and timezone`.

### Task 3: View PDF dan detail admin tanpa jalur disk lokal

**Files:**
- Create: `app/Support/IdentityPhoto.php`
- Modify: `resources/views/pendaftaran/pdf.blade.php` (baris `public_path('storage/...')`), `resources/views/admin/pendaftaran/show.blade.php` (baris `asset('storage/...')`)
- Test: `tests/Unit/IdentityPhotoTest.php`, `tests/Feature/IdentityPhotoViewsTest.php`, `tests/Feature/PeminjamanOutageTest.php`, `tests/Feature/AnggotaUploadTest.php`

**Interfaces:**
- Produces: `App\Support\IdentityPhoto::dataUri(?string $path): ?string`, mengembalikan `data:<mime>;base64,...` untuk berkas yang ada di disk `public`, atau `null` untuk path kosong atau berkas tidak ada. Admin show memakai `Storage::disk('public')->url($path)`.

- [ ] **Step 1: Tulis tes (gagal dulu).**
  - `IdentityPhotoTest::test_returns_data_uri_for_existing_file`, `test_returns_null_for_missing_file`, `test_returns_null_for_empty_path` (`Storage::fake('public')`).
  - `IdentityPhotoViewsTest::test_pdf_view_embeds_data_uri_and_not_public_path`: render `pendaftaran.pdf` dengan foto ada → HTML memuat `data:image/` dan tidak memuat `storage/`.
  - `IdentityPhotoViewsTest::test_pdf_view_renders_without_photo`: foto hilang → render sukses.
  - `IdentityPhotoViewsTest::test_admin_show_uses_disk_url`: sebagai admin, GET `/admin/pendaftaran/{id}` → respons memuat `Storage::disk('public')->url($path)`; dengan foto hilang tetap 200.
  - `PeminjamanOutageTest::test_equipment_fetch_returns_empty_when_unreachable`: `Http::fake` melempar `ConnectionException`; metode `PeminjamanApiService` yang mengambil daftar alat (baris sekitar 20, baca dulu) mengembalikan array kosong.
  - `AnggotaUploadTest::test_oversized_or_non_image_photo_is_rejected`: POST ke `AnggotaPendakianController@store` dengan `UploadedFile::fake()->create('big.png', 5000)` dan berkas `.txt` → sesi berisi error validasi `foto_identitas`. Jika gagal karena controller tidak punya aturan ukuran, **berhenti dan laporkan**; jangan ubah controller.
- [ ] **Step 2:** `php artisan test --filter="IdentityPhoto|PeminjamanOutage|AnggotaUpload"` → FAIL pada kelas dan view yang belum ada.
- [ ] **Step 3:** Implementasi `IdentityPhoto::dataUri` (baca berkas dari disk `public`, tentukan mime dari ekstensi). Ganti dua baris view; tidak ada perubahan lain di view.
- [ ] **Step 4:** Jalankan seluruh tes → PASS (kecuali yang dilaporkan di Step 1).
- [ ] **Step 5: Commit** `fix(views): load identity photos through storage disk`.

### Task 4: DomPDF memakai /tmp

**Files:**
- Create/Modify: `config/dompdf.php` (publikasikan jika belum ada)
- Test: `tests/Feature/DompdfConfigTest.php`

**Interfaces:**
- Produces: `dompdf.options.font_dir`, `font_cache`, `temp_dir` dari env `DOMPDF_TMP` (default `sys_get_temp_dir()`).

- [ ] **Step 1:** Tes `test_font_and_temp_dirs_are_writable`: ketiga kunci menunjuk direktori yang `is_writable`. Tes `test_pdf_renders`: `Pdf::loadHTML('<p>ok</p>')->output()` berawalan `%PDF`.
- [ ] **Step 2:** Jalankan → FAIL atau PASS. Catat.
- [ ] **Step 3:** Atur kunci konfigurasi sesuai antarmuka di atas.
- [ ] **Step 4:** Jalankan → PASS.
- [ ] **Step 5: Commit** `fix(pdf): point dompdf font and temp dirs to tmp`.

### Task 5: Build Vite untuk halaman guest

**Files:**
- Modify: `.gitignore` (hapus baris `/public/build`)
- Create: `public/build/**` (hasil build)
- Test: `tests/Feature/GuestPagesTest.php`

- [ ] **Step 1:** Tes `test_forgot_password_page_renders` (GET `/forgot-password` 200) dan `test_verify_email_page_renders_for_unverified_user`.
- [ ] **Step 2:** Jalankan tanpa `public/build` → FAIL (manifest Vite hilang).
- [ ] **Step 3:** `npm ci && npm run build`, hapus `/public/build` dari `.gitignore`.
- [ ] **Step 4:** Jalankan → PASS. Pastikan `public/build/manifest.json` ada.
- [ ] **Step 5: Commit** `build: commit Vite output for guest pages`.

### Task 6: Runtime Vercel, koneksi database, dan penjagaan berkas rahasia

**Files:**
- Create: `vercel.json`, `api/index.php`, `.vercelignore`
- Modify: `config/database.php`, `.gitignore`
- Test: `tests/Feature/DatabaseConfigTest.php`

**Interfaces:**
- Consumes: `_ref\vercel.json`, `_ref\api\`, `_ref\bootstrap\app.php`, `_ref\config\database.php`.
- Produces: koneksi `pgsql` (env `DB_URL`, pooled) dan `pgsql_direct` (env `DB_DIRECT_URL`, migrasi).

- [ ] **Step 1:** Tes `test_pgsql_direct_connection_exists` dan `test_pgsql_direct_reads_direct_url_key` (pola sama seperti rencana peminjaman, Task 4).
- [ ] **Step 2:** Jalankan → FAIL.
- [ ] **Step 3:** Tambahkan `pgsql_direct`. Buat `vercel.json`, `api/index.php`, `.vercelignore` dari pola referensi: runtime `vercel-php@0.8.0`, region `sin1`, direktori tulis `/tmp`, `excludeFiles` untuk `.git`, `tests`, `docs`, `_ref`, `node_modules`, `*.pem`, `.env*`. Aset statis yang perlu rute: `public/images/**`, `public/build/**`, `favicon.ico`, `robots.txt`. Blok `env` di `vercel.json` mengikuti `_ref\vercel.json`: `APP_ENV=production`, `APP_DEBUG=false`, `APP_CONFIG_CACHE`, `APP_EVENTS_CACHE`, `APP_PACKAGES_CACHE`, `APP_ROUTES_CACHE`, `APP_SERVICES_CACHE` (semuanya `/tmp/...`), `VIEW_COMPILED_PATH=/tmp`, `LOG_CHANNEL=stderr`, `SESSION_SECURE_COOKIE=true`, `SESSION_DRIVER=database`, `CACHE_STORE=database`, `QUEUE_CONNECTION=sync`. Jangan menyalin `APP_NAME`, rute `/storage/...` ke bucket Tel-U Collab, atau hostname bucket miliknya. Tambahkan ke `.gitignore`: `.env.local`, `.vercel`, `private-key.pem`, `temp_user_dump.php`, `/test_*.php`.
- [ ] **Step 3b: Percayai proxy Vercel.** Di `bootstrap/app.php` tambahkan `$middleware->trustProxies(at: '*');` di dalam `withMiddleware` (pola `_ref\bootstrap\app.php`), dan `health: '/up'` di `withRouting` jika belum ada. Tes: `test_https_forwarded_proto_generates_https_urls`: request ke `/up` dengan header `X-Forwarded-Proto: https` dan `X-Forwarded-For`, lalu `url('/')` berskema `https`. Alasan: tanpa ini `route()`, `asset()`, redirect, callback Google OAuth dan URL Midtrans dibuat `http://` di belakang edge Vercel. Perubahan ini deploy-only, bukan logika bisnis.
- [ ] **Step 4:** Verifikasi: `php -l api/index.php`; `php artisan config:cache && php artisan route:list | head` lalu `php artisan config:clear`; `git check-ignore -v .env .env.local .vercel private-key.pem temp_user_dump.php` harus menunjukkan semuanya diabaikan; `git ls-files .env.example` menampilkan berkas itu; `git ls-files | grep -iE "\.pem$"` hanya `public-key.pem` dan `public-key-pkcs8.pem`.
- [ ] **Step 5: Commit** `build: add Vercel PHP runtime and Neon connections`.

### Task 7: Seeder demo

**Files:**
- Create: `database/seeders/DemoSeeder.php`
- Test: `tests/Feature/DemoSeederTest.php`

**Interfaces:**
- Consumes: `GunungSeeder`, `RutePendakianSeeder`, `KebutuhanAlatSeeder` (baca isinya dulu, pastikan fiktif), env `DEMO_USER_EMAIL`, `DEMO_USER_PASSWORD`, `DEMO_ADMIN_EMAIL`, `DEMO_ADMIN_PASSWORD`.
- Produces: `Database\Seeders\DemoSeeder::run(): void`, idempoten. Tidak memanggil `AdminSeeder`, `UserSeeder`, atau `PembayaranSeeder` (password tertulis di kode atau data pembayaran).

- [ ] **Step 1: Tulis tes.**
  - `test_seeds_catalog_and_accounts`: data gunung, rute, alat terisi; user demo `email_verified_at` tidak null; admin lolos middleware `is_admin` (baca middleware dulu).
  - `test_is_idempotent`: dua kali jalan → jumlah baris tiap tabel sama.
  - `test_fails_without_passwords`: tanpa password env → exception, tidak ada user dibuat.
  - `test_creates_no_pendaftaran_or_photos`: tabel pendaftaran kosong.
- [ ] **Step 2:** Jalankan → FAIL.
- [ ] **Step 3:** Implementasi `DemoSeeder::run()` dengan `updateOrCreate` untuk akun dan pemanggilan seeder katalog yang idempoten (jika seeder katalog tidak idempoten, bungkus dengan pengecekan jumlah baris di `DemoSeeder`, jangan ubah seeder lama).
- [ ] **Step 4:** `php artisan test` → PASS. Laporkan hasil pemeriksaan `MustVerifyEmail` dari Task 1 ke pemilik di laporan akhir.
- [ ] **Step 5: Commit** `feat(seed): idempotent demo seeder with env-driven accounts`.

### Task 8: Panduan deploy dan verifikasi

**Files:**
- Create: `README_DEPLOY.md`
- Test: `tests/Feature/PendaftaranCreatePageTest.php`

- [ ] **Step 1:** Tes `test_create_form_renders_when_peminjaman_url_empty`: set `config(['services.peminjaman_api.url' => ''])`, login user demo, GET `/pendaftaran/create` → 200.
- [ ] **Step 2:** Jalankan. Jika gagal, laporkan tanpa mengubah controller atau view di luar daftar.
- [ ] **Step 3:** Tulis `README_DEPLOY.md`: **nama** env (tanpa nilai): `APP_KEY`, `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL`, `APP_TIMEZONE`, `DB_CONNECTION=pgsql`, `DB_URL`, `DB_DIRECT_URL`, `SESSION_DRIVER=database`, `CACHE_STORE=database`, `QUEUE_CONNECTION=sync`, `UPLOAD_DRIVER=s3`, `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY`, `AWS_DEFAULT_REGION`, `AWS_BUCKET`, `AWS_URL`, `AWS_USE_PATH_STYLE_ENDPOINT=true`, variabel endpoint S3 (nama persisnya mengikuti `_ref\config\filesystems.php`), `MIDTRANS_*` (sandbox), `GOOGLE_MAPS_KEY`, `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`, `GOOGLE_REDIRECT_URI`, `WEBHOOK_SECRET`, `SIMAKSI_API_TOKEN`, `PEMINJAMAN_API_URL`, `PEMINJAMAN_BASE_URL`, `SIMAKSI_WEBHOOK_URL`, `MAIL_MAILER=log`, `DEMO_*`. Sertakan perintah migrasi dan seed ke `pgsql_direct`, batasan demo (upload gambar gunung admin tidak didukung; email tidak terkirim; status pembayaran mungkin tidak berubah otomatis karena `POST /midtrans/callback` ada di grup `auth`), dan checklist spec bagian 8. Tambahkan langkah pemilik: Deployment Protection "Standard Protection" aktif (production publik, preview terlindungi); deploy pertama project baru otomatis menjadi production, jadi isi semua env sebelum deploy pertama.
- [ ] **Step 4: Commit** `docs: add deploy guide and create-form test`.
- [ ] **Step 5:** Laporkan ke pemilik: `git log --oneline master..HEAD`, hasil `php artisan test`, `git diff --stat master..HEAD`, dan bukti tidak ada perubahan di berkas controller/service (`git diff --stat master..HEAD -- app/Http/Controllers app/Services`). Berhenti di sini. Jangan push.
