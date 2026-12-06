# SIMAKSI UI Refresh — Tahap 3 (Admin) Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Bring the admin panel (layout + 12 routed pages) onto the shared foundation: an accessible off-canvas sidebar on phones, one page-header pattern, `.table-stack` tables, and consistent forms. Readable and usable at 360/768/1280px.

**Architecture:**
- Changes are limited to markup, classes and attributes in the admin Blade views, plus admin-chrome CSS in `admin/layouts/app.blade.php` and a few shared rules in `partials/simaksi-tokens.blade.php`.
- The only script that changes is the small sidebar-toggle IIFE in the admin layout (spec §5.2 asks for keyboard focus, a close button and Escape).
- The validation/confirm script and every page script stay byte-identical.

**Tech Stack:** Laravel 12 Blade, Bootstrap 5.3.2 + Font Awesome 6 via CDN, PHPUnit (SQLite in-memory), puppeteer-core + local Chrome.

**Spec:** `docs/superpowers/specs/2026-12-06-simaksi-ui-refresh-design.md` (§5.1, §5.2 admin, §5.4, §6 tahap 3, §7)

## Global Constraints

- Everything in tahap 2's Global Constraints still holds:
  - no build, CDN only;
  - single token file;
  - contrast ≥ 4.5:1 on grain;
  - no controller/model/route/query changes;
  - no renaming of `id`, `name`, `data-*` or script-queried classes;
  - no git writes and no Claude attribution;
  - baseline 21 Breeze failures;
  - browser checks only against the guarded scratchpad server.
- Script exceptions:
  - The sidebar IIFE (`admin/layouts/app.blade.php`, "Sidebar toggle (mobile off-canvas)") may be rewritten.
  - The `notify/toast/alert` block and the validation/confirm block stay byte-identical. So do the page scripts in `pendaftaran/index` (`confirmStatusChange`), `pendaftaran/show` (map), `pembayaran/index` and `peminjaman/index` (`showDetailModal`).
- Every `onclick`/`onchange` attribute, form `id`, `data-confirm-*`, `data-validate`, `data-current-status` and modal `id` stays as is.

## Out of scope (report only)

- **`admin/pembayaran/index` crashes as soon as a paid pendaftaran exists.**
  - The view reads `$p->pendaftaran->…`, `$p->id_pembayaran` and `$p->status`.
  - It also links `admin.pembayaran.show/edit/destroy`, which are not routes.
  - `AdminController@pembayaranIndex` passes `Pendaftaran` rows.
  - It only renders while the list is empty.
- **The pembayaran and peminjaman pages are hidden from the sidebar** on purpose (commented "sesuai permintaan"). They get the visual pass but stay unlinked.
- **`admin.peminjaman.show`** renders a missing view (already reported).
- **`pendaftaran/index` (admin) calls `$(document).ready`** without jQuery, the same pre-existing console error as on the user create page.

## Review Focus

1. **Phone sidebar closed:** none of its links can be reached with Tab; screen readers don't read it.
2. **Phone sidebar open:**
   - focus moves into it;
   - Escape, the close button and the backdrop all close it;
   - focus returns to the toggle;
   - the page behind doesn't scroll.
3. **Resizing between desktop and phone while the sidebar is open** leaves no stuck backdrop, hidden sidebar or locked scroll.
4. **Users page:** the per-row edit modals still open and submit after being moved out of `<tbody>` (invalid HTML today).
5. **Dense admin tables at 360px:** status `<select>` and the action buttons stay usable inside stacked cards; long emails and names wrap.

---

### Task 1: Shared rules (tokens)

**Files:**
- Modify: `resources/views/partials/simaksi-tokens.blade.php`
- Test: `tests/Feature/UiFoundationTest.php`

**Interfaces:**
- Produces:
  - `.table-stack tbody td[colspan]` centred on phones; this also fixes tahap-2 deferred minor "empty rows left-aligned".
  - `.table-stack-actions .form-select` fills the row.
  - `.simaksi-dl`: a definition-list layout for detail pages, 2 columns ≥ 576px (`dt` muted label, `dd` value, `overflow-wrap:anywhere`).

