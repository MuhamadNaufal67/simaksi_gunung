# SIMAKSI UI Refresh — Tahap 2 (Publik & User) Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Bring the public and user pages onto the tahap-1 foundation (page header, hero band, card surfaces, `.table-stack`, split auth layout) so every routed non-admin page looks like one family and reads well at 360/768/1280px.

**Architecture:** Markup/class/attribute changes in Blade only, plus a few shared rules in `partials/simaksi-tokens.blade.php`. No scroll animation outside the landing page. Every JS hook (`id`, `name`, `data-*`, classes a script queries) stays as is.

**Tech Stack:** Laravel 12 Blade, Bootstrap 5.3.2 + Font Awesome 6 via CDN, PHPUnit (SQLite in-memory), puppeteer-core + local Chrome for browser checks.

**Spec:** `docs/superpowers/specs/2026-12-06-simaksi-ui-refresh-design.md` (§5.1, §5.2 auth, §5.4, §6 tahap 2, §7)

## Global Constraints

- No front-end build; assets via CDN only. No new JS files under `public/` (Vercel serves only `/images/*`, `/favicon.ico`, `/robots.txt` from `public/`).
- Single style source stays `resources/views/partials/simaksi-tokens.blade.php`. Page-only styles go in that page's `<style>`.
- Text contrast ≥ 4.5:1 measured against the darkest grain pixel; control borders ≥ 3:1. Small text on the page background uses `--simaksi-accent`, not `.text-primary`.
- No logic changes: no controller, model, route, query or `<script>` body changes. Renaming `id`, `name`, `data-*` or script-queried classes is forbidden; adding attributes (`id`, `for`, `data-label`, `loading`) is allowed.
- No GSAP or ScrollTrigger outside `landing`. Only hover/focus transitions, all disabled by `prefers-reduced-motion: reduce`.
- No `git add`/`commit`/`push`/`stash`/`checkout`. No Claude author/co-author attribution anywhere. The owner commits.
- Test baseline: `php artisan test` = 21 failures, all in `tests/Feature/Auth/*` and `ProfileTest` (Breeze, pre-existing). Any other failure is a regression.
- Browser checks run only against a throwaway server from the scratchpad (`ui-check/serve.ps1`, port 8002). Any migration/seed runs only against a SQLite file inside the scratchpad, never against `.env` or Neon.

## Out of scope (report only)

- `pendaftaran/bayar`: route `pendaftaran.bayar` → `PendaftaranController@bayar`, but that method does not exist and nothing renders the view, so the page cannot be opened. Skipped under spec §6 ("view tanpa route dilewati"); reported to the owner.
- `admin.peminjaman.show` missing view (already reported in tahap 1).
- Deferred landing minors M1–M7 from tahap 1 stay deferred unless the owner asks.

## Review Focus

1. **Long unbroken text at 360px** (long gunung name, long rute description, long email): it must wrap inside its card and never widen the page.
2. **Empty data** (no gunung, no rute, no pendaftaran): the empty-state row/card renders as one readable card, including the `colspan` row inside `.table-stack`.
3. **`pendaftaran/create` script hooks**: every id/name the 900-line script reads is still in the DOM, and an invalid submit still shows validation without a JS error.
4. **Keyboard focus on lifted cards**: cards with `stretched-link` inside `overflow:hidden` must still show a visible focus ring.
5. **Auth split at laptop sizes** (1024×700, 1280×720): the form stays fully reachable by page scroll; no nested scroll box; the brand panel never covers the form.

---

### Task 1: Shared pieces in the token file

**Files:**
- Modify: `resources/views/partials/simaksi-tokens.blade.php`
- Test: `tests/Feature/UiFoundationTest.php`

**Interfaces:**
- Produces: CSS classes `.simaksi-hero` (restyled band with ridge), `.card-lift`, `.auth-split`, `.auth-panel`, `.auth-panel-points`; token `--simaksi-ridge`. Tasks 2–5 use these names.

- [ ] **Step 1: Write failing tests** in `UiFoundationTest` (render `/login`, which includes the token partial):
  - `test_hero_band_uses_ridge_art`: response contains `--simaksi-ridge:url("data:image/svg+xml` and a `.simaksi-hero{` rule containing `var(--simaksi-ridge)`.
  - `test_card_lift_respects_reduced_motion`: contains `.card-lift:hover` and `.card-lift:focus-within`, and the `prefers-reduced-motion: reduce` block lists `.card-lift:hover` with `transform:none`.
  - `test_auth_split_rules_exist`: contains `.auth-split{` and `.auth-panel{` and a `@media (max-width: 991.98px)` rule that sets `.auth-panel{display:none;}`.
