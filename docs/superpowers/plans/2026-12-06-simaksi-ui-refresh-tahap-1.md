# SIMAKSI UI Refresh — Tahap 1 Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Fondasi tampilan (token + grain), kerangka `layouts/main`, dan landing dengan parallax hero, pinned features, dan horizontal gunung via GSAP ScrollTrigger.

**Architecture:** Semua gaya bersama masuk `partials/simaksi-tokens.blade.php`; gaya landing tetap di `<style>` landing. Markup landing ditulis supaya utuh tanpa JS (grid fitur, baris geser native). Script efek ada di partial Blade terpisah yang di-`@push('scripts')` hanya dari landing; ia menambah kelas `landing-motion` pada `<html>` di dalam `gsap.matchMedia()`, dan CSS mode-efek hanya berlaku di bawah kelas itu.

**Tech Stack:** Laravel 12 Blade, Bootstrap 5.3.2 (CDN), GSAP 3.13.0 + ScrollTrigger (CDN jsDelivr), PHPUnit feature tests, Chrome headless + `puppeteer-core` (di scratchpad, bukan di repo) untuk pemeriksaan browser.

**Spec:** `docs/superpowers/specs/2026-12-06-simaksi-ui-refresh-design.md`

## Global Constraints

- Tanpa build front-end; aset hanya lewat CDN. Jangan menambah file di `public/` selain gambar: `vercel.json` hanya me-route `/images/*`, `/favicon.ico`, `/robots.txt` ke `public/`; path lain jatuh ke PHP (404).
- GSAP dikunci: `https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/gsap.min.js` dan `https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/ScrollTrigger.min.js` (keduanya terverifikasi 200).
- Kontras teks ≥ 4,5:1; batas kontrol ≥ 3:1; target sentuh ≥ 44px (`--simaksi-touch`).
- Logika tidak disentuh: `id`, `name`, `data-*`, dan kelas yang dipakai script di `layouts/main` (mis. `navbarSearchInput`, `navbarSearchClear`, `data-search-form`, `data-search-input`, `data-confirm-*`, `app-navbar-collapse`) tidak diganti.
- Breakpoint efek: 768px. Kondisi efek: `(prefers-reduced-motion: no-preference)`.
- Git: **tidak ada commit/add/push** tanpa persetujuan pemilik; tidak ada atribusi Claude sebagai author/co-author. Langkah "Commit" di bawah diganti "serahkan diff".
- Baseline test: 21 test Breeze di `tests/Feature/Auth/*` dan `tests/Feature/ProfileTest.php` sudah gagal sebelum pekerjaan ini (kolom `users.name`, route profile tidak ada). Itu bukan regresi. Test proyek lainnya lulus dengan peringatan `.env` tidak ada.

## Review Focus

1. **Grain menutupi kontrol** — tap/klik pada tombol di atas latar harus mengenai tombol. Dicek Task 5 (`elementFromPoint`).
2. **Pin di HP** — di lebar 360–767px tidak boleh ada `.pin-spacer`; scroll harus native. Dicek Task 5.
3. **Reduced motion** — dengan emulasi `prefers-reduced-motion: reduce`, `ScrollTrigger.getAll().length === 0` dan `<html>` tanpa `landing-motion`. Dicek Task 5.
4. **CDN gagal** — dengan request GSAP diblokir, 3 panel fitur dan 8 kartu gunung tetap terlihat, tidak ada scroll horizontal halaman. Dicek Task 5.
5. **Resize/rotasi** — setelah viewport berubah dari 1280 ke 375 dan kembali, pin hilang lalu muncul lagi tanpa sisa transform (`matchMedia` revert). Dicek Task 5.

---

### Task 1: Token fondasi + grain

**Files:**
- Modify: `resources/views/partials/simaksi-tokens.blade.php`
- Test: `tests/Feature/UiFoundationTest.php` (baru)

**Interfaces:**
- Produces (CSS custom properties di `:root`): `--simaksi-fs-display: clamp(2rem, 1.2rem + 3.2vw, 3.5rem)`, `--simaksi-fs-3xl: clamp(1.5rem, 1.1rem + 1.6vw, 2.25rem)`, `--simaksi-shadow-lg`, `--simaksi-ease: cubic-bezier(.2,.7,.2,1)`, `--simaksi-dur-fast: .15s`, `--simaksi-dur-base: .3s`.
- Produces (kelas): `.page-heading` (eyebrow `.page-heading-eyebrow`, aksi `.page-heading-actions`, turun ke bawah di < 576px), `.table-stack` (< 768px: `thead` disembunyikan secara visual, `tr` jadi kartu, `td::before { content: attr(data-label) }`, `td[data-label=""]::before` tidak tampil, sel aksi `td.table-stack-actions` jadi baris tombol penuh).
- Produces (grain): aturan `body::before` dengan `content:""; position:fixed; inset:0; pointer-events:none; z-index:-1; mix-blend-mode:multiply;` dan `background-image` SVG `feTurbulence` data-URI; opacity di rentang .05–.08; `@media print { body::before { display:none } }`.

- [ ] **Step 1: Tulis test gagal** `tests/Feature/UiFoundationTest.php`
  - `test_grain_layer_never_captures_input`: `GET /panduan`, ambil isi rule `body::before{...}` dengan regex dari HTML; assert berisi `pointer-events:none`, `position:fixed`, `z-index:-1`.
  - `test_grain_is_hidden_when_printing`: HTML `/panduan` cocok dengan regex `@media print\s*\{[^}]*body::before\s*\{[^}]*display:\s*none`.
  - `test_foundation_tokens_exist`: HTML `/panduan` berisi `--simaksi-fs-display:`, `--simaksi-shadow-lg:`, `--simaksi-ease:`, `.table-stack`.
  - `test_grain_reaches_standalone_auth_pages`: `GET /login` berisi `body::before`.
- [ ] **Step 2: Jalankan, pastikan gagal** — `php artisan test --filter=UiFoundationTest` → 4 FAIL (rule belum ada).
- [ ] **Step 3: Implementasi** di file token: tambah token di blok `:root`, grain setelah aturan `body{}`, perluas `.page-heading`, tambah `.table-stack` di bagian Tables. Tulis CSS tanpa spasi di sekitar `:` untuk properti yang dites (sesuai gaya file).
- [ ] **Step 4: Jalankan, pastikan lulus** — `php artisan test --filter=UiFoundationTest` → 4 passed.
- [ ] **Step 5: Serahkan diff** (tanpa commit).

### Task 2: Kerangka `layouts/main`

**Files:**
- Modify: `resources/views/layouts/main.blade.php`
- Test: `tests/Feature/UiFoundationTest.php`

**Interfaces:**
- Consumes: token Task 1.
- Produces: tautan navbar aktif membawa `aria-current="page"` (desktop dan panel mobile); `<main>` punya `id="main-content"` dan ada tautan lewati `<a class="skip-link" href="#main-content">Lewati ke konten</a>` sebagai elemen pertama `<body>`.

- [ ] **Step 1: Tulis test gagal**
  - `test_active_nav_link_is_announced`: `GET /panduan` → `assertSee('aria-current="page"', false)` dan hitungan kemunculan = 2 (desktop + mobile).
  - `test_skip_link_targets_main`: `GET /panduan` → berisi `class="skip-link" href="#main-content"` dan `id="main-content"`.
- [ ] **Step 2: Jalankan, pastikan gagal** — `php artisan test --filter=UiFoundationTest` → 2 FAIL baru.
- [ ] **Step 3: Implementasi**: navbar ringkas (`min-height` 72px, 64px di < 576px), `aria-current` lewat kondisi `request()->is(...)` yang sudah ada, skip link (tersembunyi sampai fokus), `main` padding memakai token. Jangan ubah script di bagian bawah layout.
- [ ] **Step 4: Jalankan** — `php artisan test --filter=UiFoundationTest` → 6 passed.
- [ ] **Step 5: Serahkan diff.**