- [ ] **Step 1: Write failing tests**
  - `test_stacked_empty_rows_stay_centred`: contains `.table-stack tbody td[colspan]{text-align:center !important;}`.
  - `test_stacked_actions_select_fills_row`: contains `.table-stack tbody td.table-stack-actions .form-select{`.
  - `test_detail_list_rule_exists`: contains `.simaksi-dl{`.
- [ ] **Step 2: Run** `php artisan test --filter=UiFoundationTest`. Expected: 3 new FAIL.
- [ ] **Step 3: Implement** the three rules. The first two go inside the existing `@media (max-width: 767.98px)` `.table-stack` block.
- [ ] **Step 4: Run** the same command. Expected: all pass.
- [ ] **Step 5: Ledger** `Task 1: complete`.

### Task 2: Admin layout (sidebar, topbar, skip link)

**Files:**
- Modify: `resources/views/admin/layouts/app.blade.php`
- Create test: `tests/Feature/AdminLayoutTest.php`

**Interfaces:**
- Produces:
  - `#adminSidebar` (unchanged id), `#sidebarToggleBtn` (unchanged), `#sidebarBackdrop` (unchanged);
  - new `#sidebarCloseBtn`;
  - `<main id="admin-content" tabindex="-1">`;
  - skip link `.skip-link` → `#admin-content`;
  - body class `admin-sidebar-open` while open.

Decisions:
- **Toggle button:**
  - `aria-controls="adminSidebar" aria-expanded="false"`, and its icon gets `aria-hidden`.
- **Inside the sidebar brand row:**
  - a close button `#sidebarCloseBtn`, 44×44, `aria-label="Tutup menu"`, visible only below 992px.
- **Below 992px, closed:**
  - `.admin-sidebar{visibility:hidden}`, with `visibility` in the transition so the slide-out still animates. This takes its links out of the tab order and the accessibility tree.
  - When `.show` is on, `visibility:visible`.
  - Width `min(84vw, var(--sidebar-width))`.
- **Sidebar IIFE rewrite** (same ids):
  - `openSidebar()` adds `.show` to sidebar and backdrop, sets `aria-expanded="true"`, adds `admin-sidebar-open` to `body` (`overflow:hidden`), and focuses the first `.nav-link`.
  - `closeSidebar(returnFocus)` reverses all of that and focuses the toggle when `returnFocus` is true.
  - Escape (keydown on document) closes the sidebar and returns focus.
  - The backdrop and the close button close it and return focus.
  - A `matchMedia('(min-width: 992px)')` change listener closes it without moving focus, so nothing stays stuck after a resize.
- **Active links:** active nav links get `aria-current="page"`. All nav icons get `aria-hidden="true"`.
- **Skip link and focus target:**
  - Skip link: same CSS as `layouts/main`, added to this layout's `<style>`.
  - `main.admin-content-wrap` gets `id="admin-content" tabindex="-1"` and `main:focus{outline:none}`.
- **Topbar:**
  - Below 576px, hide `.crumb-trail`.
  - Height 56px on phones.
  - The title keeps its ellipsis.
- **Flash alerts:** the layout's `btn-close` gets `aria-label="Tutup"`.

- [ ] **Step 1: Write failing tests** in `AdminLayoutTest` (`RefreshDatabase`, `Http::fake()`, an admin made with `User::create([... 'role' => 'admin'])`, `GET /admin/dashboard`):
  - `test_skip_link_targets_admin_content`: contains `class="skip-link" href="#admin-content"` and `id="admin-content"`.
  - `test_sidebar_toggle_announces_state`: contains `aria-controls="adminSidebar"`, `aria-expanded="false"` and `id="sidebarCloseBtn"` with `aria-label="Tutup menu"`.
  - `test_active_admin_link_is_current`: exactly 1 `aria-current="page"`, and it is on the Dashboard link.
  - `test_closed_sidebar_is_hidden_from_tab_order`: the response contains a `@media (max-width: 991.98px)` rule whose `.admin-sidebar{` block contains `visibility:hidden`.
  - `test_admin_scripts_unchanged_except_sidebar`: the `sha1` of the validation/confirm script block, extracted between the markers `function normalizeSpaces` and `}, true);`, equals the value recorded from HEAD in Step 0. Same for the notify block.