- [ ] **Step 2: Run** `php artisan test --filter=UiFoundationTest`. Expected: the 3 new tests FAIL, the 6 old ones pass.
- [ ] **Step 3: Implement** in the token file:
  - `--simaksi-ridge`: one-path mountain-ridge SVG data URI (viewBox `0 0 1440 160`, fill `#0e3122`, `preserveAspectRatio="none"`).
  - `.simaksi-hero`: `background: var(--simaksi-ridge) bottom / 100% 48% no-repeat, linear-gradient(135deg, var(--simaksi-sidebar), var(--simaksi-accent))`, `color:#fff`, `border:0`, `position:relative`, `overflow:hidden`. Keep the existing `.text-white-50` and `:focus-visible` rules.
  - `.card-lift`: transition of `transform` and `box-shadow` with `--simaksi-dur-base`/`--simaksi-ease`; on `:hover` and `:focus-within`, `translateY(-2px)` + `--simaksi-shadow-lg`. Add `.card-lift:hover` to the existing reduced-motion `transform:none` list.
  - `.auth-split`: grid with 2 columns ≥ 992px (`minmax(0,5fr) minmax(0,6fr)`), max-width 1040px. `.auth-panel` uses the `.simaksi-hero` look (dark band + ridge), white text, `padding` `--simaksi-space-12`, `border-radius` card. Below 992px, `.auth-panel{display:none;}`. `.auth-panel-points` is a list with check icons.
- [ ] **Step 4: Run** `php artisan test --filter=UiFoundationTest`. Expected: 9 passed.
- [ ] **Step 5: Ledger** `Task 1: complete` (no commit).

### Task 2: Public pages (panduan, tentang, gunung index/search, gunung show, rute index, rute by gunung)

**Files:**
- Modify: `resources/views/panduan/index.blade.php`, `tentang/index.blade.php`, `gunung/index.blade.php`, `gunung/show.blade.php`, `rute_pendakian/index.blade.php`, `rute_pendakian/index_by_gunung.blade.php`
- Create test: `tests/Feature/PublicPagesTest.php`

**Interfaces:**
- Consumes: `.page-heading`, `.page-heading-eyebrow`, `.page-heading-bar`, `.page-heading-actions` (tahap 1); `.simaksi-hero`, `.card-lift` (Task 1).

Rules for all six pages:
- Drop the `<section class="container py-4 py-md-5">` wrapper and use a plain `<section>`. `layouts/main` already gives `main` its vertical padding and `.app-content` its width; the old wrapper doubled both.
- The header becomes `.page-heading` with `.page-heading-eyebrow`, `h1`, `p`. Eyebrows: panduan "Sebelum mendaki", gunung index/search "Jelajahi", both rute pages "Jalur resmi". Tentang and gunung/show keep their hero, now as `.simaksi-hero` (Task 1), with the `h1` inside.
- Card images get `loading="lazy" decoding="async" width height`: gunung and rute cards `width="600" height="360"`, team avatars `width="96" height="96"`. Keep the gunung/show main image eager.
- Link cards (gunung index, rute cards) get `.card-lift`. The Maps button keeps `position-relative z-2`.
- Empty states use `.empty-state` with a `fa-mountain`/`fa-route` icon (`aria-hidden`).
- Panduan: the 5 steps become an `<ol class="row g-3 list-unstyled">` whose items are `<li class="col-…">`. The `h2` text is unchanged.
- Gunung index search form: label `for="gunungSearch"` with `id="gunungSearch"` on the input (`data-search-input` stays). Remove the `&nbsp;` label and use `align-items-end`. In search mode, the result card moves into `.page-heading-actions`.
- Long text: card titles and descriptions get `text-break`.

