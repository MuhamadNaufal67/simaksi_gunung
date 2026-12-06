@extends('admin.layouts.app')

@section('title', 'Verifikasi Peminjaman Alat - Admin')

@section('content')
<header class="page-heading">
    <div class="page-heading-bar">
        <div>
            <span class="page-heading-eyebrow">Admin</span>
            <h1>Status Peminjaman Alat</h1>
            <p>Pantau status peminjaman alat pendakian dari Sistem Peminjaman Alat.</p>
        </div>
        <div class="page-heading-actions">
            <a href="{{ rtrim((string) config('services.peminjaman_api.base_url'), '/') }}/admin/login" target="_blank" rel="noopener" class="btn btn-simaksi-primary">
                <i class="fas fa-external-link-alt me-2" aria-hidden="true"></i>Buka Sistem Peminjaman
            </a>
            <button class="btn btn-outline-primary" type="button" onclick="window.location.reload()">
                <i class="fas fa-sync-alt me-2" aria-hidden="true"></i>Refresh
            </button>
        </div>
    </div>
</header>

<!-- Statistics Cards -->
<div class="row g-3 g-lg-4 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-icon stat-icon-sky" aria-hidden="true"><i class="fas fa-tools"></i></div>
                <div class="stat-info">
                    <span class="stat-label">Total Peminjaman</span>
                    <span class="stat-value">{{ $peminjamans->count() }}</span>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-icon stat-icon-amber" aria-hidden="true"><i class="fas fa-clock"></i></div>
                <div class="stat-info">
                    <span class="stat-label">Menunggu Verifikasi</span>
                    <span class="stat-value">{{ $peminjamans->where('status', 'menunggu')->count() }}</span>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-icon stat-icon-green" aria-hidden="true"><i class="fas fa-check-circle"></i></div>
                <div class="stat-info">
                    <span class="stat-label">Disetujui</span>
                    <span class="stat-value">{{ $peminjamans->where('status', 'disetujui')->count() }}</span>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-icon stat-icon-slate" aria-hidden="true"><i class="fas fa-times-circle"></i></div>
                <div class="stat-info">
                    <span class="stat-label">Ditolak</span>
                    <span class="stat-value">{{ $peminjamans->where('status', 'ditolak')->count() }}</span>
                </div>
            </div>
        </div>
</div>

<!-- Table Section -->
<section class="card-simaksi" aria-labelledby="peminjamanListHeading">
    <div class="card-header">
        <h2 class="h5 mb-0 fw-bold" id="peminjamanListHeading"><i class="fa fa-table simaksi-icon me-2" aria-hidden="true"></i>Daftar Peminjaman Alat</h2>
    </div>
    <div class="card-body p-0 p-md-3">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 table-stack" id="dataTable">
                <thead>
                    <tr>
                        <th class="text-muted">ID Peminjaman</th>
                        <th class="text-muted">Peminjam</th>
                        <th class="text-muted">ID Pendaftaran</th>
                        <th class="text-muted">Alat yang Dipinjam</th>
                        <th class="text-muted">Total Biaya</th>
                        <th class="text-muted">Status</th>
                        <th class="text-muted">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjamans as $peminjaman)
                        <tr>
                            <td data-label="ID Peminjaman" class="fw-bold">#{{ $peminjaman->id }}</td>
                            <td data-label="Peminjam">
                                <div>
                                    <div class="fw-bold text-break">{{ $peminjaman->user->nama_lengkap ?? $peminjaman->user->name ?? '-' }}</div>
                                    <small class="text-muted text-break">{{ $peminjaman->user->email ?? '-' }}</small>
                                </div>
                            </td>
                            <td data-label="ID Pendaftaran">
                                @if($peminjaman->pendaftaran)
                                    <span class="badge badge-info">#{{ $peminjaman->pendaftaran->id_pendaftaran }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td data-label="Alat yang Dipinjam">
                                <div class="d-flex flex-column gap-1">
                                    @foreach($peminjaman->peminjamanDetails as $detail)
                                        <div class="d-flex align-items-center justify-content-between gap-2">
                                            <span class="fw-semibold text-break">{{ $detail->alat->nama }}</span>
                                            <span class="badge badge-secondary">{{ $detail->jumlah }} pcs</span>
                                        </div>
                                    @endforeach
                                </div>
                            </td>
                            <td data-label="Total Biaya" class="fw-bold">Rp {{ number_format($peminjaman->total_biaya, 0, ',', '.') }}</td>
                            <td data-label="Status">
                                @if($peminjaman->status == 'disetujui')
                                    <span class="badge badge-success"><i class="fas fa-check-circle" aria-hidden="true"></i>Disetujui</span>
                                @elseif($peminjaman->status == 'ditolak')
                                    <span class="badge badge-danger"><i class="fas fa-times-circle" aria-hidden="true"></i>Ditolak</span>
                                @else
                                    <span class="badge badge-warning"><i class="fas fa-clock" aria-hidden="true"></i>Menunggu</span>
                                @endif
                            </td>
                            <td data-label="Aksi" class="table-stack-actions">
                                <div class="d-flex flex-wrap gap-2 admin-actions">
                                    <button type="button" class="btn btn-outline-primary btn-sm"
                                            onclick="showDetailModal({{ $peminjaman->id }})">
                                        <i class="fas fa-eye me-1" aria-hidden="true"></i>Lihat
                                    </button>
                                    <a href="{{ rtrim((string) config('services.peminjaman_api.base_url'), '/') }}/admin/peminjaman/{{ $peminjaman->id }}" target="_blank" rel="noopener" class="btn btn-simaksi-primary btn-sm">
                                        <i class="fas fa-external-link-alt me-1" aria-hidden="true"></i>Verifikasi
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="empty-state">
                                    <i class="fas fa-tools fa-3x text-muted mb-3" aria-hidden="true"></i>
                                    <p class="fw-bold mb-1">Belum Ada Data Peminjaman</p>
                                    <p class="text-muted mb-0">Belum ada permintaan peminjaman alat</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- Detail Modal -->