### Task 3: Landing — hero berlapis (markup statis)

**Files:**
- Modify: `resources/views/landing.blade.php` (CSS hero + section hero)
- Create: `resources/views/partials/landing-hero-ridges.blade.php` (SVG inline 3 lapis siluet, `aria-hidden="true"`, `focusable="false"`)
- Test: `tests/Feature/LandingPageTest.php` (baru)

**Interfaces:**
- Produces (dipakai Task 5): `section.landing-hero[data-hero]`; di dalamnya 3 elemen `[data-parallax-layer]` dengan `data-speed="0.15"`, `"0.3"`, `"0.45"` (jauh → dekat; makna: fraksi jarak scroll yang **tidak** diikuti lapis itu, jadi lapis jauh paling lambat); konten depan `.landing-hero-wrap` (teks + kartu Semeru yang ada, tanpa atribut parallax).
- Hero: band gelap `background: var(--simaksi-sidebar)`, sudut `--simaksi-radius-modal`, teks putih/`rgba(255,255,255,.88)`, judul `--simaksi-fs-display`, `:focus-visible` putih. Tombol outline di hero memakai varian terang agar kontras ≥ 4,5:1.

- [ ] **Step 1: Tulis test gagal**
  - `test_landing_renders`: `GET /` → 200.
  - `test_hero_has_three_parallax_layers_slowest_first`: ambil semua `data-speed="..."` di dalam `data-hero` → `['0.15','0.3','0.45']`.
  - `test_hero_decoration_is_hidden_from_assistive_tech`: SVG siluet punya `aria-hidden="true"`.
- [ ] **Step 2: Jalankan** — `php artisan test --filter=LandingPageTest` → `test_landing_renders` lulus, 2 FAIL.
- [ ] **Step 3: Implementasi** markup + CSS hero. Lapis parallax `position:absolute; inset:-10% 0 0; will-change:transform; pointer-events:none`.
- [ ] **Step 4: Jalankan** → 3 passed.
- [ ] **Step 5: Serahkan diff.**

### Task 4: Landing — panggung fitur + jalur gunung (markup statis)

**Files:**
- Modify: `resources/views/landing.blade.php` (section "Kenapa SIMAKSI" dan "Gunung Populer" + CSS)
- Test: `tests/Feature/LandingPageTest.php`

**Interfaces:**
- Produces (dipakai Task 5):
  - `section[data-feature-pin]` berisi kolom kiri (judul, `[data-feature-step]` ×3 berisi nomor 1–3, `[data-feature-progress]` bar) dan `[data-feature-stage]` berisi 3 `article[data-feature-panel]` dengan teks fitur yang ada, tidak diubah.
  - `section[data-hscroll]` berisi `[data-hscroll-track]` dengan 8 `a.landing-gunung-card` ke `route('gunung.index')`.
- CSS dasar (tanpa JS / reduced motion): fitur = grid (1 kolom HP, 3 kolom ≥ 992px); jalur gunung = `display:flex; overflow-x:auto; scroll-snap-type:x mandatory;` kartu `scroll-snap-align:start; flex:0 0 min(80vw, 320px)`, scrollbar tetap ada agar bisa digeser dengan mouse. Halaman sendiri tidak boleh melebar.
- CSS mode efek (hanya `html.landing-motion` dan `min-width:768px`): panel fitur ditumpuk di panggung (`position:absolute; inset:0`), panel non-aktif `opacity:0`; jalur gunung `overflow:visible` (digeser oleh transform).
- Kartu gunung, urutan: Merapi (DIY–Jawa Tengah), Lawu (Jawa Tengah–Jawa Timur), Arjuno (Jawa Timur), Ceremai (Jawa Barat; file `GunungCeremai.jpg`), Slamet (Jawa Tengah), Kerinci (Jambi; `Gunung_Kerinci.png`), Agung (Bali), Merbabu (Jawa Tengah). Tiap `<img>`: `loading="lazy"`, `decoding="async"`, `width`/`height` = ukuran asli file, `alt="Gunung <Nama>"`.