- [ ] **Step 0** (before Step 1): record both `sha1`s from `git show HEAD:resources/views/admin/layouts/app.blade.php` into the test as constants.
- [ ] **Step 2: Run** `php artisan test --filter=AdminLayoutTest`. Expected: the 4 structure tests FAIL and the hash test PASSES.
- [ ] **Step 3: Implement** the decisions above.
- [ ] **Step 4: Run** `php artisan test --filter="AdminLayoutTest|UiFoundationTest"`. Expected: all pass.
- [ ] **Step 5: Ledger** `Task 2: complete`.

### Task 3: Admin list pages

**Files:**
- Modify: `admin/dashboard`, `admin/gunung/index`, `admin/rute_pendakian/index`, `admin/pendaftaran/index`, `admin/users/index`, `admin/pembayaran/index`, `admin/peminjaman/index` (all `.blade.php`)
- Create test: `tests/Feature/AdminPagesTest.php`

**Interfaces:**
- Consumes:
  - `.page-heading` / `-bar` / `-actions` / `-eyebrow` (tahap 1);
  - `.table-stack`, `[data-label]`, `.table-stack-actions` (tahap 1–2 + Task 1);
  - `.stat-card` / `.stat-icon-*` (admin layout).

Rules for all seven pages:
- **Header:**
  - Remove wrappers: `container-fluid`, the `row`/`col-12` around the heading, and the in-page duplicate `breadcrumb-simaksi` block (the topbar already shows it).
  - The header becomes `<header class="page-heading"><div class="page-heading-bar"><div>` with eyebrow "Admin", `h1`, `p`, then `</div><div class="page-heading-actions">` with the existing action buttons. Button text, href and `onclick` are unchanged.
- **Stat cards:** on pendaftaran and peminjaman, the stat cards become the dashboard's `.stat-card`/`.stat-icon-*` markup. Their `h6`/`h4` become `span.stat-label`/`span.stat-value`, so no fake headings remain. The numbers and expressions are unchanged.
- **Card headings:** `h5`/`h6` become `h2 class="h5 mb-0 fw-bold"`.
- **Tables:**
  - Add `table-stack` to each table's class list.
  - Every body `td` gets `data-label` equal to its column's `th` text.
  - The action cell gets `class="table-stack-actions"` in addition to its label.
  - Image-only cells (Gambar / Gambar Gunung) get `data-label=""` (full-width row on phones).
  - Empty `colspan` rows stay; their colspan must equal the `th` count.
  - Thumbnails get `loading="lazy" decoding="async"`.
- **Long text:** long values (email, alat list, deskripsi) get `text-break`.
- **Specific fixes:**
  - **Users:**
    - Move the per-row `<div class="modal fade" id="editModal{{ $user->id }}">` out of `<tbody>` into a second `@foreach` after the table (ids and forms unchanged).
    - Remove the page's own `session('error')` alert (the layout already renders it).
    - The role badge uses `badge-primary`/`badge-secondary` (existing token classes).
    - Edit/Hapus buttons sit in a `table-stack-actions` cell; the form stays `data-confirm-*`.
  - **Admin pendaftaran:** the status `<select>` gets `aria-label="Ubah status pendaftaran #{{ id }}"`.
  - **Dashboard:**
    - The table gets `table-stack` and labels.
    - The icon-only "Lihat" button keeps its `aria-label`.
    - The 7 stat icons get `aria-hidden`.
  - **Peminjaman:** the gradient banner header (`btn-outline-light btn-lg`) becomes the standard header with a normal `btn-outline-primary` Refresh button (`onclick` unchanged).

