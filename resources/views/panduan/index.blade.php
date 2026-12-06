@extends('layouts.main')

@section('title', 'Panduan Pendakian - SIMAKSI')

@section('content')
<section aria-labelledby="panduanTitle">
    <header class="page-heading">
        <span class="page-heading-eyebrow">Sebelum mendaki</span>
        <h1 id="panduanTitle" class="fw-bold"><i class="fa fa-compass simaksi-icon me-2" aria-hidden="true"></i>Panduan Pendakian Gunung</h1>
        <p class="simaksi-measure">Ikuti langkah-langkah berikut agar pendakianmu aman, nyaman, dan sesuai prosedur resmi.</p>
    </header>

    <ol class="row g-3 list-unstyled mb-0">
        <li class="col-12">
            <div class="card-simaksi p-4 h-100">
                <div class="d-flex gap-3">
                    <div class="simaksi-icon-tile" aria-hidden="true">
                        <i class="fa fa-clipboard-check"></i>
                    </div>
                    <div>
                        <h2 class="h5 fw-bold mb-2">1. Persiapan Administrasi</h2>
                        <p class="text-muted mb-0 simaksi-text-relaxed">Lengkapi identitas diri, surat izin pendakian (SIMAKSI), serta dokumen pendukung seperti surat keterangan sehat dari puskesmas atau dokter. Semua dokumen ini wajib sebelum memulai pendakian.</p>
                    </div>
                </div>
            </div>
        </li>

        <li class="col-12 col-md-6">
            <div class="card-simaksi p-4 h-100">
                <div class="d-flex gap-3">
                    <div class="simaksi-icon-tile" aria-hidden="true">
                        <i class="fa fa-suitcase-rolling"></i>
                    </div>
                    <div>
                        <h2 class="h5 fw-bold mb-2">2. Persiapan Peralatan</h2>
                        <p class="text-muted mb-0 simaksi-text-relaxed">Bawa perlengkapan sesuai kebutuhan: tenda, matras, sleeping bag, pakaian hangat, jas hujan, obat pribadi, dan peralatan masak. Jika perlu, pinjam alat pendakian melalui sistem peminjaman alat yang tersedia di web ini. Hindari membawa barang berlebihan yang tidak diperlukan.</p>
                    </div>
                </div>
            </div>
        </li>

        <li class="col-12 col-md-6">
            <div class="card-simaksi p-4 h-100">
                <div class="d-flex gap-3">
                    <div class="simaksi-icon-tile" aria-hidden="true">
                        <i class="fa fa-route"></i>
                    </div>
                    <div>
                        <h2 class="h5 fw-bold mb-2">3. Mengikuti Jalur Resmi</h2>
                        <p class="text-muted mb-0 simaksi-text-relaxed">Gunakan jalur pendakian resmi yang sudah ditetapkan oleh pengelola taman nasional. Hindari jalur ilegal untuk menjaga keselamatan dan kelestarian alam sekitar.</p>
                    </div>
                </div>
            </div>
        </li>

        <li class="col-12 col-md-6">
            <div class="card-simaksi p-4 h-100">
                <div class="d-flex gap-3">
                    <div class="simaksi-icon-tile" aria-hidden="true">
                        <i class="fa fa-leaf"></i>
                    </div>
                    <div>
                        <h2 class="h5 fw-bold mb-2">4. Jaga Kebersihan & Alam</h2>
                        <p class="text-muted mb-0 simaksi-text-relaxed">Bawa kembali semua sampah. Jangan meninggalkan jejak, termasuk sisa makanan, plastik, dan benda berbahaya lainnya. Ingat, pendaki bertanggung jawab menjaga keindahan alam.</p>
                    </div>
                </div>
            </div>
        </li>

        <li class="col-12 col-md-6">
            <div class="card-simaksi p-4 h-100">
                <div class="d-flex gap-3">
                    <div class="simaksi-icon-tile" aria-hidden="true">
                        <i class="fa fa-flag"></i>
                    </div>
                    <div>
                        <h2 class="h5 fw-bold mb-2">5. Lapor Sebelum & Sesudah Pendakian</h2>
                        <p class="text-muted mb-0 simaksi-text-relaxed">Lapor ke pos pendakian saat naik dan turun gunung. Petugas akan mencatat data pendaki untuk keamanan dan pemantauan cuaca atau kondisi gunung. Jika meminjam alat, pastikan untuk mengkonfirmasi peminjaman di pos sebelum masuk kawasan konservasi.</p>
                    </div>
                </div>
            </div>
        </li>
    </ol>
</section>
@endsection

