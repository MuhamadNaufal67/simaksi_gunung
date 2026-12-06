@extends('admin.layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<header class="page-heading">
    <div class="page-heading-bar">
        <div>
            <span class="page-heading-eyebrow">Admin</span>
            <h1>Dashboard Admin</h1>
            <p>Ringkasan aktivitas SIMAKSI hari ini.</p>
        </div>
        <div class="page-heading-actions">
            <a href="{{ route('admin.pendaftaran.index') }}" class="btn btn-simaksi-primary">
                <i class="fas fa-clipboard-list me-2" aria-hidden="true"></i>Kelola Pendaftaran
            </a>
        </div>
    </div>
</header>

<!-- Statistics Cards -->
<div class="row g-3 g-lg-4 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon stat-icon-blue" aria-hidden="true"><i class="fas fa-users"></i></div>
            <div class="stat-info">
                <span class="stat-label">Total Users</span>
                <span class="stat-value">{{ $stats['total_users'] }}</span>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon stat-icon-green" aria-hidden="true"><i class="fas fa-mountain"></i></div>
            <div class="stat-info">
                <span class="stat-label">Total Gunung</span>
                <span class="stat-value">{{ $stats['total_gunung'] }}</span>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon stat-icon-sky" aria-hidden="true"><i class="fas fa-route"></i></div>
            <div class="stat-info">
                <span class="stat-label">Total Rute</span>
                <span class="stat-value">{{ $stats['total_rute'] }}</span>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon stat-icon-amber" aria-hidden="true"><i class="fas fa-clipboard-list"></i></div>
            <div class="stat-info">
                <span class="stat-label">Total Pendaftaran</span>
                <span class="stat-value">{{ $stats['total_pendaftaran'] }}</span>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon stat-icon-slate" aria-hidden="true"><i class="fas fa-tools"></i></div>
            <div class="stat-info">
                <span class="stat-label">Total Peminjaman</span>
                <span class="stat-value">{{ $stats['total_peminjaman'] }}</span>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon stat-icon-sky" aria-hidden="true"><i class="fas fa-clock"></i></div>
            <div class="stat-info">
                <span class="stat-label">Peminjaman Menunggu</span>
                <span class="stat-value">{{ $stats['peminjaman_menunggu'] }}</span>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon stat-icon-green" aria-hidden="true"><i class="fas fa-check-circle"></i></div>
            <div class="stat-info">
                <span class="stat-label">Peminjaman Disetujui</span>
                <span class="stat-value">{{ $stats['peminjaman_disetujui'] }}</span>
            </div>
        </div>
    </div>
</div>

<!-- Recent Pendaftaran Table -->
<section class="card-simaksi" aria-labelledby="recentHeading">
    <div class="card-header d-flex align-items-center justify-content-between gap-2">
        <h2 class="h5 mb-0 fw-bold" id="recentHeading">Pendaftaran Terbaru</h2>
        <a href="{{ route('admin.pendaftaran.index') }}" class="btn btn-outline-primary btn-sm">Lihat semua</a>
    </div>
    <div class="card-body p-0 p-md-3">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 table-stack" id="dataTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Gunung</th>
                        <th>Rute</th>
                        <th>Tanggal Pendakian</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recent_pendaftaran as $pendaftaran)
                    <tr>
                        <td data-label="ID" class="fw-semibold">#{{ $pendaftaran->id_pendaftaran }}</td>
                        <td data-label="User" class="text-break">{{ $pendaftaran->user->nama_lengkap }}</td>
                        <td data-label="Gunung" class="text-break">{{ $pendaftaran->gunung->nama_gunung }}</td>
                        <td data-label="Rute" class="text-break">{{ $pendaftaran->rutePendakian->nama_rute }}</td>
                        <td data-label="Tanggal Pendakian">{{ $pendaftaran->tanggal_pendakian }}</td>
                        <td data-label="Status">
                            <span class="badge badge-{{ $pendaftaran->status == 'disetujui' ? 'success' : ($pendaftaran->status == 'ditolak' ? 'danger' : 'warning') }}">
                                {{ ucfirst($pendaftaran->status) }}
                            </span>
                        </td>
                        <td data-label="Aksi" class="table-stack-actions">
                            <a href="{{ route('admin.pendaftaran.show', $pendaftaran->id_pendaftaran) }}" class="btn btn-outline-primary btn-sm" aria-label="Lihat detail pendaftaran #{{ $pendaftaran->id_pendaftaran }}">
                                <i class="fas fa-eye" aria-hidden="true"></i><span class="d-md-none ms-2">Lihat detail</span>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada pendaftaran.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection
