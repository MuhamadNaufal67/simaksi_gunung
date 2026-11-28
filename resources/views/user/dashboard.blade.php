@extends('layouts.main')

@section('title', 'Dashboard SIMAKSI.COM')

@push('styles')
<style>
    /* ======================================================
       Dashboard User — page-scoped styles on shared tokens
       (partials/simaksi-tokens). --dash-* are aliases only.
       ====================================================== */
    :root{
        --dash-primary:var(--simaksi-primary);
        --dash-primary-dark:var(--simaksi-accent);
        --dash-primary-soft:var(--simaksi-primary-soft);
        --dash-border:var(--simaksi-border);
        --dash-muted:var(--simaksi-muted);
        --dash-text:var(--simaksi-text);
        --dash-radius:var(--simaksi-radius-card);
        --dash-shadow:var(--simaksi-shadow);
        --dash-shadow-hover:var(--simaksi-shadow);
    }

    .dash-wrap{ display:flex; flex-direction:column; gap:var(--simaksi-space-8); }

    /* ---------- Hero ---------- */
    .dash-hero{
        border-radius:var(--simaksi-radius-card);
        border:0;
        color:#fff;
        background:var(--simaksi-accent);
        padding:var(--simaksi-space-8);
        position:relative;
        overflow:hidden;
    }
    .dash-hero :focus-visible{ outline-color:#fff; }
    .dash-hero .greeting{ font-size:clamp(var(--simaksi-fs-lg), 2vw, var(--simaksi-fs-xl)); line-height:var(--simaksi-lh-heading); font-weight:800; letter-spacing:-.01em; margin-bottom:var(--simaksi-space-2); }
    .dash-hero .subtitle{ color:rgba(255,255,255,.88); font-size:var(--simaksi-fs-base); margin-bottom:0; }
    .dash-hero .btn-hero{ background:#fff; border:1px solid #fff; color:var(--simaksi-accent); white-space:nowrap; }
    .dash-hero .btn-hero:hover{ background:var(--simaksi-bg); border-color:var(--simaksi-bg); color:var(--simaksi-accent); }

    /* ---------- Section title ---------- */
    .section-title{
        display:flex; align-items:center; gap:var(--simaksi-space-3);
        font-weight:800; font-size:var(--simaksi-fs-lg); line-height:var(--simaksi-lh-heading); letter-spacing:-.01em;
        color:var(--simaksi-text); margin-bottom:var(--simaksi-space-4);
    }
    .section-title .icon-badge{
        width:40px; height:40px; border-radius:var(--simaksi-radius-control); flex-shrink:0;
        display:flex; align-items:center; justify-content:center;
        background:var(--simaksi-primary-soft); color:var(--simaksi-accent); font-size:var(--simaksi-fs-base);
    }
    .section-head-row{ display:flex; align-items:center; justify-content:space-between; gap:var(--simaksi-space-4); flex-wrap:wrap; margin-bottom:var(--simaksi-space-4); }
    .section-head-row .section-title{ margin-bottom:0; }

    /* ---------- Quick action (pill links) ---------- */
    .quick-action-row{ display:flex; flex-wrap:wrap; gap:var(--simaksi-space-3); }
    .quick-action{
        display:inline-flex; align-items:center; gap:var(--simaksi-space-2);
        min-height:var(--simaksi-touch);
        background:var(--simaksi-card); border:1px solid var(--simaksi-border);
        color:var(--simaksi-text); font-weight:600; font-size:var(--simaksi-fs-sm);
        padding:var(--simaksi-space-2) var(--simaksi-space-4); border-radius:var(--simaksi-radius-pill);
        text-decoration:none; transition:border-color .15s ease, color .15s ease;
    }
    .quick-action i{ color:var(--simaksi-primary); }
    .quick-action:hover{ border-color:var(--simaksi-primary); color:var(--simaksi-accent); }

    /* ---------- Status / stat card ---------- */
    .status-card{
        background:var(--simaksi-card); border:1px solid var(--simaksi-border); border-radius:var(--simaksi-radius-card);
        box-shadow:var(--simaksi-shadow); padding:var(--simaksi-space-6); height:100%;
        display:flex; align-items:center; gap:var(--simaksi-space-4);
    }
    .status-card .status-icon{
        width:48px; height:48px; border-radius:var(--simaksi-radius-control); flex-shrink:0;
        display:flex; align-items:center; justify-content:center; font-size:var(--simaksi-fs-base);
    }
    .status-icon--info{ background:var(--simaksi-info-bg); color:var(--simaksi-info-text); }
    .status-icon--warning{ background:var(--simaksi-warning-bg); color:var(--simaksi-warning-text); }
    .status-icon--success{ background:var(--simaksi-success-bg); color:var(--simaksi-success-text); }
    .status-icon--danger{ background:var(--simaksi-danger-bg); color:var(--simaksi-danger-text); }
    .status-card .status-label{ font-size:var(--simaksi-fs-sm); color:var(--simaksi-muted); font-weight:600; margin-bottom:var(--simaksi-space-1); }
    .status-card .status-value{ font-size:var(--simaksi-fs-xl); font-weight:800; color:var(--simaksi-text); line-height:var(--simaksi-lh-heading); }

    /* ---------- Progress step ---------- */
    .progress-stepper{ display:flex; align-items:flex-start; }
    .progress-step{ flex:1; text-align:center; position:relative; }
    .progress-step .step-dot{
        position:relative; z-index:1;
        width:40px; height:40px; border-radius:50%; margin:0 auto var(--simaksi-space-2) auto;
        display:flex; align-items:center; justify-content:center;
        background:var(--simaksi-bg); color:var(--simaksi-muted); font-size:var(--simaksi-fs-sm); font-weight:700;
        border:2px solid var(--simaksi-border);
    }
    .progress-step .step-label{ font-size:var(--simaksi-fs-sm); font-weight:600; color:var(--simaksi-muted); }
    .progress-step .step-bar{
        position:absolute; top:19px; left:-50%; width:100%; height:2px;
        background:var(--simaksi-border); z-index:0;
    }
    .progress-step:first-child .step-bar{ display:none; }
    .progress-step.is-done .step-dot{ background:var(--simaksi-primary); border-color:var(--simaksi-primary); color:#fff; }
    .progress-step.is-done .step-label{ color:var(--simaksi-accent); }
    .progress-step.is-done .step-bar{ background:var(--simaksi-primary); }
    .progress-step.is-current .step-dot{ background:var(--simaksi-card); border-color:var(--simaksi-primary); color:var(--simaksi-accent); box-shadow:0 0 0 4px var(--simaksi-primary-soft); }
    .progress-step.is-current .step-label{ color:var(--simaksi-accent); }
    .progress-step.is-rejected .step-dot{ background:var(--simaksi-danger-text); border-color:var(--simaksi-danger-text); color:#fff; }
    .progress-step.is-rejected .step-label{ color:var(--simaksi-danger-text); }

    /* ---------- Gunung populer ---------- */
    .gunung-list{ display:grid; grid-template-columns:repeat(auto-fit, minmax(min(224px, 100%), 1fr)); gap:var(--simaksi-space-4); }
    .gunung-card{
        background:var(--simaksi-card); border:1px solid var(--simaksi-border);
        border-radius:var(--simaksi-radius-card); overflow:hidden;
        box-shadow:var(--simaksi-shadow);
    }
    .gunung-card .thumb{ width:100%; height:128px; object-fit:cover; display:block; background:var(--simaksi-bg); }
    .gunung-card-body{ padding:var(--simaksi-space-4); }
    .gunung-card-body h5{ font-size:var(--simaksi-fs-base); font-weight:700; margin-bottom:var(--simaksi-space-1); color:var(--simaksi-text); }
    .gunung-card-body p{ font-size:var(--simaksi-fs-sm); color:var(--simaksi-muted); margin-bottom:var(--simaksi-space-1); }
    .gunung-card-body small{ color:var(--simaksi-accent); font-weight:600; }

    /* ---------- History table (scrolls inside its card on small screens) ---------- */
    .history-table-wrap{ background:var(--simaksi-card); border:1px solid var(--simaksi-border); border-radius:var(--simaksi-radius-card); box-shadow:var(--simaksi-shadow); overflow-x:auto; -webkit-overflow-scrolling:touch; }
    .history-table{ width:100%; min-width:640px; border-collapse:separate; border-spacing:0; margin-bottom:0; }
    .history-table thead th{
        font-size:var(--simaksi-fs-xs); text-transform:uppercase; letter-spacing:.05em;
        color:var(--simaksi-muted); font-weight:700; padding:var(--simaksi-space-3) var(--simaksi-space-4);
        background:var(--simaksi-bg);
        border-bottom:1px solid var(--simaksi-border); text-align:left; white-space:nowrap;
    }
    .history-table tbody td{
        padding:var(--simaksi-space-3) var(--simaksi-space-4); font-size:var(--simaksi-fs-sm); border-bottom:1px solid var(--simaksi-border);
        vertical-align:middle;
    }
    .history-table tbody tr:last-child td{ border-bottom:0; }
    .history-table tbody tr:hover td{ background:var(--simaksi-primary-soft); }
    .history-table .btn-row-action{
        display:inline-flex; align-items:center; gap:var(--simaksi-space-2);
        min-height:var(--simaksi-touch);
        background:var(--simaksi-card); border:1px solid var(--simaksi-border); color:var(--simaksi-text);
        font-weight:600; font-size:var(--simaksi-fs-sm); padding:var(--simaksi-space-2) var(--simaksi-space-3); border-radius:var(--simaksi-radius-control);
        text-decoration:none; transition:border-color .15s ease, color .15s ease;
    }
    .history-table .btn-row-action:hover{ border-color:var(--simaksi-primary); color:var(--simaksi-accent); }

    /* Timeline styles live in partials/simaksi-tokens (shared with pendaftaran.edit) */

    /* ---------- Card wrapper generic (progress / timeline container) ---------- */
    .dash-card{
        background:var(--simaksi-card); border:1px solid var(--simaksi-border); border-radius:var(--simaksi-radius-card);
        box-shadow:var(--simaksi-shadow); padding:var(--simaksi-space-6);
    }
    .dash-card-title{ font-size:var(--simaksi-fs-base); }

    /* ---------- Footer ---------- */
    .footer-dashboard{ text-align:center; color:var(--simaksi-muted); font-size:var(--simaksi-fs-sm); padding-top:var(--simaksi-space-2); }

    @media (max-width: 576px){
        .dash-wrap{ gap:var(--simaksi-space-6); }
        .dash-hero{ padding:var(--simaksi-space-6) var(--simaksi-space-4); }
        .dash-card{ padding:var(--simaksi-space-4); }
        .progress-step .step-label{ font-size:var(--simaksi-fs-xs); }
    }
</style>
@endpush

@section('content')

<div class="dash-wrap">

  {{-- ===================== HERO + GREETING ===================== --}}
  <div class="dash-hero">
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 position-relative">
      <div>
        <div class="greeting">Selamat datang, {{ Auth::user()->name ?? 'Pendaki' }} <i class="fa fa-hand" aria-hidden="true"></i></div>
        <p class="subtitle">Kelola pendaftaran, pantau status, dan jelajahi gunung populer.</p>
      </div>
      <a href="{{ route('pendaftaran.create') }}" class="btn btn-hero fw-bold">
        <i class="fa fa-file-pen me-2"></i> Isi Formulir SIMAKSI
      </a>
    </div>
  </div>

  {{-- ===================== QUICK ACTION ===================== --}}
  <div>
    <div class="quick-action-row">
      <a href="{{ route('pendaftaran.create') }}" class="quick-action"><i class="fa fa-file-pen"></i> Formulir Baru</a>
      <a href="{{ route('pendaftaran.index') }}" class="quick-action"><i class="fa fa-clock-rotate-left"></i> Riwayat Pendaftaran</a>
      <a href="{{ route('gunung.index') }}" class="quick-action"><i class="fa fa-mountain"></i> Jelajahi Gunung</a>
      <a href="{{ route('panduan') }}" class="quick-action"><i class="fa fa-book"></i> Panduan Pendakian</a>
    </div>
  </div>

  {{-- ===================== STATISTIK ===================== --}}
  <div class="row g-3">
    <div class="col-12 col-md-6 col-lg-3">
      <div class="status-card">
        <div class="status-icon status-icon--info" aria-hidden="true"><i class="fa fa-clipboard-list"></i></div>
        <div>
          <div class="status-label">Total Pendaftaran</div>
          <div class="status-value">{{ $totalPendaftaran ?? 0 }}</div>
        </div>
      </div>
    </div>

    <div class="col-12 col-md-6 col-lg-3">
      <div class="status-card">
        <div class="status-icon status-icon--warning" aria-hidden="true"><i class="fa fa-clock"></i></div>
        <div>
          <div class="status-label">Menunggu Persetujuan</div>
          <div class="status-value">{{ $menunggu ?? 0 }}</div>
        </div>
      </div>
    </div>

    <div class="col-12 col-md-6 col-lg-3">
      <div class="status-card">
        <div class="status-icon status-icon--success" aria-hidden="true"><i class="fa fa-check"></i></div>
        <div>
          <div class="status-label">Disetujui</div>
          <div class="status-value">{{ $disetujui ?? 0 }}</div>
        </div>
      </div>
    </div>

    <div class="col-12 col-md-6 col-lg-3">
      <div class="status-card">
        <div class="status-icon status-icon--danger" aria-hidden="true"><i class="fa fa-wallet"></i></div>
        <div>
          <div class="status-label">Belum Bayar</div>
          <div class="status-value">{{ $belumBayar ?? 0 }}</div>
        </div>
      </div>
    </div>
  </div>

  {{-- ===================== PROGRESS STATUS ===================== --}}
  @php
    $pendaftaranAktif = $pendaftaranSaya->firstWhere('status', 'pending') ?? $pendaftaranSaya->first();
  @endphp
  @if($pendaftaranAktif)
    <div>
      <div class="section-title">
        <span class="icon-badge"><i class="fa fa-route"></i></span>
        Progress Status Pendaftaran Terbaru
      </div>
      <div class="dash-card">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-2">
          <div>
            <div class="fw-bold dash-card-title">{{ $pendaftaranAktif->rutePendakian->gunung->nama_gunung ?? 'Gunung' }}</div>
            <small class="text-muted">Tanggal pendakian: {{ \Carbon\Carbon::parse($pendaftaranAktif->tanggal_pendakian)->format('d M Y') }}</small>
          </div>
          <a href="{{ route('pendaftaran.edit', $pendaftaranAktif->id_pendaftaran) }}" class="quick-action"><i class="fa fa-eye"></i> Lihat Detail</a>
        </div>

        @php
          $status = $pendaftaranAktif->status;
          $bayar  = $pendaftaranAktif->status_pembayaran;
          $isRejected = $status === 'ditolak';
        @endphp

        <div class="progress-stepper">
          <div class="progress-step is-done">
            <div class="step-bar"></div>
            <div class="step-dot"><i class="fa fa-check"></i></div>
            <div class="step-label">Diajukan</div>
          </div>

          <div class="progress-step {{ $isRejected ? 'is-rejected' : ($status === 'disetujui' ? 'is-done' : 'is-current') }}">
            <div class="step-bar"></div>
            <div class="step-dot">{{ $isRejected ? '✕' : '2' }}</div>
            <div class="step-label">{{ $isRejected ? 'Ditolak' : 'Disetujui' }}</div>
          </div>

          <div class="progress-step {{ $status === 'disetujui' ? ($bayar === 'lunas' ? 'is-done' : 'is-current') : '' }}">
            <div class="step-bar"></div>
            <div class="step-dot">{{ $bayar === 'lunas' ? '✓' : '3' }}</div>
            <div class="step-label">Pembayaran</div>
          </div>

          <div class="progress-step {{ $status === 'disetujui' && $bayar === 'lunas' ? 'is-done' : '' }}">
            <div class="step-bar"></div>
            <div class="step-dot">{{ $status === 'disetujui' && $bayar === 'lunas' ? '✓' : '4' }}</div>
            <div class="step-label">Siap Mendaki</div>
          </div>
        </div>
      </div>
    </div>
  @endif

  {{-- ===================== STATUS PEMINJAMAN ALAT ===================== --}}
  @if($pendaftaranSaya->whereNotNull('peminjaman_id')->count() > 0)
    <div>
      <div class="section-title">
        <span class="icon-badge"><i class="fa fa-toolbox"></i></span>
        Status Peminjaman Alat
      </div>
      <div class="row g-3">
        @foreach($pendaftaranSaya->whereNotNull('peminjaman_id') as $pendaftaran)
          <div class="col-12 col-md-6 col-lg-4">
            <div class="dash-card text-center h-100">
              <div class="mb-3">
                @php $sp = $pendaftaran->status_peminjaman; @endphp
                @if($sp == 'disetujui')
                  <span class="badge bg-success rounded-pill px-3 py-2 fw-bold"><i class="fa fa-check me-1"></i> Disetujui</span>
                @elseif($sp == 'menunggu')
                  <span class="badge bg-warning text-dark rounded-pill px-3 py-2 fw-bold"><i class="fa fa-clock me-1"></i> Menunggu</span>
                @elseif($sp == 'ditolak')
                  <span class="badge bg-danger rounded-pill px-3 py-2 fw-bold"><i class="fa fa-times me-1"></i> Ditolak</span>
                @else
                  <span class="badge bg-secondary rounded-pill px-3 py-2 fw-bold">Unknown</span>
                @endif
              </div>
              <div class="fw-bold dash-card-title">{{ $pendaftaran->rutePendakian->gunung->nama_gunung ?? 'Unknown' }}</div>
              <small class="text-muted">{{ \Carbon\Carbon::parse($pendaftaran->tanggal_pendakian)->format('Y-m-d') }}</small>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  @endif

  {{-- ===================== GUNUNG POPULER ===================== --}}
  @php
    use Illuminate\Support\Str;
    if (! function_exists('asset_gunung_img')) {
        function asset_gunung_img($name) {
            $slug = Str::slug($name);
            $base = public_path('images/gunung');
            $map = [
                'rinjani' => 'GunungRinjani.jpg',
                'semeru' => 'Gunung_semeru.jpg',
                'merapi'  => 'GunungMerapi.jpg',
                'kerinci' => 'Gunung_Kerinci.png',
                'lawu'    => 'GunungLawu.jpg',
                'merbabu' => 'GunungMerbabu.jpg',
                'sindoro' => 'GunungSindoro.jpg',
                'slamet'  => 'GunungSlamet.jpg',
                'prau'    => 'GunungPrau.jpg',
                'arjuno'  => 'arjuno.jpg',
                'bromo'   => 'GunungBromo.jpg',
                'ceremai' => 'GunungCeremai.jpg',
                'gede'    => 'gunung gede.jpg',
                'agung'   => 'GunungAgung.jpg',
                'sindoro-sumbing' => 'Sindoro_Sumbing.jpg',
            ];
            if (isset($map[$slug])) {
                return asset('images/gunung/'.$map[$slug]);
            }
            $candidates = [
                $slug.'.jpg', $slug.'.jpeg', $slug.'.png',
                'Gunung'.Str::studly($slug).'.jpg', ucfirst($slug).'.jpg'
            ];
            foreach ($candidates as $f) {
                if (file_exists($base.DIRECTORY_SEPARATOR.$f)) return asset('images/gunung/'.$f);
            }
            return asset('images/background.jpg');
        }
    }
  @endphp
  <div>
    <div class="section-title">
      <span class="icon-badge"><i class="fa fa-fire"></i></span>
      Gunung Populer Minggu Ini
    </div>
    <div class="gunung-list">
      @forelse($gunungPopuler as $gunung)
        <div class="gunung-card">
          <img class="thumb" src="{{ asset_gunung_img($gunung->nama_gunung) }}" alt="{{ $gunung->nama_gunung }}">
          <div class="gunung-card-body">
            <h5>{{ $gunung->nama_gunung }}</h5>
            <p>Ketinggian: {{ number_format($gunung->ketinggian, 0, ',', '.') }} mdpl</p>
            <small>{{ $gunung->pendaki_minggu_ini ?? 0 }} pendaki minggu ini</small>
          </div>
        </div>
      @empty
        <p class="text-muted">Belum ada data gunung populer minggu ini.</p>
      @endforelse
    </div>
  </div>

  {{-- ===================== RIWAYAT PENDAFTARAN ===================== --}}
  <div>
    <div class="section-head-row">
      <div class="section-title">
        <span class="icon-badge"><i class="fa fa-clock-rotate-left"></i></span>
        Riwayat Pendaftaran
      </div>
      <a href="{{ route('pendaftaran.index') }}" class="quick-action"><i class="fa fa-list"></i> Lihat Semua</a>
    </div>

    <div class="history-table-wrap">
      <table class="history-table">
        <thead>
          <tr>
            <th>Gunung</th>
            <th>Tanggal Pendakian</th>
            <th>Status</th>
            <th>Pembayaran</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($pendaftaranSaya->take(8) as $p)
            <tr>
              <td class="fw-semibold">{{ $p->rutePendakian->gunung->nama_gunung ?? '-' }}</td>
              <td>{{ \Carbon\Carbon::parse($p->tanggal_pendakian)->format('d M Y') }}</td>
              <td>
                @if($p->status == 'disetujui')
                  <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-3 py-2">Disetujui</span>
                @elseif($p->status == 'ditolak')
                  <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 px-3 py-2">Ditolak</span>
                @else
                  <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 px-3 py-2">Menunggu</span>
                @endif
              </td>
              <td>
                @if($p->status_pembayaran == 'lunas')
                  <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-3 py-2">Lunas</span>
                @else
                  <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 px-3 py-2">Belum</span>
                @endif
              </td>
              <td>
                @if($p->status == 'disetujui')
                  <a href="{{ route('pendaftaran.cetak', $p->id_pendaftaran) }}" class="btn-row-action"><i class="fa fa-download"></i> Cetak</a>
                @else
                  <a href="{{ route('pendaftaran.edit', $p->id_pendaftaran) }}" class="btn-row-action"><i class="fa fa-eye"></i> Detail</a>
                @endif
              </td>
            </tr>
          @empty
            <tr><td colspan="5" class="text-center text-muted py-4">Belum ada riwayat pendaftaran.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  {{-- ===================== ACTIVITY TIMELINE ===================== --}}
  <div>
    <div class="section-title">
      <span class="icon-badge"><i class="fa fa-timeline"></i></span>
      Aktivitas Terbaru
    </div>
    <div class="dash-card">
      <div class="timeline">
        @forelse($pendaftaranSaya->take(6) as $p)
          <div class="timeline-item {{ $p->status == 'disetujui' ? 'is-approved' : ($p->status == 'ditolak' ? 'is-rejected' : '') }}">
            <div class="timeline-marker">
              <i class="fa {{ $p->status == 'disetujui' ? 'fa-check' : ($p->status == 'ditolak' ? 'fa-xmark' : 'fa-clock') }}"></i>
            </div>
            <div class="timeline-title">
              Pendaftaran ke {{ $p->rutePendakian->gunung->nama_gunung ?? 'gunung' }}
              @if($p->status == 'disetujui') disetujui
              @elseif($p->status == 'ditolak') ditolak
              @else menunggu persetujuan
              @endif
            </div>
            <div class="timeline-meta">{{ optional($p->created_at)->diffForHumans() ?? '-' }}</div>
          </div>
        @empty
          <p class="text-muted mb-0">Belum ada aktivitas.</p>
        @endforelse
      </div>
    </div>
  </div>

  <div class="footer-dashboard">&copy; {{ date('Y') }} SIMAKSI.COM · Jelajahi Alam Indonesia dengan Aman</div>

</div>
@endsection
