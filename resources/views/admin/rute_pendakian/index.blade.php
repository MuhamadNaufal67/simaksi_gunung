@extends('admin.layouts.app')

@section('title', 'Manajemen Rute Pendakian - Admin')

@section('content')

<header class="page-heading">
    <div class="page-heading-bar">
        <div>
            <span class="page-heading-eyebrow">Admin</span>
            <h1>Manajemen Rute Pendakian</h1>
            <p>Kelola daftar rute pendakian.</p>
        </div>
        <div class="page-heading-actions">
            <a href="{{ route('admin.rute-pendakian.create') }}" class="btn btn-simaksi-primary">
                <i class="fas fa-plus me-2" aria-hidden="true"></i>Tambah Rute Pendakian
            </a>
        </div>
    </div>
</header>

<section class="card-simaksi" aria-labelledby="ruteListHeading">
    <div class="card-header">
        <h2 class="h5 mb-0 fw-bold" id="ruteListHeading"><i class="fas fa-route me-2 simaksi-icon" aria-hidden="true"></i>Daftar Rute</h2>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle table-stack">
                <thead>
                    <tr>
                        <th class="text-muted">No</th>
                        <th class="text-muted table-col-thumb">Gambar Gunung</th>
                        <th class="text-muted">Nama Rute</th>
                        <th class="text-muted">Gunung</th>
                        <th class="text-muted">Harga (Rp)</th>
                        <th class="text-muted">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rute_pendakians as $rute)
                        <tr>
                            <td data-label="No" class="fw-semibold">{{ $loop->iteration }}</td>
                            <td data-label="" class="table-col-thumb">
                                @if($rute->gunung && $rute->gunung->gambar)
                                    <img src="{{ asset('images/gunung/' . $rute->gunung->gambar) }}" alt="{{ $rute->gunung->nama_gunung }}" width="80" height="60" class="admin-thumb" loading="lazy" decoding="async">
                                @else
                                    <span class="text-muted">No Image</span>
                                @endif
                            </td>
                            <td data-label="Nama Rute" class="fw-semibold text-break">{{ $rute->nama_rute }}</td>
                            <td data-label="Gunung" class="text-muted text-break">{{ $rute->gunung->nama_gunung ?? 'N/A' }}</td>
                            <td data-label="Harga (Rp)" class="fw-semibold">Rp {{ number_format($rute->harga, 0, ',', '.') }}</td>
                            <td data-label="Aksi" class="table-stack-actions">
                                <div class="d-flex flex-wrap gap-2 admin-actions">
                                    <a href="{{ route('admin.rute-pendakian.edit', $rute->id_rute) }}" class="btn btn-outline-primary btn-sm">
                                        <i class="fas fa-pen me-1" aria-hidden="true"></i>Edit
                                    </a>

                                    <form action="{{ route('admin.rute-pendakian.destroy', $rute->id_rute) }}" method="POST" class="m-0" data-confirm-message="Yakin ingin menghapus data rute ini?" data-confirm-title="Konfirmasi Hapus" data-confirm-ok="Ya, hapus" data-confirm-icon="warning">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="fas fa-trash me-1" aria-hidden="true"></i>Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div>
                                    <i class="fas fa-compass fa-3x text-muted mb-3" aria-hidden="true"></i>
                                    <div class="fw-bold">Belum ada data rute pendakian</div>
                                    <div class="text-muted small mt-1">Tambah rute pendakian untuk memulai pendakian.</div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>

@endsection
