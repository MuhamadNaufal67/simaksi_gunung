# SIMAKSI — Penyegaran Tampilan Semua Halaman

Tanggal: 2026-12-06 · Branch kerja: `ui-polish` · Status: menunggu persetujuan

## 1. Maksud dan alasan

SIMAKSI adalah proyek portofolio. Orang yang membuka demo (di HP maupun laptop)
harus langsung mendapat kesan aplikasi yang rapi, profesional, dan nyaman dipakai.
Pemilik meminta:

- tampilan semua halaman lebih profesional dan lebih responsif;
- grain texture halus di latar: opacity rendah, tidak menutupi teks, tidak
  menghalangi klik;
- di landing, tiga efek scroll dengan GSAP ScrollTrigger:
  1. **Parallax hero**: latar bergerak lebih lambat daripada teks dan gambar depan.
  2. **Pinned section**: section fitur ditahan di layar, isinya berganti satu per
     satu mengikuti scroll, lalu dilepas.
  3. **Horizontal scroll**: scroll ke bawah menggeser kartu ke samping.
- efek harus lancar di HP dan mati bila pengguna memilih *reduced motion*.

## 2. Tujuan, bukan-tujuan, anti-tujuan

**Tujuan**
- Semua halaman yang punya route terlihat satu keluarga: tipografi, jarak,
  permukaan kartu, tabel, form, dan header halaman yang konsisten.
- Tidak ada scroll horizontal liar di lebar 360px. Tabel daftar terbaca di HP.
- Landing punya hero dan tiga efek scroll yang terasa halus, bukan berat.

**Bukan tujuan**
- Fitur baru, perubahan alur, route, controller, model, atau query.
- Dark mode, migrasi ke Tailwind atau build Vite.
- Template email (`emails/*`) dan PDF (`pdf/*`, `pendaftaran/pdf`).
- View yang tidak punya route (lihat §6).

**Anti-tujuan** (gagal walaupun "jalan")
- Efek scroll yang membajak scroll di HP, melompat-lompat, atau bergetar karena
  address bar.
- Grain yang menurunkan kontras teks di bawah 4,5:1 atau menangkap klik/tap.
- Script form rusak, terutama `pendaftaran/create` (1.249 baris, validasi, modal
  pembayaran, upload) dan validasi global di `layouts/main`.
- Halaman kerja (form, dashboard, admin) jadi ramai animasi.

## 3. Batasan

- **Tanpa build front-end.** Vercel hanya menjalankan PHP; semua aset lewat CDN
  (Bootstrap 5.3.2, Font Awesome 6, SweetAlert2 sudah begitu). GSAP juga lewat CDN
  dengan versi dikunci.
- **Sumber gaya tunggal tetap** `resources/views/partials/simaksi-tokens.blade.php`,
  di-include oleh `layouts/main`, `admin/layouts/app`, `auth/login`,
  `auth/register`. Token baru masuk ke sana. Gaya khusus kerangka tetap di
  layout masing-masing; gaya khusus halaman di `<style>` halaman itu.
- **Kontras** tetap ≥ 4,5:1 untuk teks dan ≥ 3:1 untuk batas kontrol, sesuai
  komentar di file token.
- **Logika tidak disentuh.** Perubahan di Blade terbatas pada markup/kelas/atribut.
  Atribut yang dipakai JS (`id`, `name`, `data-*`, kelas yang dicari script) tidak
  diganti namanya. Tambah atribut boleh (mis. `data-label`).
- **Git**: tidak ada commit/push tanpa persetujuan pemilik; tidak ada atribusi
  Claude sebagai author atau co-author.

## 4. Pendekatan

| | Cara | Untung | Rugi |
|---|---|---|---|
| **A (dipilih)** | Fondasi dulu (token + 3 kerangka), lalu halaman bertahap: landing → user → admin | Semua halaman ikut naik kelas sejak tahap 1; konsisten; tiap tahap bisa dicek | Hasil per halaman lebih "evolusi" daripada desain ulang total |
| B | Desain ulang tiap halaman sendiri-sendiri | Bisa lebih dramatis per halaman | Mudah tidak seragam, diff sangat besar, risiko tinggi pada script form |
| C | Pindah ke Tailwind + Vite | Tooling modern | Mengubah pipeline deploy Vercel; di luar tujuan |

Pemilik memilih **A**.

## 5. Desain

### 5.1 Fondasi (file token)

- **Skala tipe display**: tambah token untuk judul besar landing/hero berbasis
  `clamp()` (mis. `--simaksi-fs-display: clamp(2rem, 1.2rem + 3.2vw, 3.5rem)`),
  dan `--simaksi-fs-3xl` untuk judul section. Skala yang ada tetap.
