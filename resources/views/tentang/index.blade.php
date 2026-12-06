@extends('layouts.main')

@section('title', 'Tentang SIMAKSI - Sistem Manajemen Pendakian')

@section('content')
<section aria-labelledby="tentangTitle">
    {{-- Hero --}}
    <header class="card-simaksi mb-4 simaksi-hero">
        <div class="p-4 p-md-5 pb-5">
            <div class="d-flex align-items-center gap-3 flex-wrap">
                <span class="badge bg-light text-dark rounded-pill px-3 py-2 fw-bold"><i class="fa fa-info-circle me-1" aria-hidden="true"></i> Tentang SIMAKSI</span>
                <span class="text-white-50 fw-semibold">Sistem Informasi Manajemen Pendakian Gunung Indonesia</span>
            </div>
            <h1 id="tentangTitle" class="h2 fw-bold mt-3 mb-2">Membuat pendakian lebih tertata dan aman</h1>
            <p class="mb-0 text-white-50 simaksi-measure simaksi-text-relaxed">SIMAKSI membantu pendaki mengakses informasi jalur resmi, panduan keselamatan, dan pengurusan surat izin dengan lebih mudah.</p>
        </div>
    </header>

    <div class="row g-4">
        {{-- Visi & Misi --}}
        <div class="col-12 col-lg-7">
            <div class="card-simaksi p-4 h-100">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <i class="fa fa-bullseye simaksi-icon" aria-hidden="true"></i>
                    <h2 class="h4 fw-bold mb-0">Visi & Misi</h2>
                </div>

                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <div class="p-3 simaksi-soft-panel h-100">
                            <div class="fw-bold mb-2">Visi</div>
                            <p class="text-muted mb-0 simaksi-text-relaxed">Meningkatkan akses informasi pendakian resmi agar pendaki dapat membuat keputusan yang lebih aman dan bertanggung jawab.</p>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="p-3 simaksi-soft-panel h-100">
                            <div class="fw-bold mb-2">Misi</div>
                            <ul class="text-muted mb-0 simaksi-text-relaxed simaksi-list">
                                <li>Memberikan data jalur resmi dan panduan keselamatan.</li>
                                <li>Mempermudah pengurusan surat izin pendakian.</li>
                                <li>Menumbuhkan kesadaran konservasi dan keselamatan.</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <div class="text-muted simaksi-text-relaxed">
                    <p class="mb-3"><strong>SIMAKSI</strong> (Sistem Informasi Manajemen Pendakian Gunung) adalah platform digital yang dirancang untuk membantu pendaki dalam mengakses informasi jalur resmi, panduan keselamatan, serta pengurusan surat izin pendakian dengan mudah.</p>
                    <p class="mb-3">Dengan adanya SIMAKSI, proses perizinan pendakian menjadi lebih terstruktur, efisien, dan transparan. Pendaki dapat mengetahui informasi gunung, rute pendakian resmi, serta mempelajari panduan penting sebelum mendaki.</p>
                    <p class="mb-0">Website ini juga bertujuan untuk meningkatkan kesadaran pendaki terhadap pentingnya konservasi alam dan keselamatan dalam aktivitas pendakian. Kami bekerja sama dengan taman nasional dan lembaga terkait untuk menyediakan data resmi dan akurat.</p>
                </div>
            </div>
        </div>

        {{-- Timeline --}}
        <div class="col-12 col-lg-5">
            <div class="card-simaksi p-4 h-100">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <i class="fa fa-history simaksi-icon" aria-hidden="true"></i>
                    <h2 class="h4 fw-bold mb-0">Timeline</h2>
                </div>

                <div class="d-grid gap-3">
                    <div class="d-flex gap-3">
                        <div class="simaksi-icon-tile" aria-hidden="true">1</div>
                        <div>
                            <div class="fw-bold">Koleksi Data</div>
                            <div class="text-muted simaksi-text-relaxed">Mengumpulkan informasi jalur resmi & detail pendakian.</div>
                        </div>
                    </div>
                    <div class="d-flex gap-3">
                        <div class="simaksi-icon-tile" aria-hidden="true">2</div>
                        <div>
                            <div class="fw-bold">Validasi & Integrasi</div>
                            <div class="text-muted simaksi-text-relaxed">Menyatukan data ke dalam alur sistem SIMAKSI.</div>
                        </div>
                    </div>
                    <div class="d-flex gap-3">
                        <div class="simaksi-icon-tile" aria-hidden="true">3</div>
                        <div>
                            <div class="fw-bold">Publik & Pemantauan</div>
                            <div class="text-muted simaksi-text-relaxed">Mengoptimalkan pengalaman pengguna dan pembaruan informasi.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Team --}}
    <div class="mt-4 mt-md-5">
        <h2 class="h4 fw-bold mb-3">Tim Pengembang</h2>
        <div class="row g-3">
            <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
                <div class="card-simaksi p-4 h-100 text-center">
                    <img src="{{ asset('images/Naufal.jpg') }}" alt="Muhamad Naufal Nazih" class="rounded-circle simaksi-avatar-96" width="96" height="96" loading="lazy" decoding="async">
                    <div class="fw-bold mt-3">Muhamad Naufal Nazih</div>
                    <div class="text-muted simaksi-fs-sm">Frontend Developer</div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
                <div class="card-simaksi p-4 h-100 text-center">
                    <img src="{{ asset('images/arga.png') }}" alt="Muhammad Arga Ashary" class="rounded-circle simaksi-avatar-96" width="96" height="96" loading="lazy" decoding="async">
                    <div class="fw-bold mt-3">Muhammad Arga Ashary</div>
                    <div class="text-muted simaksi-fs-sm">Backend Developer</div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
                <div class="card-simaksi p-4 h-100 text-center">
                    <img src="{{ asset('images/Alsel.jpg') }}" alt="Muhamad Alsel Ashrori" class="rounded-circle simaksi-avatar-96" width="96" height="96" loading="lazy" decoding="async">
                    <div class="fw-bold mt-3">Muhamad Alsel Ashrori</div>
                    <div class="text-muted simaksi-fs-sm">UI/UX Designer</div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
                <div class="card-simaksi p-4 h-100 text-center">
                    <img src="{{ asset('images/abid.jpg') }}" alt="Muhammad Syuja Al Abid" class="rounded-circle simaksi-avatar-96" width="96" height="96" loading="lazy" decoding="async">
                    <div class="fw-bold mt-3">Muhammad Syuja Al Abid</div>
                    <div class="text-muted simaksi-fs-sm">Project Manager</div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
                <div class="card-simaksi p-4 h-100 text-center">
                    <img src="{{ asset('images/iben.jpg') }}" alt="Ibnu Agustiana" class="rounded-circle simaksi-avatar-96" width="96" height="96" loading="lazy" decoding="async">
                    <div class="fw-bold mt-3">Ibnu Agustiana</div>
                    <div class="text-muted simaksi-fs-sm">Content Writer</div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
                <div class="card-simaksi p-4 h-100 text-center">
                    <img src="{{ asset('images/fakhrin.jpg') }}" alt="Fakhrin Zharauri Agna" class="rounded-circle simaksi-avatar-96" width="96" height="96" loading="lazy" decoding="async">
                    <div class="fw-bold mt-3">Fakhrin Zharauri Agna</div>
                    <div class="text-muted simaksi-fs-sm">Quality Assurance</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Photo credits: required by the Creative Commons licences of the Wikimedia Commons photos --}}
    @php($photoCredits = json_decode(file_get_contents(resource_path('data/photo-credits.json')), true) ?? [])
    <div class="mt-4 mt-md-5" id="kredit-foto">
        <h2 class="h4 fw-bold mb-2">Kredit Foto</h2>
        <p class="text-muted simaksi-fs-sm mb-3">Foto gunung dan jalur berasal dari Wikimedia Commons, dipotong dan diperkecil untuk situs ini, dan dipakai sesuai lisensinya.</p>
        <details class="card-simaksi p-3 p-md-4">
            <summary class="fw-semibold">Lihat {{ count($photoCredits) }} foto beserta pembuat dan lisensinya</summary>
            <ul class="list-unstyled mb-0 mt-3 simaksi-fs-sm">
                @foreach($photoCredits as $credit)
                    <li class="py-2 border-top">
                        <span class="fw-semibold">{{ $credit['subject'] }}</span>:
                        <a href="{{ $credit['source'] }}" target="_blank" rel="noopener">{{ $credit['title'] }}</a>
                        oleh {{ $credit['author'] }},
                        <a href="{{ $credit['license_url'] }}" target="_blank" rel="noopener license">{{ $credit['license'] }}</a>
                    </li>
                @endforeach
            </ul>
        </details>
    </div>
</section>
@endsection

