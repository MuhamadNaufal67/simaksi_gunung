@extends('layouts.main')

@section('title', 'Rute Pendakian - SIMAKSI')

@section('content')
<section aria-labelledby="ruteGunungTitle">
    <header class="page-heading">
        <span class="page-heading-eyebrow">Jalur resmi</span>
        <h1 id="ruteGunungTitle" class="fw-bold text-break"><i class="fa fa-shoe-prints simaksi-icon me-2" aria-hidden="true"></i>Rute Pendakian {{ $gunung->nama_gunung }}</h1>
        <p>Pilih jalur resmi pendakian untuk keamanan dan kenyamanan.</p>
    </header>

    @if($gunung->latitude && $gunung->longitude)
        <div class="card-simaksi p-4 mb-4">
            <div class="d-flex align-items-center gap-2 mb-3">
                <i class="fa fa-map simaksi-icon" aria-hidden="true"></i>
                <h2 class="h5 fw-bold mb-0">Lokasi Gunung {{ $gunung->nama_gunung }} di Peta</h2>
            </div>
            <div id="map" class="w-100 simaksi-map"></div>
        </div>
    @endif

    <div class="row g-3">
        @forelse($rutes as $r)
            <div class="col-12 col-md-6 col-lg-4">
                <article class="card-simaksi card-lift overflow-hidden h-100 d-flex flex-column">
                    <div class="simaksi-media simaksi-media-180">
                        <img src="{{ asset('images/rute/default.jpg') }}" alt="{{ $r->nama_rute }}" class="w-100 h-100 simaksi-cover" width="600" height="360" loading="lazy" decoding="async">
                    </div>
                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <span class="badge badge-simaksi bg-success text-white px-3 py-2 fw-bold mb-2 d-inline-flex align-items-center align-self-start text-wrap text-start">
                            <i class="fa fa-mountain me-1" aria-hidden="true"></i>{{ $gunung->nama_gunung }}
                        </span>
                        <h2 class="h5 fw-bold mb-2 text-break">{{ $r->nama_rute }}</h2>

                        <div class="text-muted simaksi-text-relaxed simaksi-fs-sm text-break mb-3">
                            <div class="d-flex align-items-start gap-2 mb-1">
                                <i class="fa fa-tag simaksi-icon mt-1" aria-hidden="true"></i>
                                <span><strong>Harga:</strong> Rp {{ number_format($r->harga, 0, ',', '.') }}</span>
                            </div>
                            <div class="d-flex align-items-start gap-2">
                                <i class="fa fa-info-circle simaksi-icon mt-1" aria-hidden="true"></i>
                                <span><strong>Deskripsi:</strong> {{ $r->deskripsi ?? 'Tidak ada deskripsi.' }}</span>
                            </div>
                        </div>

                        <a href="{{ route('pendaftaran.create.with.params', ['gunung_id' => $gunung->id_gunung, 'rute_id' => $r->id_rute]) }}" class="btn btn-simaksi-primary w-100 fw-bold rounded-4 mt-auto">
                            <i class="fa fa-file-pen me-2" aria-hidden="true"></i> Daftar SIMAKSI
                        </a>
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12">
                <div class="card-simaksi empty-state">
                    <i class="fa fa-route fa-2x simaksi-icon mb-3" aria-hidden="true"></i>
                    <div class="fw-bold text-body mb-1">Tidak ada data rute pendakian</div>
                    <div class="simaksi-fs-sm">Coba pilih gunung lainnya.</div>
                </div>
            </div>
        @endforelse
    </div>
</section>
@endsection

@push('scripts')
    @if($gunung->latitude && $gunung->longitude)
        <script src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google_maps.key') }}&callback=initMap" async defer></script>
        <script>
            function initMap(){
                var lat = parseFloat('{{ $gunung->latitude }}');
                var lng = parseFloat('{{ $gunung->longitude }}');
                var center = { lat: lat, lng: lng };
                var map = new google.maps.Map(document.getElementById('map'), {
                    center: center,
                    zoom: 12
                });
                new google.maps.Marker({ position: center, map: map, title: '{{ $gunung->nama_gunung }}' });
            }
        </script>
    @endif
@endpush