- **Elevasi**: dua tingkat saja: `--simaksi-shadow` (yang ada) dan
  `--simaksi-shadow-lg` untuk kartu yang diangkat (hover kartu tautan, modal).
- **Gerak**: `--simaksi-ease` dan `--simaksi-dur-fast/base` dipakai transisi
  hover; aturan `prefers-reduced-motion` yang ada tetap berlaku.
- **Grain** (semua halaman, ketiga kerangka): satu lapisan
  `body::before { position:fixed; inset:0; pointer-events:none; z-index:-1;
  opacity:.05–.08; background-image: url("data:image/svg+xml,…feTurbulence…") }`.
  - Statis (tanpa animasi), jadi murah dan tidak terpengaruh reduced motion.
  - Berada **di belakang** konten: muncul di latar halaman, tidak di atas kartu
    putih dan teks. Karena `pointer-events:none`, tidak menangkap klik.
  - `mix-blend-mode: multiply` agar netral pada latar hijau muda.
  - Disembunyikan saat `@media print`.
  - Opacity akhir dipilih saat implementasi: terlihat samar di laptop, tidak
    kotor di HP.
- **Header halaman**: pola `.page-heading` yang ada diperkuat (eyebrow, judul,
  deskripsi, area aksi di kanan yang turun ke bawah di HP) dan dipakai di semua
  halaman daftar/form user dan admin.
- **Tabel jadi kartu di HP**: kelas baru `.table-stack`. Di < 768px, tiap `<tr>`
  menjadi kartu dan tiap `<td>` menampilkan label dari `data-label`. Kolom aksi
  menjadi baris tombol penuh. Tabel yang belum diberi `.table-stack` tetap
  dibungkus `.table-responsive` (scroll horizontal di dalam kartu, bukan halaman).

### 5.2 Kerangka

- **`layouts/main`** (publik + user): navbar dirapikan (tinggi lebih ringkas,
  status aktif jelas, panel mobile tetap Bootstrap collapse). Footer global
  sederhana tetap; landing punya footer sendiri.
- **`admin/layouts/app`**: sidebar off-canvas di < 992px sudah ada; dirapikan
  (lebar, backdrop, fokus keyboard saat terbuka, tombol tutup ≥ 44px), topbar
  ringkas di HP.
- **`auth/login`, `auth/register`**: halaman berdiri sendiri. Disatukan polanya:
  panel brand + kartu form, panel brand disembunyikan atau diringkas di HP.

### 5.3 Landing

Urutan section tetap: hero → statistik → Kenapa SIMAKSI → Gunung Populer →
Cara Mendaftar → FAQ → CTA → footer.

**Hero + parallax**
- Hero keluar dari kartu sempit menjadi band lebar penuh di dalam kontainer
  konten (sudut membulat tetap), berlatar gelap (`--simaksi-sidebar`).
- **Latar**: 2–3 lapis siluet punggung gunung sebagai SVG inline (warna turunan
  palet hijau), plus glow yang sudah ada. Dipilih SVG, bukan
  `public/images/background.jpg`, karena foto itu Gunung Fuji (bukan gunung
  Indonesia) dan SVG ringan serta tajam di semua lebar.
- **Depan**: teks hero dan kartu foto Semeru (yang ada).
- Efek: lapis latar bergerak `yPercent` lebih lambat daripada scroll
  (`scrub: true`), lapis terjauh paling lambat. Teks dan kartu depan bergerak
  normal. Hanya `transform`, tidak ada properti yang memicu layout.

**Pinned "Kenapa SIMAKSI"**
- Desktop/tablet (≥ 768px): section dipin; kiri judul + indikator langkah
  (1/3, 2/3, 3/3 dan progress bar); kanan "panggung" yang menampilkan satu kartu
  fitur besar pada satu waktu, berganti (fade + geser kecil) mengikuti scroll.
  Panjang pin ±1 tinggi layar per fitur. Setelah fitur terakhir, pin dilepas.
- Isi fitur: tiga fitur yang ada. Teks tidak diubah.
- HP (< 768px): tidak dipin. Kartu fitur tersusun vertikal dengan reveal ringan
  saat masuk layar.

**Horizontal "Gunung Populer"**
- Kartu diperbanyak dari 4 menjadi 8, tetap statis di Blade (tanpa query baru),
  memakai foto di `public/images/gunung/` yang lebarnya ≥ 640px:
  Merapi (1500px), Lawu (1200), Arjuno (1600), Ceremai (`GunungCeremai.jpg`,
  1024), Slamet (725), Kerinci (785), Agung (640), Merbabu (640).
  Rinjani (275px) dan Bromo (287px) **dikeluarkan** karena fotonya terlalu kecil
  dan pecah di kartu lebar; bisa kembali bila pemilik menyediakan foto ≥ 800px.
  Semeru tetap di hero. Semua gambar `loading="lazy"`, punya `width`/`height`,
  dan nama provinsinya ditulis di kartu.