- [ ] **Step 1: Write failing tests** in `AdminPagesTest` (`RefreshDatabase`, `Http::fake()`; admin user; one gunung, one rute, one user-pendaftaran with `status` `menunggu`):
  - `test_admin_list_pages_share_header_and_stacked_tables`:
    - Data provider: `/admin/dashboard`, `/admin/gunung`, `/admin/rute-pendakian`, `/admin/pendaftaran`, `/admin/users`.
    - Each returns 200, has exactly one `<h1`, has a `class="…page-heading-bar` element, and has a `<table class="…table-stack`.
    - The first body row's `data-label=` count equals the `th` count (`/<th[\s>]/`).
    - The response does not contain `container-fluid` or `crumb-title">Manajemen`.
  - `test_hidden_admin_pages_render_empty_state`: `/admin/pembayaran` and `/admin/peminjaman` (with `config(['services.peminjaman_api.url' => ''])`) return 200, have one `<h1`, a `table-stack`, and a `colspan` equal to their `th` count.
  - `test_users_edit_modals_live_outside_the_table`: the substring between `<tbody>` and `</tbody>` contains no `class="modal`, and `id="editModal{id}"` appears exactly once.
  - `test_users_page_shows_error_once`: `withSession(['error' => 'Gagal uji'])` → "Gagal uji" appears exactly once.
  - `test_status_select_is_labelled`: `/admin/pendaftaran` contains `aria-label="Ubah status pendaftaran #`.
  - `test_list_page_scripts_unchanged`: the `sha1` of every `<script>…</script>` block in `pendaftaran/index`, `pembayaran/index` and `peminjaman/index` equals the value recorded from HEAD (record it in Step 0, like Task 2).
