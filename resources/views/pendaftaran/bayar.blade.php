@extends('layouts.main')

@section('title', 'Pembayaran SIMAKSI')

@section('content')

<div class="app-content">

    {{-- ===================== Page Heading + Breadcrumb ===================== --}}
    <div class="page-heading">
        <div class="breadcrumb-simaksi">
            <a href="{{ route('dashboard') }}">Home</a>
            <span class="mx-2">/</span>
            <span>SIMAKSI</span>
            <span class="mx-2">/</span>
            <span class="fw-semibold">Pembayaran</span>
        </div>
        <h1 class="fw-bold">💳 Pembayaran SIMAKSI</h1>
        <p class="mb-0">Invoice modern untuk menyelesaikan pembayaran pendaftaran Anda.</p>
    </div>

    <div class="row g-3 align-items-start">

        <div class="col-12">
            <div class="card-simaksi overflow-hidden">
                <div class="card-header">
                    <div class="d-flex flex-wrap gap-2 align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-primary bg-opacity-10 text-success border border-success border-opacity-25">
                                <i class="fa fa-receipt me-1"></i>Invoice
                            </span>
                            <div class="fw-bold">#{{ $pendaftaran->id_pendaftaran }}</div>
                        </div>
                        <div>
                            <a href="{{ route('pendaftaran.index') }}" class="btn btn-outline-primary btn-sm">
                                <i class="fa fa-arrow-left me-2"></i>Kembali
                            </a>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    {{-- ===================== Invoice Header ===================== --}}
                    <div class="row g-3">
                        <div class="col-12 col-lg-7">
                            <div class="d-flex flex-column gap-2">
                                <div class="d-flex align-items-start justify-content-between gap-3">
                                    <div>
                                        <div class="text-muted small">Nama Gunung</div>
                                        <div class="fw-bold fs-5">{{ $pendaftaran->rutePendakian->gunung->nama_gunung ?? '-' }}</div>
                                    </div>
                                    <div class="text-end">
                                        <div class="text-muted small">Tanggal</div>
                                        <div class="fw-bold">{{ \Carbon\Carbon::parse($pendaftaran->tanggal_pendakian)->format('d M Y') }}</div>
                                    </div>
                                </div>

                                <div class="d-flex align-items-start justify-content-between gap-3">
                                    <div>
                                        <div class="text-muted small">Rute</div>
                                        <div class="fw-semibold">{{ $pendaftaran->rutePendakian->nama_rute ?? '-' }}</div>
                                    </div>
                                    <div class="text-end">
                                        <div class="text-muted small">Status Pembayaran</div>
                                        <div>
                                            @if(($pendaftaran->status_pembayaran ?? null) === 'lunas' || ($pendaftaran->status_pembayaran ?? null) === 'paid')
                                                <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25">
                                                    <i class="fa fa-check me-1"></i>Lunas
                                                </span>
                                            @else
                                                <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25">
                                                    <i class="fa fa-hourglass-half me-1"></i>Belum Lunas
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="alert alert-info border-0 mb-0">
                                    <div class="fw-bold mb-1"><i class="fa fa-lock me-2" aria-hidden="true"></i>Metode Pembayaran</div>
                                    <div class="small mb-0">Transfer bank (virtual account), e-wallet, kartu, atau gerai retail melalui Midtrans. Status pembayaran diperbarui otomatis setelah dana diterima.</div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-lg-5">
                            <div class="card" style="border:1px solid var(--simaksi-border); border-radius:16px;">
                                <div class="card-body">
                                    <div class="text-muted small mb-1">Total Pembayaran</div>
                                    <div class="fw-bold" style="font-size:1.9rem; color:var(--simaksi-primary);">
                                        Rp{{ number_format($pendaftaran->total_biaya ?? ($pendaftaran->rutePendakian->harga ?? 0), 0, ',', '.') }}
                                    </div>

                                    <div class="d-grid gap-2 mt-4">
                                        <button id="pay-button" class="btn btn-simaksi-primary text-white fw-bold">
                                            <i class="fa fa-credit-card me-2"></i>Bayar
                                        </button>
                                        <button type="button" class="btn btn-outline-primary fw-bold" onclick="window.location='{{ route('pendaftaran.index') }}'">
                                            <i class="fa fa-arrow-left me-2"></i>Kembali
                                        </button>
                                    </div>

                                    <div class="text-center mt-3 small text-muted">
                                        <i class="fa fa-shield-halved me-1" style="color:var(--simaksi-primary);"></i>
                                        Pembayaran aman dan terenkripsi
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ===================== Hidden values / placeholders for logic ===================== --}}
                </div>
            </div>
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

