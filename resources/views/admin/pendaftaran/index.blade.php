@extends('admin.layouts.app')

@section('title', 'Manajemen Pendaftaran - Admin')

@section('content')
<div class="admin-page">

    <header class="page-heading">
        <div class="page-heading-bar">
            <div>
                <span class="page-heading-eyebrow">Admin</span>
                <h1>Manajemen Pendaftaran</h1>
                <p>Kelola dan setujui pendaftaran pendakian.</p>
            </div>
            <div class="page-heading-actions">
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
                <div class="stat-icon stat-icon-blue" aria-hidden="true"><i class="fas fa-clipboard-list"></i></div>
                <div class="stat-info">
                    <span class="stat-label">Total Pendaftaran</span>
                    <span class="stat-value">{{ $pendaftarans->count() }}</span>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-icon stat-icon-amber" aria-hidden="true"><i class="fas fa-clock"></i></div>
                <div class="stat-info">
                    <span class="stat-label">Menunggu Persetujuan</span>
                    <span class="stat-value">{{ $pendaftarans->where('status', 'menunggu')->count() }}</span>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-icon stat-icon-green" aria-hidden="true"><i class="fas fa-check-circle"></i></div>
                <div class="stat-info">
                    <span class="stat-label">Disetujui</span>
                    <span class="stat-value">{{ $pendaftarans->where('status', 'disetujui')->count() }}</span>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-icon stat-icon-slate" aria-hidden="true"><i class="fas fa-times-circle"></i></div>
                <div class="stat-info">
                    <span class="stat-label">Ditolak</span>
                    <span class="stat-value">{{ $pendaftarans->where('status', 'ditolak')->count() }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Table Section -->
    <section class="card-simaksi" aria-labelledby="pendaftaranListHeading">
        <div class="card-header">
            <h2 class="h5 mb-0 fw-bold" id="pendaftaranListHeading"><i class="fa fa-table simaksi-icon me-2" aria-hidden="true"></i>Daftar Pendaftaran</h2>
        </div>
        <div class="card-body p-0 p-md-3">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 table-stack" id="dataTable">
                    <thead>
                        <tr>
                            <th class="text-muted">ID</th>
                            <th class="text-muted table-col-thumb">Gambar Gunung</th>
                            <th class="text-muted">Pendaftar</th>
                            <th class="text-muted">Gunung</th>
                            <th class="text-muted">Rute</th>
                            <th class="text-muted">Tanggal Pendakian</th>
                            <th class="text-muted">Status</th>
                            <th class="text-muted">Peminjaman ID</th>
                            <th class="text-muted">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pendaftarans as $pendaftaran)
                            <tr>
                                <td data-label="ID" class="fw-bold">#{{ $pendaftaran->id_pendaftaran }}</td>
                                <td data-label="" class="table-col-thumb">
                                    @if($pendaftaran->gunung && $pendaftaran->gunung->gambar)
                                        <img src="{{ asset('images/gunung/' . $pendaftaran->gunung->gambar) }}"
                                             alt="{{ $pendaftaran->gunung->nama_gunung }}"
                                             width="80" height="60" class="admin-thumb" loading="lazy" decoding="async">
                                    @else
                                        <div class="admin-thumb">
                                            <i class="fas fa-mountain text-muted" aria-hidden="true"></i>
                                        </div>
                                    @endif
                                </td>
                                <td data-label="Pendaftar">
                                    <div>
                                        <div class="fw-bold text-break">{{ $pendaftaran->user->nama_lengkap ?? '-' }}</div>
                                        <small class="text-muted text-break">{{ $pendaftaran->user->email ?? '-' }}</small>
                                    </div>
                                </td>
                                <td data-label="Gunung" class="fw-semibold text-break">{{ $pendaftaran->gunung->nama_gunung ?? '-' }}</td>
                                <td data-label="Rute" class="fw-semibold text-break">{{ $pendaftaran->rutePendakian->nama_rute ?? '-' }}</td>
                                <td data-label="Tanggal Pendakian"><span class="text-nowrap">{{ \Carbon\Carbon::parse($pendaftaran->tanggal_pendakian)->format('d M Y') }}</span></td>
                                <td data-label="Status">
                                    @if($pendaftaran->status == 'disetujui')
                                        <span class="badge badge-success"><i class="fas fa-check-circle" aria-hidden="true"></i>Disetujui</span>
                                    @elseif($pendaftaran->status == 'ditolak')
                                        <span class="badge badge-danger"><i class="fas fa-times-circle" aria-hidden="true"></i>Ditolak</span>
                                    @else
                                        <span class="badge badge-warning"><i class="fas fa-clock" aria-hidden="true"></i>Menunggu</span>
                                    @endif
                                </td>
                                <td data-label="Peminjaman ID">
                                    @if($pendaftaran->peminjaman_id)
                                        <span class="badge badge-info"><i class="fas fa-tools" aria-hidden="true"></i>{{ $pendaftaran->peminjaman_id }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td data-label="Aksi" class="table-stack-actions">
                                    <div class="d-flex flex-wrap gap-2 admin-actions">
                                        <a href="{{ route('admin.pendaftaran.show', $pendaftaran->id_pendaftaran) }}"
                                           class="btn btn-outline-primary btn-sm">
                                            <i class="fas fa-eye me-1" aria-hidden="true"></i>Lihat
                                        </a>
                                        <form method="POST" action="{{ route('admin.pendaftaran.update-status', $pendaftaran) }}"
                                              class="d-inline" id="statusForm{{ $pendaftaran->id_pendaftaran }}">
                                            @csrf
                                            @method('PATCH')
                                            <select name="status"
                                                    class="form-select form-select-sm d-inline-block admin-status-select"
                                                    aria-label="Ubah status pendaftaran #{{ $pendaftaran->id_pendaftaran }}"
                                                    data-current-status="{{ $pendaftaran->status }}"
                                                    onchange="confirmStatusChange(this, {{ $pendaftaran->id_pendaftaran }})">
                                                <option value="menunggu" {{ $pendaftaran->status == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                                                <option value="disetujui" {{ $pendaftaran->status == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                                                <option value="ditolak" {{ $pendaftaran->status == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                                            </select>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-5">
                                    <div class="empty-state">
                                        <i class="fas fa-inbox fa-3x text-muted mb-3" aria-hidden="true"></i>
                                        <p class="fw-bold mb-1">Belum Ada Data Pendaftaran</p>
                                        <p class="text-muted mb-0">Belum ada pendaftaran yang masuk</p>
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

{{-- Page overrides removed: cards, buttons, selects and tables use partials/simaksi-tokens + admin layout --}}

<script>
function confirmStatusChange(selectElement, id) {
    const newStatus = selectElement.value;
    const currentStatus = selectElement.dataset.currentStatus || selectElement.querySelector('option[selected]')?.value;

    if (newStatus === currentStatus) {
        return; // No change
    }

    let statusText = '';
    let confirmMessage = '';

    switch(newStatus) {
        case 'disetujui':
            statusText = 'Disetujui';
            confirmMessage = 'Apakah Anda yakin ingin MENYETUJUI pendaftaran ini? User akan dapat mencetak formulir SIMAKSI.';
            break;
        case 'ditolak':
            statusText = 'Ditolak';
            confirmMessage = 'Apakah Anda yakin ingin MENOLAK pendaftaran ini?';
            break;
        case 'menunggu':
            statusText = 'Menunggu';
            confirmMessage = 'Apakah Anda yakin ingin mengubah status menjadi MENUNGGU?';
            break;
    }

    Swal.fire({
        icon: newStatus === 'ditolak' ? 'warning' : 'question',
        title: `Ubah status menjadi ${statusText}?`,
        text: confirmMessage,
        showCancelButton: true,
        confirmButtonText: 'Ya, lanjutkan',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#28a745'
    }).then((result) => {
        if (result.isConfirmed) {
            selectElement.dataset.currentStatus = newStatus;
            selectElement.form.submit();
        } else {
            selectElement.value = currentStatus;
        }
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