- Desktop/tablet (≥ 768px): section dipin, scroll vertikal menggeser jalur kartu
  ke kiri (`x` dihitung dari lebar jalur − lebar layar, `invalidateOnRefresh`).
- HP (< 768px): tanpa pin. Jalur kartu jadi baris geser native
  (`overflow-x:auto` + `scroll-snap`), yang lebih lancar di layar sentuh
  daripada scroll yang dibajak.
- Kartu tetap tautan ke `route('gunung.index')`, tetap bisa difokus dengan
  keyboard.

**Aturan GSAP**
- CDN jsDelivr, versi dikunci (`gsap@3.13.0` dan `ScrollTrigger`), dimuat hanya
  di landing via `@push('scripts')`.
- Semua efek dibuat di dalam `gsap.matchMedia()` dengan kondisi
  `(prefers-reduced-motion: no-preference)` dan breakpoint 768px. Saat reduced
  motion, tidak ada ScrollTrigger: hero statis, fitur tampil sebagai grid,
  kartu gunung jadi baris geser native.
- Bila CDN gagal atau JS mati, halaman tetap utuh dan terbaca (markup dasar =
  tampilan tanpa efek; efek hanya menambah).
- `ScrollTrigger.config({ ignoreMobileResize: true })`; `ScrollTrigger.refresh()`
  setelah gambar selesai dimuat.
- Semua teks fitur tetap di DOM. Fitur yang tidak aktif tidak disembunyikan dari
  pembaca layar.

### 5.4 Halaman lain

Pola umum untuk tiap halaman: header halaman (5.1), satu kolom konten dengan
lebar baca wajar, kartu bertingkat konsisten, tombol aksi utama jelas, tabel
dengan `.table-stack`, form dengan grid 1 kolom di HP / 2 kolom di desktop bila
isiannya pendek. Tidak ada animasi scroll; hanya transisi hover/fokus.

## 6. Cakupan dan tahapan

View tanpa route dilewati: `anggota_pendakian/*`, `alat/*`/`kebutuhan_alat/*`,
`pembayaran/*` (sisi user), `admin/pembayaran/{create,edit,show}`, `profile/*`,
`layouts/app`, `layouts/guest`, `layouts/navigation`, `welcome`, `dashboard`,
`auth/{confirm-password,forgot-password,reset-password,verify-email}`,
`components/*` Breeze. Builder memastikan ulang lewat `routes/web.php` dan
controller sebelum melewati.

| Tahap | Isi | Halaman |
|---|---|---|
| 1 | Fondasi + kerangka publik + landing | file token, `layouts/main`, `landing` |
| 2 | Publik & user | `panduan`, `tentang`, `gunung/index`, `gunung/show`, hasil `gunung.search`, `rute_pendakian/index`, `rute_pendakian/index_by_gunung`, `user/dashboard`, `pendaftaran/{index,create,edit,bayar}`, `auth/login`, `auth/register` |
| 3 | Admin | `admin/layouts/app` + 12 halaman admin yang punya route (dashboard, gunung ×3, rute ×3, pendaftaran ×2, pembayaran index, peminjaman index, users) |

Tiap tahap selesai dengan pemeriksaan (§7) lalu diserahkan ke pemilik sebelum
tahap berikutnya.

## 7. Pemeriksaan per tahap

- `php artisan test` tetap hijau (termasuk `LoginPageTest`,
  `PendaftaranCreatePageTest`).
- Tiap halaman tahap itu dibuka di lebar 360, 768, dan 1280px: tidak ada scroll
  horizontal halaman, teks tidak tertutup grain, semua tombol bisa diklik.
- Landing: efek jalan di desktop; di emulasi HP tidak ada pin/geser paksa; dengan
  `prefers-reduced-motion: reduce` tidak ada ScrollTrigger aktif; dengan GSAP
  diblokir halaman tetap utuh.
- `pendaftaran/create`: alur isi form → validasi → modal pembayaran tetap jalan.

## 8. Diserahkan ke builder

- Nilai persis opacity grain, ukuran tipe display, warna lapis siluet.
- Urutan 8 kartu gunung (`GunungMerapi.jpg` 693 KB wajib lazy-load).
- Catatan di luar cakupan: `admin.peminjaman.show` dirender controller tetapi
  file view-nya tidak ada; tidak diperbaiki di sini, cukup dilaporkan.
- Durasi/ease transisi dan panjang pin, asal terasa halus.
- Kolom mana yang disembunyikan atau digabung pada kartu tabel di HP, asal data
  penting (nama, status, tanggal, aksi) tetap terlihat.