- [ ] **Step 1: Tulis test gagal**
  - `test_feature_stage_has_three_panels`: hitung `data-feature-panel` = 3, `data-feature-step` = 3; teks "Pendaftaran Mudah", "Aman &amp; Terpercaya", "Panduan Lengkap" tetap ada.
  - `test_gunung_track_has_eight_cards`: hitung `class="landing-gunung-card"` = 8.
  - `test_low_resolution_photos_are_not_used`: `assertDontSee('GunungRinjani.jpg')`, `assertDontSee('GunungBromo.jpg')`.
  - `test_gunung_images_are_lazy_and_sized`: setiap `<img` di dalam `data-hscroll-track` punya `loading="lazy"`, `width="`, `height="`.
- [ ] **Step 2: Jalankan** — `php artisan test --filter=LandingPageTest` → 4 FAIL baru.
- [ ] **Step 3: Implementasi** markup + CSS kedua section.
- [ ] **Step 4: Jalankan** → 7 passed.
- [ ] **Step 5: Serahkan diff.**

### Task 5: Script efek + pemeriksaan browser

**Files:**
- Create: `resources/views/partials/landing-motion.blade.php` (2 tag `<script src>` GSAP terkunci + 1 `<script>` inline)
- Modify: `resources/views/landing.blade.php` (`@push('scripts') @include('partials.landing-motion') @endpush`)
- Test: `tests/Feature/LandingPageTest.php`
- Alat cek (di luar repo): `<scratchpad>/ui-check/check.mjs` dengan `puppeteer-core` memakai `C:\Program Files\Google\Chrome\Application\chrome.exe`, terhadap `php artisan serve --port=8002` dengan `SESSION_DRIVER=array`, `CACHE_STORE=array`, `DB_CONNECTION=sqlite`, `DB_DATABASE=:memory:`, `DB_URL=` (landing tidak butuh DB).

**Interfaces:**
- Consumes: atribut dari Task 3 dan 4.
- Perilaku script:
  - Keluar diam-diam bila `window.gsap` atau `window.ScrollTrigger` tidak ada.
  - `gsap.registerPlugin(ScrollTrigger)`; `ScrollTrigger.config({ ignoreMobileResize: true })`.
  - `gsap.matchMedia().add({ motion: '(prefers-reduced-motion: no-preference)', wide: '(min-width: 768px)' }, ctx => {...})`:
    - `motion` saja: parallax hero — tiap `[data-parallax-layer]` `y` dianimasikan ke `heroHeight * speed` dengan `scrollTrigger: { trigger: '[data-hero]', start: 'top top', end: 'bottom top', scrub: true }`; reveal ringan (`opacity`, `y: 24`) untuk panel fitur saat **tidak** `wide`.
    - `motion && wide`: tambah `landing-motion` ke `<html>`; pin `[data-feature-pin]` (`end: '+=' + panels * innerHeight`, `scrub: true`, `snap: 1/(panels-1)`), timeline mengganti panel aktif dan mengisi `[data-feature-progress]` (`scaleX`), menandai `[data-feature-step].is-active`; pin `[data-hscroll]` dengan `x: () => -(track.scrollWidth - track.clientWidth)` pada track, `end: () => '+=' + (track.scrollWidth - track.clientWidth)`, `invalidateOnRefresh: true`, `scrub: true`.
    - Fungsi cleanup yang dikembalikan menghapus `landing-motion` dan `is-active`.
  - `window.addEventListener('load', () => ScrollTrigger.refresh())`.
  - Panel yang tidak aktif tidak diberi `aria-hidden`; fokus keyboard pada kartu gunung yang di luar layar memanggil `ScrollTrigger` scroll ke posisinya (`card.addEventListener('focus', ...)` → `window.scrollTo` ke titik progres kartu itu) saat `landing-motion` aktif.

