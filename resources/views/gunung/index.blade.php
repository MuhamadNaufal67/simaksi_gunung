@extends('layouts.main')

@section('title', 'Daftar Gunung')

@section('content')
<section aria-labelledby="gunungTitle">
    <header class="page-heading">
        <div class="page-heading-bar">
            <div>
                <span class="page-heading-eyebrow">Jelajahi</span>
                <h1 id="gunungTitle" class="fw-bold"><i class="fa fa-mountain simaksi-icon me-2" aria-hidden="true"></i>Daftar Gunung di Indonesia</h1>
                <p>Temukan informasi lengkap tentang gunung dan rute pendakian di Indonesia.</p>
            </div>

            @if(isset($query))
                <div class="page-heading-actions">
                    <div class="card-simaksi p-3 simaksi-minw-card" role="status">
                        <div class="text-muted fw-semibold simaksi-fs-sm">Hasil pencarian</div>
                        <div class="fw-bold text-break">"{{ $query }}"</div>
                        <div class="text-muted simaksi-fs-sm">{{ $gunungs->count() }} hasil</div>
                    </div>
                </div>
            @endif
        </div>
    </header>

    <div class="card-simaksi p-3 mb-4">
        <form class="row g-2 align-items-end" method="GET" action="{{ url()->current() }}" role="search" data-search-form>
            <div class="col-12 col-md-8">
                <label for="gunungSearch" class="form-label mb-1">Cari gunung</label>
                <input type="text" id="gunungSearch" name="q" class="form-control" value="{{ request()->get('q') }}" placeholder="Masukkan nama gunung..." data-search-input maxlength="100">
            </div>
            <div class="col-12 col-md-4">
                <button type="submit" class="btn btn-simaksi-primary w-100 fw-bold">
                    <i class="fa fa-search me-2" aria-hidden="true"></i> Cari
                </button>
            </div>
        </form>
    </div>

    @if($gunungs->isEmpty())
        <div class="card-simaksi empty-state">
            <i class="fa fa-mountain fa-2x simaksi-icon mb-3" aria-hidden="true"></i>
            <div class="fw-bold text-body mb-1">Belum ada data gunung</div>
            <div class="simaksi-fs-sm">Coba ubah kata kunci pencarian.</div>
        </div>
    @else
        <div class="row g-3">
            @foreach($gunungs as $gunung)
                <div class="col-12 col-md-6 col-lg-4">
                    <article class="card-simaksi card-lift overflow-hidden h-100 position-relative">
                        <div class="simaksi-media simaksi-media-180">
                            <img src="{{ asset('images/gunung/' . ($gunung->gambar ?? 'default.jpg')) }}"
                                 alt="{{ $gunung->nama_gunung }}"
                                 class="w-100 h-100 simaksi-cover" width="600" height="360" loading="lazy" decoding="async">
                        </div>

                        <div class="p-4">
                            <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                                <h2 class="h5 fw-bold mb-0 text-break"><a href="{{ route('rute.by-gunung', $gunung->id_gunung) }}" class="stretched-link text-decoration-none text-reset">{{ $gunung->nama_gunung }}</a></h2>
                                <span class="badge badge-simaksi bg-success text-white flex-shrink-0">Rp {{ number_format($gunung->harga_simaksi, 0, ',', '.') }}</span>
                            </div>

                            <p class="text-muted mb-3 simaksi-text-relaxed text-break">
                                {{ Str::limit($gunung->deskripsi, 120) }}
                            </p>

                            <div class="d-flex align-items-center justify-content-between">
                                <div class="text-muted fw-semibold simaksi-fs-sm">
                                    <i class="fa fa-map-marker-alt me-2 simaksi-icon" aria-hidden="true"></i>{{ $gunung->lokasi }}
                                </div>
                            </div>

                            <div class="d-flex gap-2 mt-3">
                                <a href="{{ route('rute.by-gunung', $gunung->id_gunung) }}" class="btn btn-simaksi-primary btn-sm fw-bold rounded-4 position-relative z-2">
                                    Lihat Rute
                                </a>
                                @if($gunung->latitude && $gunung->longitude)
                                    <a href="https://www.google.com/maps/search/?api=1&query={{ $gunung->latitude }},{{ $gunung->longitude }}" target="_blank" rel="noopener" class="btn btn-simaksi-secondary btn-sm fw-bold rounded-4 position-relative z-2">
                                        <i class="fa fa-map me-1" aria-hidden="true"></i> Maps
                                    </a>
                                @endif
                            </div>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>

        {{-- Pagination (links hanya jika data paginate). Untuk koleksi biasa, hindari error links(). --}}
        <div class="mt-4">
            @if(method_exists($gunungs, 'links'))
                {{ $gunungs->links() }}
            @endif
        </div>
    @endif
</section>
@endsection