- [ ] **Step 1: Write failing tests** in `PublicPagesTest` (`RefreshDatabase`, `Http::fake()` in `setUp`):
  - `test_public_pages_have_single_h1_and_page_heading`: data provider `/panduan`, `/tentang`. Exactly one `<h1`. Contains `page-heading-eyebrow` on panduan and `simaksi-hero` on tentang. Does not contain `container py-4 py-md-5`.
  - `test_panduan_steps_are_an_ordered_list`: `/panduan` contains `<ol` and 5 `<li`.
  - `test_gunung_search_cards_are_lazy_and_lifted`: create a `Gunung` (`nama_gunung` "Gunung Uji", `lokasi`, `ketinggian` 3000, `deskripsi`, `harga_simaksi` 20000, `gambar` "GunungLawu.jpg"). `GET /gunung/search?q=Uji` contains `loading="lazy"`, `card-lift`, `for="gunungSearch"`, `id="gunungSearch"` and `data-search-input`.
  - `test_gunung_search_empty_state`: `GET /gunung/search?q=zzz` contains `empty-state`.
  - `test_authed_public_pages_render`: as a `User` (role user), `/gunung`, `/gunung/{id}`, `/rute_pendakian`, `/rute-by-gunung/{id}` each return 200, contain exactly one `<h1`, and do not contain `container py-4 py-md-5`. Create the `RutePendakian` with `gunung_id`, `nama_rute`, `deskripsi`, `harga`.
- [ ] **Step 2: Run** `php artisan test --filter=PublicPagesTest`. Expected: FAIL on the eyebrow, `<ol`, lazy, `for=`, empty-state and container assertions.
- [ ] **Step 3: Implement** the rules above in the six views.
- [ ] **Step 4: Run** `php artisan test --filter="PublicPagesTest|NavActiveStateTest|UiFoundationTest"`. Expected: all pass.
- [ ] **Step 5: Ledger** `Task 2: complete`.

### Task 3: User dashboard and pendaftaran index/edit

**Files:**
- Modify: `resources/views/user/dashboard.blade.php`, `pendaftaran/index.blade.php`, `pendaftaran/edit.blade.php`
- Create test: `tests/Feature/UserPagesTest.php`

**Interfaces:**
- Consumes: `.table-stack` + `td[data-label]` + `td.table-stack-actions` (tahap 1); `.simaksi-hero`, `.page-heading-bar`.

Decisions:
- **Dashboard.**
  - The greeting `div.greeting` becomes `h1.greeting`, and the hero gets the class `simaksi-hero` next to `dash-hero`.
  - Each `div.section-title` becomes `h2.section-title`.
  - Gunung card `h5` becomes `h3`; change the CSS selector to `.gunung-card-body h3`. Thumbnails get `loading="lazy" decoding="async" width="400" height="128"`.
  - The history table becomes `<div class="card-simaksi"><div class="table-responsive"><table class="table table-hover align-middle table-stack">`. Each cell gets a `data-label` (Gunung, Tanggal Pendakian, Status, Pembayaran) and the action cell gets `class="table-stack-actions"`.
  - Delete the now-unused `.history-table*` CSS. Keep `.btn-row-action` styling, moved to a selector without `.history-table`.
