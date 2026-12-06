@extends('admin.layouts.app')

@section('title', 'Manajemen Pembayaran - Admin')

@section('content')

{{-- Hidden from the sidebar. AdminController@pembayaranIndex passes paid Pendaftaran rows
     (status_pembayaran = lunas): payment data lives on pendaftaran, the pembayaran table is never written. --}}
<header class="page-heading">
    <div class="page-heading-bar">
        <div>
            <span class="page-heading-eyebrow">Admin</span>
            <h1>Riwayat Pembayaran</h1>
            <p>Pantau transaksi pembayaran SIMAKSI.</p>
        </div>
    </div>
</header>

<section class="card-simaksi" aria-labelledby="pembayaranListHeading">
    <div class="card-header">
        <h2 class="h5 mb-0 fw-bold" id="pembayaranListHeading"><i class="fas fa-receipt me-2 simaksi-icon" aria-hidden="true"></i>Daftar Pembayaran</h2>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 table-stack">
                <thead>
                    <tr>
                        <th class="text-muted">No</th>
                        <th class="text-muted table-col-thumb">Gambar Gunung</th>
                        <th class="text-muted">Pendaftar</th>
                        <th class="text-muted">Gunung</th>
                        <th class="text-muted">Rute</th>
                        <th class="text-muted">Jumlah Bayar</th>
                        <th class="text-muted">Metode</th>
                        <th class="text-muted">Status</th>
                        <th class="text-muted">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($pembayarans as $p)
                        <tr>
                            <td data-label="No" class="fw-semibold">{{ $loop->iteration }}</td>
                            <td data-label="" class="table-col-thumb">
                                @if($p->gunung && $p->gunung->gambar)
                                    <img src="{{ asset('images/gunung/' . $p->gunung->gambar) }}" alt="{{ $p->gunung->nama_gunung }}" width="80" height="60" class="admin-thumb" loading="lazy" decoding="async">
                                @else
                                    <div class="admin-thumb">
                                        <i class="fas fa-mountain text-muted" aria-hidden="true"></i>
                                    </div>
                                @endif
                            </td>
                            <td data-label="Pendaftar" class="text-break">{{ $p->user->nama_lengkap ?? '-' }}</td>
                            <td data-label="Gunung" class="text-muted text-break">{{ $p->gunung->nama_gunung ?? '-' }}</td>
                            <td data-label="Rute" class="text-muted text-break">{{ $p->rutePendakian->nama_rute ?? '-' }}</td>
                            <td data-label="Jumlah Bayar" class="fw-semibold">Rp {{ number_format($p->total_biaya ?? 0, 0, ',', '.') }}</td>
                            <td data-label="Metode" class="text-muted">{{ $p->metode_pembayaran ?: '-' }}</td>
                            <td data-label="Status">
                                @if($p->status_pembayaran === 'lunas')
                                    <span class="badge badge-success"><i class="fas fa-check-circle" aria-hidden="true"></i>Lunas</span>
                                @else
                                    <span class="badge badge-secondary">{{ ucfirst($p->status_pembayaran) }}</span>
                                @endif
                            </td>
                            <td data-label="Aksi" class="table-stack-actions">
                                <div class="d-flex flex-wrap gap-2 admin-actions">
                                    <a href="{{ route('admin.pendaftaran.show', $p->id_pendaftaran) }}" class="btn btn-outline-primary btn-sm" aria-label="Lihat detail pendaftaran #{{ $p->id_pendaftaran }}">
                                        <i class="fas fa-eye me-1" aria-hidden="true"></i>Detail
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-5">
                                <div>
                                    <i class="fas fa-receipt fa-3x text-muted mb-3" aria-hidden="true"></i>
                                    <div class="fw-bold">Belum ada data pembayaran</div>
                                    <div class="text-muted small mt-1">Saat transaksi tersedia, data akan tampil di sini.</div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function(){
    const btns = document.querySelectorAll('[data-confirm-delete]');
    btns.forEach(btn => {
        btn.addEventListener('click', function(e){
            // SweetAlert2 is loaded in admin layout.
            if (typeof Swal !== 'undefined') {
                e.preventDefault();
                Swal.fire({
                    title: 'Konfirmasi',
                    text: 'Apakah Anda yakin ingin menghapus data ini?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#28a745'
                }).then((result) => {
                    if (result.isConfirmed) {
                        btn.closest('form').submit();
                    }
                });
            }
        });
    });
});
</script>
@endpush

@endsection
