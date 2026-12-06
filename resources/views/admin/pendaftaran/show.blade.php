@extends('admin.layouts.app')

@section('title', 'Detail Pendaftaran - Admin')

@section('content')
<header class="page-heading">
    <div class="page-heading-bar">
        <div>
            <span class="page-heading-eyebrow">Admin</span>
            <h1>Detail Pendaftaran #{{ $pendaftaran->id_pendaftaran }}</h1>
            <p>Periksa data pendaki, lalu setujui atau tolak pendaftaran.</p>
        </div>
        <div class="page-heading-actions">
            <a href="{{ route('admin.pendaftaran.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2" aria-hidden="true"></i>Kembali
            </a>
        </div>
    </div>
</header>

<div class="row g-4">
    <div class="col-12 col-lg-8">
        <section class="card-simaksi" aria-labelledby="infoHeading">
            <div class="card-header">
                <h2 class="h5 mb-0 fw-bold" id="infoHeading">Informasi Pendaftaran</h2>
            </div>
            <div class="card-body">
                <dl class="simaksi-dl">
                    <dt>ID Pendaftaran</dt>
                    <dd>#{{ $pendaftaran->id_pendaftaran }}</dd>
                    <dt>User</dt>
                    <dd>{{ $pendaftaran->user->nama_lengkap }}</dd>
                    <dt>Email</dt>
                    <dd>{{ $pendaftaran->user->email }}</dd>
                    <dt>Gunung</dt>
                    <dd>{{ $pendaftaran->gunung->nama_gunung }}</dd>
                    <dt>Rute</dt>
                    <dd>{{ $pendaftaran->rutePendakian->nama_rute }}</dd>
                    <dt>Tanggal Pendakian</dt>
                    <dd>{{ $pendaftaran->tanggal_pendakian }}</dd>
                    <dt>Tanggal Turun</dt>
                    <dd>{{ $pendaftaran->tanggal_turun }}</dd>
                    <dt>Jumlah Pendaki</dt>
                    <dd>{{ $pendaftaran->jumlah_pendaki }}</dd>
                    <dt>Status</dt>
                    <dd>
                        <span class="badge badge-{{ $pendaftaran->status == 'disetujui' ? 'success' : ($pendaftaran->status == 'ditolak' ? 'danger' : 'warning') }}">
                            {{ ucfirst($pendaftaran->status) }}
                        </span>
                    </dd>
                    <dt>Status Pembayaran</dt>
                    <dd>{{ ucfirst($pendaftaran->status_pembayaran) }}</dd>
                </dl>

                <hr class="my-4">
                <h3 class="h6 fw-bold mb-3">Identitas Pendaki Utama</h3>
                <dl class="simaksi-dl">
                    <dt>Nama Lengkap</dt>
                    <dd>{{ $pendaftaran->user->nama_lengkap }}</dd>
                    <dt>Jenis Identitas</dt>
                    <dd>{{ $pendaftaran->jenis_identitas ?? 'Belum diisi' }}</dd>
                    <dt>No Identitas</dt>
                    <dd>{{ $pendaftaran->no_identitas ?? 'Belum diisi' }}</dd>
                    @if($pendaftaran->foto_identitas)
                        <dt>Foto Identitas</dt>
                        <dd><a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($pendaftaran->foto_identitas) }}" target="_blank" rel="noopener">Lihat Foto</a></dd>
                    @endif
                </dl>

                <hr class="my-4">
                <h3 class="h6 fw-bold mb-3">Anggota Pendakian</h3>
                @if($pendaftaran->anggotaPendakian->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm align-middle table-stack">
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>Jenis Identitas</th>
                                    <th>No Identitas</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pendaftaran->anggotaPendakian as $anggota)
                                <tr>
                                    <td data-label="Nama" class="text-break">{{ $anggota->nama_lengkap }}</td>
                                    <td data-label="Jenis Identitas">{{ $anggota->jenis_identitas }}</td>
                                    <td data-label="No Identitas" class="text-break">{{ $anggota->no_identitas }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted mb-0">Tidak ada anggota pendakian tambahan.</p>
                @endif

                @if($pendaftaran->gunung && $pendaftaran->gunung->latitude && $pendaftaran->gunung->longitude)
                    <hr class="my-4">
                    <h3 class="h6 fw-bold mb-3">Lokasi Gunung</h3>
                    <div id="map" class="w-100 simaksi-map simaksi-map-compact"></div>
                @endif
            </div>
        </section>
    </div>

    <div class="col-12 col-lg-4">
        <section class="card-simaksi sticky-lg-top simaksi-sticky" aria-labelledby="actionHeading">
            <div class="card-header">
                <h2 class="h5 mb-0 fw-bold" id="actionHeading">Aksi</h2>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.pendaftaran.update-status', $pendaftaran) }}" method="POST" data-confirm-message="Simpan perubahan status pendaftaran ini?" data-confirm-title="Konfirmasi Status" data-confirm-ok="Ya, simpan">
                    @csrf
                    @method('PATCH')
                    <div class="mb-3">
                        <label for="status" class="form-label fw-bold">Ubah Status Persetujuan</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="menunggu" {{ $pendaftaran->status == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                            <option value="disetujui" {{ $pendaftaran->status == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                            <option value="ditolak" {{ $pendaftaran->status == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-simaksi-primary w-100">Simpan Perubahan</button>
                </form>
            </div>
        </section>
    </div>
</div>
@endsection

@push('scripts')
    @if($pendaftaran->gunung && $pendaftaran->gunung->latitude && $pendaftaran->gunung->longitude)
    <script src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google_maps.key') }}&callback=initMap" async defer></script>
        <script>
            function initMap() {
                var lat = parseFloat('{{ $pendaftaran->gunung->latitude }}');
                var lng = parseFloat('{{ $pendaftaran->gunung->longitude }}');
                var center = { lat: lat, lng: lng };
                var map = new google.maps.Map(document.getElementById('map'), {
                    center: center,
                    zoom: 12
                });
                new google.maps.Marker({
                    position: center,
                    map: map,
                    title: '{{ $pendaftaran->gunung->nama_gunung }}'
                });
            }
        </script>
    @endif
@endpush