- **Pendaftaran index.**
  - Wrap the heading in `.page-heading-bar`, with the "Tambah" button as a `.page-heading-actions` link labelled "Tambah Pendaftaran". Remove it from the card header so there is one primary action.
  - The card header `h5` becomes `h2 class="h5"`.
  - The table gets `table-stack`, `data-label` on every non-empty-row `td` (#, Pendaftar, Gunung, Rute, Tanggal, Status, Pembayaran, Aksi), and `table-stack-actions` on the action cell. The empty `colspan` row stays as is.
  - Fix the header mismatch: the table has 9 `th` but 8 `td` per row (there is no separate "Jumlah" cell; jumlah is shown under Tanggal). Remove the "Jumlah" `th`; the `colspan` becomes 8.
- **Pendaftaran edit.**
  - Section `h5` headings become `h2 class="h5"`.
  - Every readonly field's `label` gets `for` and the matching input gets an `id` (`detailGunung`, `detailRute`, `detailTanggalNaik`, `detailTanggalTurun`, `detailJumlah`, `detailUser`). Their now-redundant `aria-label` is dropped.
  - The action row stacks full width below 576px (`flex-column flex-sm-row`).

- [ ] **Step 1: Write failing tests** in `UserPagesTest` (`RefreshDatabase`, `Http::fake()`). Seed one user, one gunung, one rute, and one pendaftaran (`status` pending, `status_pembayaran` belum, `jumlah_pendaki` 2, dates).
  - `test_dashboard_has_h1_and_stacked_history`: `/dashboard` has one `<h1`, `table-stack`, `data-label="Gunung"`, `table-stack-actions`, and no `history-table`.
  - `test_pendaftaran_index_table_stacks_on_phones`: `/pendaftaran` has `table-stack`, `data-label="Status"`, `data-label="Aksi"` and `page-heading-actions`. The count of `<th` equals the count of `data-label=` in the first row (8).
  - `test_pendaftaran_index_empty_state`: a second user with no pendaftaran sees `colspan="8"` and "Belum ada data pendaftaran."
  - `test_pendaftaran_edit_labels_are_linked`: `/pendaftaran/{id}/edit` has `for="detailGunung"` and `id="detailGunung"`, and no `<h5 class="fw-bold mb-3">`.
- [ ] **Step 2: Run** `php artisan test --filter=UserPagesTest`. Expected: FAIL. If a page 500s because of an external call, rule on it and ledger the ruling. `Http::fake()` is expected to cover `PeminjamanApiService`.
- [ ] **Step 3: Implement** the decisions above.
- [ ] **Step 4: Run** `php artisan test --filter="UserPagesTest|NavActiveStateTest"`. Expected: all pass.
- [ ] **Step 5: Ledger** `Task 3: complete`.

### Task 4: Pendaftaran create (markup only, script untouched)

**Files:**
- Modify: `resources/views/pendaftaran/create.blade.php`, lines 1–237 and the modal markup only. Lines 239–1148 (`<script>` blocks) are not edited.
- Test: `tests/Feature/PendaftaranCreatePageTest.php`

Decisions:
- Each section header (`div.d-flex … fw-bold` inside `.card-header`, 6 of them) becomes an `h2 class="h6 mb-0 d-flex align-items-center gap-2 fw-bold"` with the same text and icon.
- The form shell padding `p-4 p-md-5` becomes `p-3 p-md-5`, so phones get 16px.
- The modal title `h5` stays (inside a dialog; its id is referenced by `aria-labelledby`).
- Final submit row: unchanged classes (already stacks on phones).

- [ ] **Step 1: Write failing tests** in `PendaftaranCreatePageTest`:
  - `test_create_form_keeps_script_hooks`: as a user, `/pendaftaran/create` contains every hook, each as `id="…"` or `name="…"`:
    - ids: `formPendaftaran`, `gunung_id`, `rute_pendakian_id`, `anggotaContainer`, `alatContainer`, `totalBiayaAlat`, `totalBiayaKeseluruhan`, `agreeDummy`, `modalPembayaran`, `modalBiayaAlatContainer`.
    - Read the full `getElementById`/`querySelector` list from lines 239–1148 first and include every id they reference.
  - `test_create_sections_are_headings`: 6 occurrences of `<h2 class="h6`.
- [ ] **Step 2: Run** `php artisan test --filter=PendaftaranCreatePageTest`. Expected: the hooks test PASSES (it guards the existing state) and the headings test FAILS.
- [ ] **Step 3: Implement** the decisions above.
- [ ] **Step 4: Run** `php artisan test --filter=PendaftaranCreatePageTest`. Expected: all pass. Then run `git diff --stat` and a diff restricted to lines 239–1148. Expected: no changes inside `<script>` blocks.
- [ ] **Step 5: Ledger** `Task 4: complete`.

### Task 5: Login and register (brand panel + form card)

**Files:**
- Create: `resources/views/partials/auth-panel.blade.php`
- Modify: `resources/views/auth/login.blade.php`, `resources/views/auth/register.blade.php`
- Test: `tests/Feature/LoginPageTest.php`, new `tests/Feature/RegisterPageTest.php`

**Interfaces:**
- Consumes: `.auth-split`, `.auth-panel`, `.auth-panel-points` (Task 1).
- Produces: `@include('partials.auth-panel', ['heading' => string, 'points' => string[]])`, which renders `<aside class="auth-panel">` containing the logo, the heading as `<p class="h3">` (not a second h1), and the `points` list.

Decisions:
- Wrap `.auth-shell` content as `<div class="auth-split">` + panel + existing `.auth-card`. `.auth-shell` max-width becomes 1040px ≥ 992px and keeps 440px (login) / 560px (register) below 992px.
- Login panel: "Satu akun untuk semua pendakianmu" with these points:
  - "Ajukan SIMAKSI online"
  - "Pantau status persetujuan"
  - "Cetak bukti izin PDF"
- Register panel: "Mulai mendaki dengan izin resmi" with these points:
  - "Data jalur resmi"
  - "Panduan keselamatan"
  - "Pembayaran terintegrasi"
- On ≥ 992px the in-card `.auth-brand` row is hidden (the panel carries the brand). Below 992px it stays.
- Register: remove the nested scroll box. Delete the `.auth-body{max-height:76vh; overflow-y:auto}` and scrollbar rules; keep the `.auth-body` wrapper element.
- Login: `label for="email"` + `id="email"` on the email input. The script uses `input[name="email"]`, which is unchanged.
- Scripts, `id`s, `name`s and `onclick="togglePassword()"` are untouched.

- [ ] **Step 1: Write failing tests**:
  - `LoginPageTest::test_login_has_brand_panel_and_one_h1`: `/login` contains `auth-split` and `class="auth-panel"`, exactly one `<h1`, `for="email"` and `id="loginForm"`.
  - `RegisterPageTest::test_register_has_brand_panel_without_nested_scroll`: `/register` contains `auth-panel`, exactly one `<h1`, `id="registerForm"`, and does not contain `max-height:76vh`.
- [ ] **Step 2: Run** `php artisan test --filter="LoginPageTest|RegisterPageTest"`. Expected: FAIL.
- [ ] **Step 3: Implement** the partial and the two pages.
- [ ] **Step 4: Run** the same filter. Expected: pass.
- [ ] **Step 5: Ledger** `Task 5: complete`.

### Task 6: Browser verification and full suite

**Files (scratchpad only, not the repo):**
- Modify: `<scratchpad>/ui-check/serve.ps1` to accept `-Persistent`. With it, it uses a SQLite file in the scratchpad plus `SESSION_DRIVER=file`, and runs `migrate --force` and the seeders `GunungSeeder` and `RutePendakianSeeder` against that file only. It creates one user via tinker with a throwaway password. It also creates one gunung with a 60-character name and a 400-character unbroken description (Review Focus 1).
- Create: `<scratchpad>/ui-check/pages.mjs`

- [ ] **Step 1: Write `pages.mjs`** with these checks:
  - Pages and viewports: every tahap-2 page (guest: `/panduan`, `/tentang`, `/gunung/search?q=a`, `/login`, `/register`; after logging in through the real form: `/dashboard`, `/gunung`, `/gunung/{id}`, `/rute_pendakian`, `/rute-by-gunung/{id}`, `/pendaftaran`, `/pendaftaran/{id}/edit`, `/pendaftaran/create`) at 360×740, 768×1024, 1280×800, plus auth pages at 1024×700 (Review Focus 5).
  - Layout: no page overflow (`scrollWidth <= innerWidth`).
  - Grain: `body::before` has `pointer-events:none`.
  - Clickability: for every visible `a, button, input, select`, `elementFromPoint` at its center is the element or inside it.
  - Contrast: `.text-muted` and `.form-text` contrast ≥ 4.5 against the darkest grain pixel (reuse the contrast helper from `check.mjs`).
  - Heading: exactly one `h1`.
  - Focus ring: tabbing to the first `.card-lift` link gives a non-`none` outline that is not clipped, i.e. the outline box sits inside the viewport and the card does not hide it (Review Focus 4).
  - `/pendaftaran` at 360px: rows render as cards (`display:block` on `tr`).
  - `/pendaftaran/create`: submitting empty shows at least one `.invalid-feedback`/`.is-invalid`, with zero `pageerror` events (Review Focus 3).
  - Report: print a PASS/FAIL line per check; save screenshots to `ui-check/shots/t2-*`.
- [ ] **Step 2: Run** `serve.ps1 -Persistent`, then `node pages.mjs`. Expected: `ALL PASS`. On FAIL: fix the view, add a PHPUnit assertion if the cause is markup, and re-run.
- [ ] **Step 3: Re-run tahap-1 `check.mjs`**. Expected: `ALL PASS` (no landing regression from the token changes).
- [ ] **Step 4: Run** `php artisan test > <workspace>/suite.log`. Expected: 21 failures, all in `tests/Feature/Auth/*` and `ProfileTest`; every other test passes.
- [ ] **Step 5: Stop the server; ledger** `Task 6: complete`. Then do the final review (fresh reviewer on the whole diff), fix pass, and report to the owner with screenshots of 360px and 1280px for dashboard, pendaftaran index, gunung index and login.