- [ ] **Step 2: Run** `php artisan test --filter=AdminPagesTest`. Expected: FAIL, except the script-hash test, which passes. If a page 500s on the seeded data (for example the dashboard's `->gunung->nama_gunung` chain), record that and adjust the seed, not the view.
- [ ] **Step 3: Implement** the rules above, page by page.
- [ ] **Step 4: Run** `php artisan test --filter="AdminPagesTest|AdminLayoutTest"`. Expected: all pass.
- [ ] **Step 5: Ledger** `Task 3: complete`.

### Task 4: Admin forms and detail page

**Files:**
- Modify: `admin/gunung/create`, `admin/gunung/edit`, `admin/rute_pendakian/create`, `admin/rute_pendakian/edit`, `admin/pendaftaran/show` (all `.blade.php`)
- Create test: `tests/Feature/AdminFormsTest.php`

Decisions:
- **Header:** the same `.page-heading` pattern (eyebrow "Admin", `h1`). "Kembali" moves into `.page-heading-actions`.
- **Form shell:**
  - The form loses `card p-4 shadow-sm` and gets `card-simaksi p-3 p-md-4`.
  - The fields sit in `<div class="row g-3">`.
  - Full-width fields are `col-12`. Short pairs are `col-md-6`: Latitude + Longitude, Ketinggian + Harga SIMAKSI, and on the rute forms Gunung + Harga.
- **Errors:**
  - Each field with an `@error` gets `@error('x') is-invalid @enderror` on its control and `aria-describedby="x-error"`.
  - The message becomes `<div id="x-error" class="invalid-feedback d-block">`.
  - Fields that have no `@error` today stay without one; no new validation is shown that the controller doesn't send.
- **Actions:**
  - A bottom row `d-flex flex-column flex-sm-row gap-2 justify-content-end` holds "Batal" (link to the index, `btn-secondary`) and the submit.
  - The submit gets the unified `btn btn-simaksi-primary`, replacing `btn-success`/`btn-primary`.
  - All `name`, `id`, `data-validate`, `data-allowed-ext`, `min*`/`max*`, `required` and `data-confirm-*` attributes are unchanged.
- **Pendaftaran show:**
  - Remove the `container-fluid` and `row`/`col` wrappers around the heading.
  - The two info columns of `<p><strong>` become one `<dl class="simaksi-dl">` per section ("Informasi Pendaftaran", "Identitas Pendaki Utama").
  - `h6` become `h2 class="h5"` (card titles) and `h3 class="h6"` (sections).
  - The anggota table gets `table-stack` with labels.
  - The status form, its `id="status"` select, the map `div#map` and the map script are unchanged.
  - The layout becomes `col-12 col-lg-8` / `col-12 col-lg-4`; the action card is sticky on `lg` (`simaksi-sticky`).

- [ ] **Step 1: Write failing tests** in `AdminFormsTest` (admin user, seeded gunung + rute + pendaftaran):
  - `test_admin_forms_use_two_column_grid`:
    - Data provider: `/admin/gunung/create`, `/admin/gunung/{id}/edit`, `/admin/rute-pendakian/create`, `/admin/rute-pendakian/{id}/edit`.
    - Each has one `<h1`, `page-heading-actions`, `class="row g-3"`, and at least 2 `col-md-6`.
    - Each still has every original `name="…"` (hard-coded in the test). Gunung: `nama_gunung lokasi latitude longitude ketinggian harga_simaksi deskripsi gambar`. Rute: `gunung_id nama_rute deskripsi harga`.
  - `test_admin_form_errors_mark_the_field`: `$this->withViewErrors(['nama_gunung' => 'Nama wajib'])->get('/admin/gunung/create')` contains `is-invalid`, `aria-describedby="nama_gunung-error"`, and `id="nama_gunung-error"`.
  - `test_admin_pendaftaran_show_uses_definition_list`: `/admin/pendaftaran/{id}` has one `<h1`, `<dl class="simaksi-dl"`, `id="status"` and `name="status"`, and does not contain `container-fluid`.
- [ ] **Step 2: Run** `php artisan test --filter=AdminFormsTest`. Expected: FAIL.
- [ ] **Step 3: Implement** the decisions above.
- [ ] **Step 4: Run** `php artisan test --filter="AdminFormsTest|AdminPagesTest|AdminLayoutTest"`. Expected: all pass.
- [ ] **Step 5: Ledger** `Task 4: complete`.

### Task 5: Browser verification and full suite

**Files (scratchpad only):**
- Modify: `ui-check/seed-ui.php`. Add an admin user (`admin-ui@example.test`, throwaway password) and keep the long-name gunung/rute.
- Create: `ui-check/admin.mjs`

- [ ] **Step 1: Write `admin.mjs`.** Log in as the admin through `/login`, then check:
  - **Pages and viewports:** all 12 admin pages (the 7 lists + 4 forms + show) at 360×740, 768×1024, 1280×800.
  - **Per page:**
    - no page overflow;
    - exactly one `h1`;
    - grain `pointer-events:none`;
    - every visible control in `main` passes the hit test;
    - `.text-muted` contrast ≥ 4.5 on grain.
  - **Tables at 360:** in every `.table-stack`, rows are `display:block`, no labelled-cell child sits in the label column, and badges are not stretched (same checks as tahap 2).
  - **Sidebar at 390×844 (Review Focus 1–3):**
    - When closed, `visibility:hidden` and Tab from the skip link never lands inside `#adminSidebar`.
    - Clicking the toggle gives `aria-expanded=true` and puts the focus inside the sidebar.
    - Escape closes it and returns focus to the toggle.
    - Opening and then clicking the backdrop closes it.
    - Opening and then clicking `#sidebarCloseBtn` closes it.
    - Opening, then resizing to 1280 and back to 390, leaves it closed with no `admin-sidebar-open` on `body`.
  - **Sidebar at 1280:** visible, the toggle is hidden, and every link is reachable with Tab.
  - **Users modal (Review Focus 4):**
    - Clicking the first "Edit" opens `#editModal{id}` (`.show`).
    - Its form has `data-confirm-message`.
    - Closing it with "Batal" works.
  - **Pendaftaran status select at 360 (Review Focus 5):** it is in view and at least 44px tall, and changing it opens the SweetAlert confirm. Cancel the confirm; nothing is submitted.
  - **Gunung create:** an empty submit shows `.is-invalid` with no `pageerror` events.
  - **Screenshots:** `shots/t3-*` at 360 and 1280.
  - **Known pre-existing console error:** `$ is not defined` on `/admin/pendaftaran` is allowlisted.
- [ ] **Step 2: Run** `serve-persistent.ps1`, then `node admin.mjs`. Expected: `ALL PASS`. Fix the views and re-run on any FAIL.
- [ ] **Step 3: Re-run** `pages.mjs` (tahap 2) and `check.mjs` (tahap 1). Expected: both `ALL PASS`.
- [ ] **Step 4: Run** `php artisan test`. Expected: 21 failures, all in the baseline Breeze classes.
- [ ] **Step 5: Stop the server; ledger** `Task 5: complete`. Then the final review (fresh reviewer, whole tahap-3 diff), the fix pass, and the report to the owner.
