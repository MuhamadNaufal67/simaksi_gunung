@extends('admin.layouts.app')

@section('title', 'Manajemen Gunung - Admin')

@section('content')
<div class="admin-page">

    <header class="page-heading">
        <div class="page-heading-bar">
            <div>
                <span class="page-heading-eyebrow">Admin</span>
                <h1>Manajemen Data Gunung</h1>
                <p>Kelola data gunung pendakian.</p>
            </div>
            <div class="page-heading-actions">
                <a href="{{ route('admin.gunung.create') }}" class="btn btn-simaksi-primary">
                    <i class="fas fa-plus me-2" aria-hidden="true"></i>Tambah Gunung
                </a>
            </div>
        </div>
    </header>

    <section class="card-simaksi" aria-labelledby="gunungListHeading">
        <div class="card-header">
            <h2 class="h5 mb-0 fw-bold" id="gunungListHeading"><i class="fas fa-mountain me-2 simaksi-icon" aria-hidden="true"></i>Daftar Gunung</h2>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle table-stack" id="gunungTable">
                    <thead>
                        <tr>
                            <th class="text-muted">No</th>
                            <th class="text-muted">Gambar</th>
                            <th class="text-muted">Nama Gunung</th>
                            <th class="text-muted">Lokasi</th>
                            <th class="text-muted">Tinggi</th>
                            <th class="text-muted">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($gunungs as $g)
                            <tr>
                                <td data-label="No" class="fw-semibold">{{ $loop->iteration }}</td>
                                <td data-label="">
                                    @if($g->gambar)
                                        <img src="{{ asset('images/gunung/' . $g->gambar) }}" alt="{{ $g->nama_gunung }}" width="80" height="60" class="admin-thumb" loading="lazy" decoding="async">
                                    @else
                                        <span class="text-muted">No Image</span>
                                    @endif
                                </td>
                                <td data-label="Nama Gunung" class="fw-semibold text-break">{{ $g->nama_gunung }}</td>
                                <td data-label="Lokasi" class="text-muted text-break">{{ $g->lokasi }}</td>
                                <td data-label="Tinggi">{{ $g->ketinggian }} mdpl</td>
                                <td data-label="Aksi" class="table-stack-actions">
                                    <div class="d-flex flex-wrap gap-2 admin-actions">
                                        <a href="{{ route('admin.gunung.edit', $g->id_gunung) }}" class="btn btn-outline-primary btn-sm">
                                            <i class="fas fa-pen me-1" aria-hidden="true"></i>Edit
                                        </a>
                                        <form action="{{ route('admin.gunung.destroy', $g->id_gunung) }}" method="POST" data-confirm-message="Yakin ingin menghapus data gunung ini?" data-confirm-title="Konfirmasi Hapus" data-confirm-ok="Ya, hapus" data-confirm-icon="warning">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-danger btn-sm" type="submit">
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
                                        <i class="fas fa-mountain-sun fa-3x text-muted mb-3" aria-hidden="true"></i>
                                        <div class="fw-bold">Belum ada data gunung</div>
                                        <div class="text-muted small mt-1">Tambah gunung untuk memulai pendakian.</div>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>

</div>
@endsection