<div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title h5" id="detailModalLabel">Detail Peminjaman Alat</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body" id="detailModalBody">
                <!-- Detail content will be loaded here -->
            </div>
        </div>
    </div>
</div>

{{-- Page overrides removed: cards, buttons, selects and tables use partials/simaksi-tokens + admin layout --}}

<script>
function showDetailModal(peminjamanId) {
    // Load detail via AJAX
    fetch(`/admin/peminjaman/${peminjamanId}`)
        .then(response => response.json())
        .then(data => {
            let html = `
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="fw-bold text-primary">Informasi Peminjam</h6>
                        <p><strong>Nama:</strong> ${data.peminjaman.user.nama_lengkap || data.peminjaman.user.name || '-'}</p>
                        <p><strong>Email:</strong> ${data.peminjaman.user.email || '-'}</p>
                        <p><strong>ID Pendaftaran:</strong> ${data.peminjaman.pendaftaran ? '#' + data.peminjaman.pendaftaran.id_pendaftaran : '-'}</p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="fw-bold text-primary">Status Peminjaman</h6>
                        <p><strong>Status:</strong> <span class="badge bg-${data.peminjaman.status === 'disetujui' ? 'success' : data.peminjaman.status === 'ditolak' ? 'danger' : 'warning'}">${data.peminjaman.status}</span></p>
                        <p><strong>Total Biaya:</strong> Rp ${data.peminjaman.total_biaya.toLocaleString()}</p>
                        <p><strong>Tanggal Dibuat:</strong> ${new Date(data.peminjaman.created_at).toLocaleDateString('id-ID')}</p>
                    </div>
                </div>
                <hr>
                <h6 class="fw-bold text-primary">Detail Alat yang Dipinjam</h6>
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Nama Alat</th>
                                <th>Jumlah</th>
                                <th>Harga per Unit</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>`;

            data.peminjaman.peminjaman_details.forEach(detail => {
                html += `
                    <tr>
                        <td>${detail.alat.nama}</td>
                        <td>${detail.jumlah}</td>
                        <td>Rp ${detail.harga.toLocaleString()}</td>
                        <td>Rp ${(detail.jumlah * detail.harga).toLocaleString()}</td>
                    </tr>`;
            });

            html += `
                        </tbody>
                    </table>
                </div>`;

            document.getElementById('detailModalBody').innerHTML = html;
            new bootstrap.Modal(document.getElementById('detailModal')).show();
        })
        .catch(error => {
            console.error('Error loading detail:', error);
            alert('Gagal memuat detail peminjaman');
        });
}



// Initialize DataTable if available
$(document).ready(function() {
    if (typeof $.fn.DataTable !== 'undefined') {
        $('#dataTable').DataTable({
            "pageLength": 25,
            "ordering": true,
            "searching": true,
            "language": {
                "search": "Cari:",
                "lengthMenu": "Tampilkan _MENU_ data per halaman",
                "zeroRecords": "Tidak ada data yang ditemukan",
                "info": "Menampilkan halaman _PAGE_ dari _PAGES_",
                "infoEmpty": "Tidak ada data tersedia",
                "infoFiltered": "(difilter dari _MAX_ total data)",
                "paginate": {
                    "first": "Pertama",
                    "last": "Terakhir",
                    "next": "Selanjutnya",
                    "previous": "Sebelumnya"
                }
            }
        });
    }
});
</script>
@endsection
