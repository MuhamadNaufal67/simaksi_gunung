@extends('layouts.main')

@section('title', 'Daftar Pendaftaran SIMAKSI')

@push('styles')
<style>
    .pendaftaran-thumb{width:56px; height:56px; border-radius:var(--simaksi-radius-control); object-fit:cover; flex-shrink:0;}
    .pendaftaran-actions .btn{white-space:nowrap;}
    .min-w-0{min-width:0;}
</style>
@endpush

@section('content')

<div class="app-content">

    {{-- ===================== Page Heading + Breadcrumb ===================== --}}
    <header class="page-heading">
        <nav class="breadcrumb-simaksi" aria-label="Breadcrumb">
            <a href="{{ route('dashboard') }}">Home</a>
            <span class="mx-2" aria-hidden="true">/</span>
            <span>SIMAKSI</span>
            <span class="mx-2" aria-hidden="true">/</span>
            <span class="fw-semibold" aria-current="page">Pendaftaran</span>
        </nav>
        <div class="page-heading-bar">
            <div>
                <h1 class="fw-bold"><i class="fa fa-clipboard-list simaksi-icon me-2" aria-hidden="true"></i>Pendaftaran Anda</h1>
                <p>Kelola dan pantau status pendaftaran pendakian Anda.</p>
            </div>
            <div class="page-heading-actions">
                <a href="{{ route('pendaftaran.create') }}" class="btn btn-simaksi-primary fw-bold">
                    <i class="fa fa-plus me-2" aria-hidden="true"></i>Tambah Pendaftaran
                </a>
            </div>
        </div>
    </header>

    {{-- ===================== Alert ===================== --}}
    @if(session('success') && str_contains(session('success'), 'pendaftaran'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif
    @foreach(['error' => ['danger', 'fa-circle-exclamation'], 'info' => ['info', 'fa-circle-info']] as $flash => [$tone, $icon])
        @if(session($flash))
            <div class="alert alert-{{ $tone }} alert-dismissible fade show" role="alert">
                <i class="fas {{ $icon }} me-2" aria-hidden="true"></i>{{ session($flash) }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif
    @endforeach

    {{-- ===================== Summary Cards ===================== --}}
    <div class="row g-3 mb-4">
        <div class="col-12 col-md-6 col-lg-3">
            <div class="card-simaksi p-4 h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="simaksi-icon-tile" aria-hidden="true">
                        <i class="fas fa-clipboard-list"></i>
                    </div>
                    <div>
                        <div class="text-muted fw-semibold simaksi-fs-sm">Total Pendaftaran</div>
                        <div class="simaksi-stat-value">{{ $pendaftarans->count() }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-lg-3">
            <div class="card-simaksi p-4 h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="simaksi-icon-tile simaksi-icon-tile--warning" aria-hidden="true">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div>
                        <div class="text-muted fw-semibold simaksi-fs-sm">Menunggu Persetujuan</div>
                        <div class="simaksi-stat-value">{{ $pendaftarans->where('status', 'pending')->count() }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-lg-3">
            <div class="card-simaksi p-4 h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="simaksi-icon-tile simaksi-icon-tile--success" aria-hidden="true">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div>
                        <div class="text-muted fw-semibold simaksi-fs-sm">Disetujui</div>
                        <div class="simaksi-stat-value">{{ $pendaftarans->where('status', 'disetujui')->count() }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-lg-3">
            <div class="card-simaksi p-4 h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="simaksi-icon-tile simaksi-icon-tile--danger" aria-hidden="true">
                        <i class="fas fa-wallet"></i>
                    </div>
                    <div>
                        <div class="text-muted fw-semibold simaksi-fs-sm">Belum Bayar</div>
                        <div class="simaksi-stat-value">{{ $pendaftarans->where('status_pembayaran', 'belum')->count() }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card-simaksi">
        {{-- ===================== Table Header ===================== --}}
        <div class="card-header d-flex align-items-center gap-2">
            <i class="fas fa-table simaksi-icon" aria-hidden="true"></i>
            <h2 class="h5 mb-0 fw-bold">Detail Pendaftaran</h2>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle table-stack">
                    <thead>
                        <tr>
                            <th class="text-muted">#</th>
                            <th class="text-muted">Gunung &amp; rute</th>
                            <th class="text-muted">Jadwal</th>
                            <th class="text-muted">Status</th>
                            <th class="text-muted">Pembayaran</th>
                            <th class="text-muted">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pendaftarans as $p)
                            <tr>
                                <td class="fw-bold text-muted" data-label="#">{{ $loop->iteration }}</td>
                                <td data-label="Gunung &amp; rute">
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="{{ $p->rutePendakian?->gambar_url ?? asset('images/gunung/default.jpg') }}" alt="" class="pendaftaran-thumb" width="56" height="56" loading="lazy" decoding="async">
                                        <div class="min-w-0">
                                            <div class="fw-semibold text-break">{{ $p->rutePendakian->gunung->nama_gunung ?? '-' }}</div>
                                            <div class="small text-muted text-break">Jalur {{ $p->rutePendakian->nama_rute ?? '-' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td data-label="Jadwal">
                                    <div class="fw-semibold text-nowrap">{{ \App\Support\Tanggal::rentang($p->tanggal_pendakian, $p->tanggal_turun) }}</div>
                                    <div class="small text-muted">{{ $p->jumlah_pendaki ?? 1 }} pendaki</div>
                                </td>
                                <td data-label="Status">
                                    @if($p->status == 'disetujui')
                                        <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25">Disetujui</span>
                                    @elseif($p->status == 'ditolak')
                                        <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25">Ditolak</span>
                                    @else
                                        <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25">Menunggu</span>
                                    @endif
                                    @if($p->peminjaman_id)
                                        <div class="small text-muted mt-1"><i class="fas fa-toolbox me-1" aria-hidden="true"></i>{{ $p->peminjaman_id }}</div>
                                    @endif
                                </td>
                                <td data-label="Pembayaran">
                                    @if($p->status_pembayaran == 'lunas')
                                        <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25">Lunas</span>
                                    @else
                                        <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25">Belum dibayar</span>
                                    @endif
                                </td>
                                <td class="table-stack-actions" data-label="Aksi">
                                    <div class="d-flex flex-wrap gap-2 pendaftaran-actions">
                                        @if($p->status_pembayaran !== 'lunas' && $p->status !== 'ditolak')
                                            <a href="{{ route('pendaftaran.bayar', $p->id_pendaftaran) }}" class="btn btn-simaksi-primary btn-sm">
                                                <i class="fas fa-credit-card me-1" aria-hidden="true"></i> Bayar
                                            </a>
                                        @endif
                                        @if($p->status == 'disetujui')
                                            <a href="{{ route('pendaftaran.cetak', $p->id_pendaftaran) }}" class="btn btn-outline-primary btn-sm">
                                                <i class="fas fa-download me-1" aria-hidden="true"></i> Cetak
                                            </a>
                                        @else
                                            <a href="{{ route('pendaftaran.edit', $p->id_pendaftaran) }}" class="btn btn-outline-primary btn-sm">
                                                <i class="fas fa-eye me-1" aria-hidden="true"></i> Detail
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="text-center">
                                        <i class="fas fa-inbox fa-3x text-muted mb-3" aria-hidden="true"></i>
                                        <div class="fw-bold">Belum ada data pendaftaran.</div>
                                        <div class="text-muted small mt-1">Klik tombol Tambah Pendaftaran untuk memulai.</div>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

@endsection

