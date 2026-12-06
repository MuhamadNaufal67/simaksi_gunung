@extends('layouts.main')

@section('title', 'Pembayaran SIMAKSI')

@push('styles')
<style>
    .bayar-trip-photo{height:160px;}
    .bayar-facts{display:grid; grid-template-columns:auto 1fr; gap:var(--simaksi-space-2) var(--simaksi-space-4); margin:0;}
    .bayar-facts dt{font-weight:500; color:var(--simaksi-muted, #6b7280);}
    .bayar-facts dd{margin:0; font-weight:600; text-align:right;}
    .bayar-bill-row{display:flex; justify-content:space-between; gap:var(--simaksi-space-3); padding:var(--simaksi-space-2) 0;}
    .bayar-total{display:flex; justify-content:space-between; align-items:baseline; gap:var(--simaksi-space-3); border-top:1px dashed var(--simaksi-border); margin-top:var(--simaksi-space-2); padding-top:var(--simaksi-space-3);}
    .bayar-total .amount{font-size:1.75rem; font-weight:800; color:var(--simaksi-primary);}
</style>
@endpush

@section('content')
@php
    $rute = $pendaftaran->rutePendakian;
    $rupiah = fn ($n) => 'Rp '.number_format((int) $n, 0, ',', '.');
@endphp

<div class="app-content">
    <div class="page-heading">
        <nav class="breadcrumb-simaksi" aria-label="Breadcrumb">
            <a href="{{ route('dashboard') }}">Home</a>
            <span class="mx-2" aria-hidden="true">/</span>
            <a href="{{ route('pendaftaran.index') }}">Pendaftaran</a>
            <span class="mx-2" aria-hidden="true">/</span>
            <span class="fw-semibold" aria-current="page">Pembayaran</span>
        </nav>
        <h1 class="fw-bold">Pembayaran SIMAKSI</h1>
        <p class="mb-0">Selesaikan pembayaran agar pendaftaran Anda bisa diverifikasi petugas.</p>
    </div>

    <div class="row g-4 align-items-start">
        <div class="col-12 col-lg-7">
            <section class="card-simaksi overflow-hidden" aria-labelledby="bayarTripTitle">
                <div class="simaksi-media bayar-trip-photo">
                    <img src="{{ $rute?->gambar_url ?? asset('images/gunung/default.jpg') }}" alt="" class="w-100 h-100 simaksi-cover" width="960" height="160">
                </div>
                <div class="p-4">
                    <div class="text-muted simaksi-fs-sm mb-1">Pendaftaran #{{ $pendaftaran->id_pendaftaran }}</div>
                    <h2 id="bayarTripTitle" class="h4 fw-bold mb-1 text-break">{{ $rute->gunung->nama_gunung ?? '-' }}</h2>
                    <div class="text-muted mb-4 text-break">Jalur {{ $rute->nama_rute ?? '-' }}</div>

                    <dl class="bayar-facts">
                        <dt>Jadwal</dt>
                        <dd class="text-nowrap">{{ \App\Support\Tanggal::rentang($pendaftaran->tanggal_pendakian, $pendaftaran->tanggal_turun) }}</dd>
                        <dt>Jumlah pendaki</dt>
                        <dd>{{ $pendaftaran->jumlah_pendaki ?? 1 }} orang</dd>
                        <dt>Pembayaran</dt>
                        <dd><span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25">Belum dibayar</span></dd>
                    </dl>
                </div>
            </section>
        </div>

        <div class="col-12 col-lg-5">
            <section class="card-simaksi p-4" aria-labelledby="bayarBillTitle">
                <h2 id="bayarBillTitle" class="h5 fw-bold mb-3">Rincian biaya</h2>

                <div class="bayar-bill-row">
                    <span>Biaya SIMAKSI</span>
                    <span class="fw-semibold">{{ $rupiah($biayaSimaksi) }}</span>
                </div>
                @if($biayaAlat > 0)
                    <div class="bayar-bill-row">
                        <span>Peminjaman alat</span>
                        <span class="fw-semibold">{{ $rupiah($biayaAlat) }}</span>
                    </div>
                @endif
                <div class="bayar-total">
                    <span class="fw-semibold">Total</span>
                    <span class="amount">{{ $rupiah($biayaSimaksi + $biayaAlat) }}</span>
                </div>

                <div class="d-grid mt-4">
                    <button id="pay-button" type="button" class="btn btn-simaksi-primary text-white fw-bold btn-lg">
                        <i class="fa fa-lock me-2" aria-hidden="true"></i>Bayar {{ $rupiah($biayaSimaksi + $biayaAlat) }}
                    </button>
                </div>
                <p class="text-muted simaksi-fs-sm mt-3 mb-0">
                    Diproses aman oleh Midtrans: transfer bank (virtual account), e-wallet, kartu, atau gerai retail.
                    Status berubah menjadi lunas otomatis setelah dana diterima.
                </p>

                <hr class="my-4">
                <a href="{{ route('pendaftaran.index') }}" class="btn btn-outline-primary w-100"><i class="fa fa-arrow-left me-2" aria-hidden="true"></i>Kembali ke daftar pendaftaran</a>
            </section>
        </div>
    </div>
</div>

{{-- ===== Keep Midtrans Snap logic identical ===== --}}
{{-- Midtrans Snap already loaded in layout? If not, we include script. --}}
<script type="text/javascript"
    src="https://app.sandbox.midtrans.com/snap/snap.js"
    data-client-key="{{ config('midtrans.client_key') }}">
</script>

<script type="text/javascript">
  const payButton = document.getElementById('pay-button');
  const listUrl = @json(route('pendaftaran.index'));
  function payResult(icon, title, text, thenGoToList) {
    Swal.fire({ icon, title, text, confirmButtonColor: '#15803d' })
      .then(() => { if (thenGoToList) window.location.href = listUrl; });
  }
  payButton.addEventListener('click', function () {
    if (!window.snap || typeof window.snap.pay !== 'function') {
      payResult('warning', 'Pembayaran belum bisa dibuka', 'Muat ulang halaman ini lalu coba lagi.', false);
      return;
    }
    window.snap.pay(@json($snapToken), {
      onSuccess: function(){
        payResult('success', 'Pembayaran diterima', 'Status pembayaran diperbarui otomatis, lalu pendaftaran Anda diverifikasi admin.', true);
      },
      onPending: function(){
        payResult('info', 'Menunggu pembayaran', 'Selesaikan pembayaran sesuai instruksi. Status diperbarui otomatis setelah dana diterima.', true);
      },
      onError: function(){
        payResult('error', 'Pembayaran gagal', 'Pembayaran tidak berhasil diproses. Silakan coba lagi.', false);
      },
      onClose: function(){
        payResult('warning', 'Pembayaran belum selesai', 'Anda menutup jendela pembayaran. Tekan Bayar untuk melanjutkan.', false);
      }
    });
  });
</script>

@endsection

