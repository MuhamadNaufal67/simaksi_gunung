@extends('layouts.main')

@section('title', 'Rute Pendakian Resmi - SIMAKSI')

@section('content')
<section aria-labelledby="ruteTitle">
    <header class="page-heading">
        <span class="page-heading-eyebrow">Jalur resmi</span>
        <h1 id="ruteTitle" class="fw-bold text-break"><i class="fa fa-shoe-prints simaksi-icon me-2" aria-hidden="true"></i>Rute Pendakian Resmi</h1>
        <p>Jalur pendakian resmi untuk keamanan dan kelestarian alam.</p>
    </header>

    @if($rutes->isEmpty())
        <div class="card-simaksi empty-state">
            <i class="fa fa-route fa-2x simaksi-icon mb-3" aria-hidden="true"></i>
            <div class="fw-bold text-body mb-1">Tidak ada data rute pendakian</div>
            <div class="simaksi-fs-sm">Coba kunjungi gunung lainnya.</div>
        </div>
    @else
        <div class="row g-3">
            @foreach($rutes as $r)
                <div class="col-12 col-md-6 col-lg-4">
                    <article class="card-simaksi overflow-hidden h-100">
                        <div class="simaksi-media simaksi-media-180">
                            <img src="{{ asset('images/rute/default.jpg') }}" alt="{{ $r->nama_rute }}" class="w-100 h-100 simaksi-cover" width="600" height="360" loading="lazy" decoding="async">
                        </div>

                        <div class="p-4">
                            <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                <span class="badge badge-simaksi bg-success text-white px-3 py-2 fw-bold text-wrap text-start">
                                    <i class="fa fa-mountain me-1" aria-hidden="true"></i>{{ $r->gunung->nama_gunung ?? 'Gunung Tidak Diketahui' }}
                                </span>
                            </div>

                            <h2 class="h5 fw-bold mb-2 text-break">{{ $r->nama_rute }}</h2>

                            <div class="text-muted simaksi-text-relaxed simaksi-fs-sm text-break">
                                <div class="d-flex align-items-start gap-2 mb-1">
                                    <i class="fa fa-tag simaksi-icon mt-1" aria-hidden="true"></i>
                                    <span><strong>Harga:</strong> Rp {{ number_format($r->harga, 0, ',', '.') }}</span>
                                </div>
                                <div class="d-flex align-items-start gap-2">
                                    <i class="fa fa-info-circle simaksi-icon mt-1" aria-hidden="true"></i>
                                    <span><strong>Deskripsi:</strong> {{ $r->deskripsi ?? 'Tidak ada deskripsi.' }}</span>
                                </div>
                            </div>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
    @endif
</section>
@endsection