- [ ] **Step 1: Tulis test gagal**
  - `test_gsap_is_pinned_and_landing_only`: `GET /` berisi kedua URL GSAP 3.13.0; `GET /panduan` dan `GET /login` tidak berisi `gsap`.
  - `test_motion_respects_reduced_motion`: `GET /` berisi `prefers-reduced-motion: no-preference` dan `min-width: 768px`.
- [ ] **Step 2: Jalankan** → 2 FAIL.
- [ ] **Step 3: Implementasi** partial + push.
- [ ] **Step 4: Jalankan** — `php artisan test --filter="LandingPageTest|UiFoundationTest"` → 15 passed.
- [ ] **Step 5: Siapkan alat cek** — di scratchpad: `npm init -y` lalu `npm i puppeteer-core@24` (tidak menyentuh `package.json` repo).
- [ ] **Step 6: Tulis `check.mjs`** yang mencetak satu baris PASS/FAIL per pemeriksaan:
  1. Lebar 360, 768, 1280 di `/`, `/panduan`, `/login`: `document.documentElement.scrollWidth <= innerWidth`.
  2. Grain: `getComputedStyle(document.body, '::before').pointerEvents === 'none'`; `elementFromPoint` di tengah tombol "Daftar Sekarang" hero mengembalikan tombol itu (atau anaknya).
  3. 1280: ada ≥ 2 `.pin-spacer`; setelah `scrollTo(0, 400)` transform lapis `data-speed="0.15"` ≠ `none` dan lebih kecil nilainya daripada lapis `0.45`.
  4. 1280: scroll ke tengah pin fitur → tepat satu panel `opacity > 0.5`; scroll melewati pin gunung → transform track berakhir di `-(scrollWidth - clientWidth)` ±2px.
  5. 375: tidak ada `.pin-spacer`; `[data-hscroll-track]` `overflow-x` = `auto`.
  6. `emulateMediaFeatures([{name:'prefers-reduced-motion', value:'reduce'}])` sebelum load: `ScrollTrigger.getAll().length === 0`, `<html>` tanpa `landing-motion`.
  7. Request ke `cdn.jsdelivr.net/npm/gsap` di-abort: 3 panel fitur dan 8 kartu `offsetHeight > 0`, cek 1 lulus.
  8. Resize 1280 → 375 → 1280 dalam satu halaman: `.pin-spacer` 2 → 0 → 2, tidak ada error console.
  Simpan screenshot `/` di 360, 768, 1280 (scroll 0 dan di tengah pin fitur) ke `<scratchpad>/ui-check/shots/`.
- [ ] **Step 7: Jalankan** — `node check.mjs` → semua baris PASS. Lihat screenshot; perbaiki tampilan bila ada yang janggal (teks tertutup, grain terlalu kuat, kartu terpotong), ulangi sampai PASS dan rapi.
- [ ] **Step 8: Serahkan diff.**

### Task 6: Verifikasi tahap 1 dan serah terima

**Files:** tidak ada perubahan baru.

- [ ] **Step 1:** `php artisan test` → hanya 21 kegagalan Breeze baseline; `LandingPageTest`, `UiFoundationTest`, `LoginPageTest`, `PendaftaranCreatePageTest` lulus.
- [ ] **Step 2:** `node check.mjs` sekali lagi → semua PASS.
- [ ] **Step 3:** `git status` hanya menunjukkan file di bagian Files task 1–5 plus dokumen spec/plan.
- [ ] **Step 4:** Laporkan ke pemilik: ringkasan perubahan, lokasi screenshot, hasil cek, dan apa yang tidak diverifikasi (mis. Safari iOS asli). Tunggu persetujuan sebelum tahap 2.
