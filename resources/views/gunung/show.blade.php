@extends('layouts.main')

@section('title', $gunung->nama_gunung)

@section('content')
<section aria-labelledby="gunungShowTitle">
    {{-- Hero --}}
    <header class="card-simaksi mb-4 simaksi-hero">
        <div class="p-4 p-md-5 pb-5">
            <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3">
                <div class="min-w-0">
                    <span class="page-heading-eyebrow text-white">Detail gunung</span>
                    <h1 id="gunungShowTitle" class="h2 fw-bold mb-2 text-break">{{ $gunung->nama_gunung }}</h1>
                    <p class="mb-0 text-white-50 fw-semibold">Informasi resmi untuk rute dan pendakian yang lebih terarah</p>
                </div>
                <div class="d-flex flex-wrap gap-2 justify-content-md-end">
                    <span class="badge badge-simaksi bg-light text-dark rounded-pill px-3 py-2 fw-bold text-wrap">
                        <i class="fa fa-map-marker-alt me-1" aria-hidden="true"></i> {{ $gunung->lokasi }}
                    </span>
                    <span class="badge badge-simaksi bg-light text-dark rounded-pill px-3 py-2 fw-bold">
                        <i class="fa fa-mountain me-1" aria-hidden="true"></i> {{ number_format($gunung->ketinggian,0,',','.') }} mdpl
                    </span>
                </div>
            </div>
        </div>
    </header>

    <div class="row g-4">
        <div class="col-12 col-lg-8">
            {{-- Gallery/Media --}}
            <div class="card-simaksi overflow-hidden mb-4">
                <div class="row g-0">
                    <div class="col-12">
                        @if($gunung->gambar)
                            <div class="simaksi-media simaksi-media-320">
                                <img src="{{ asset('images/gunung/' . $gunung->gambar) }}" alt="{{ $gunung->nama_gunung }}"
                                     class="w-100 h-100 simaksi-cover" width="960" height="320" fetchpriority="high">
                            </div>
                        @else
                            <div class="p-5 text-center">
                                <div class="text-muted">Tidak ada gambar untuk gunung ini.</div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Informasi --}}
            <div class="card-simaksi p-4 mb-4">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <i class="fa fa-info-circle simaksi-icon" aria-hidden="true"></i>
                    <h2 class="h4 fw-bold mb-0">Informasi</h2>
                </div>

                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <div class="text-muted fw-semibold mb-1">Ketinggian</div>
                        <div class="fw-bold">{{ number_format($gunung->ketinggian,0,',','.') }} mdpl</div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="text-muted fw-semibold mb-1">Harga SIMAKSI</div>
                        <div class="fw-bold">Rp {{ number_format($gunung->harga_simaksi ?? 0, 0, ',', '.') }}</div>
                    </div>
                </div>

                <hr class="my-4">

                <div class="text-muted simaksi-text-relaxed text-break">
                    {{ $gunung->deskripsi }}
                </div>
            </div>

            {{-- Fasilitas --}}
            <div class="card-simaksi p-4 mb-4">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <i class="fa fa-cogs simaksi-icon" aria-hidden="true"></i>
                    <h2 class="h4 fw-bold mb-0">Fasilitas</h2>
                </div>
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <div class="d-flex gap-2 align-items-start">
                            <i class="fa fa-check-circle text-success mt-1" aria-hidden="true"></i>
                            <div>
                                <div class="fw-bold">Panduan Pendakian</div>
                                <div class="text-muted simaksi-text-relaxed">Akses panduan keselamatan sebelum memulai.</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="d-flex gap-2 align-items-start">
                            <i class="fa fa-check-circle text-success mt-1" aria-hidden="true"></i>
                            <div>
                                <div class="fw-bold">Informasi Lokasi</div>
                                <div class="text-muted simaksi-text-relaxed">Tersedia peta lokasi gunung (jika koordinat tersedia).</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Peta (tetap business logic/JS) --}}
            @if($gunung->latitude && $gunung->longitude)
                <div class="card-simaksi p-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <i class="fa fa-map simaksi-icon" aria-hidden="true"></i>
                        <h2 class="h4 fw-bold mb-0">Lokasi di Peta</h2>
                    </div>
                    <div id="map" class="w-100 simaksi-map"></div>
                </div>
            @endif
        </div>

        <div class="col-12 col-lg-4">
            <div class="card-simaksi p-4 sticky-top simaksi-sticky">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <i class="fa fa-briefcase simaksi-icon" aria-hidden="true"></i>
                    <h2 class="h4 fw-bold mb-0">Ringkasan</h2>
                </div>

                <div class="d-grid gap-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted fw-semibold">Gunung</span>
                        <span class="fw-bold text-end text-break">{{ $gunung->nama_gunung }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted fw-semibold">Lokasi</span>
                        <span class="fw-bold text-end text-break">{{ $gunung->lokasi }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted fw-semibold">Harga SIMAKSI</span>
                        <span class="fw-bold">Rp {{ number_format($gunung->harga_simaksi ?? 0, 0, ',', '.') }}</span>
                    </div>
                </div>

                <hr class="my-4">

                <a href="{{ route('rute.by-gunung', $gunung->id_gunung) }}" class="btn btn-simaksi-primary w-100 fw-bold rounded-4 py-2">
                    <i class="fa fa-paper-plane me-2" aria-hidden="true"></i> Lihat Rute & Daftar
                </a>

                <a href="{{ route('panduan') }}" class="btn btn-simaksi-secondary w-100 fw-bold rounded-4 py-2 mt-2">
                    <i class="fa fa-book me-2" aria-hidden="true"></i> Baca Panduan
                </a>
            </div>
        </div>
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

