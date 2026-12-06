<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use App\Models\Gunung;
use App\Models\RutePendakian;
use App\Models\AnggotaPendakian;
use App\Http\Requests\PendaftaranRequest;
use App\Mail\PendaftaranBerhasil;
use App\Services\MidtransSnap;
use App\Services\PeminjamanApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Barryvdh\DomPDF\Facade\Pdf;

class PendaftaranController extends Controller
{
    protected $peminjamanApiService;

    public function __construct(PeminjamanApiService $peminjamanApiService)
    {
        $this->peminjamanApiService = $peminjamanApiService;
    }

    /**
     * Tampilkan semua pendaftaran user login
     */
    public function index()
    {
        // Jika user mempunyai flag is_admin = true, tampilkan semua pendaftaran untuk manajemen admin
        if (Auth::check() && (Auth::user()->is_admin ?? false)) {
            $pendaftarans = Pendaftaran::with(['rutePendakian.gunung', 'anggotaPendakian', 'user'])
                ->latest()
                ->get();
        } else {
            // Status pembayaran hanya berubah lewat notifikasi Midtrans (callback), tidak saat halaman dibuka.
            $pendaftarans = Pendaftaran::with(['rutePendakian.gunung', 'anggotaPendakian', 'user'])
                ->where('user_id', Auth::id())
                ->latest()
                ->get();
        }

        return view('pendaftaran.index', compact('pendaftarans'));
    }

    /**
     * Form tambah pendaftaran
     */
    public function create($gunung_id = null, $rute_id = null)
    {
        if ($gunung_id && $rute_id) {
            $gunung = Gunung::find($gunung_id);
            $rute = RutePendakian::find($rute_id);
            return view('pendaftaran.create', compact('gunung', 'rute'));
        }

        $gunungs = Gunung::all();
        return view('pendaftaran.create', compact('gunungs'));
    }

    /**
     * Simpan pendaftaran baru dengan integrasi peminjaman alat
     */
    public function store(PendaftaranRequest $request, MidtransSnap $snap)
    {
        // Pendaftaran dibayar saat itu juga: tanpa kunci Midtrans tidak ada yang disimpan.
        if (! $snap->isConfigured()) {
            Log::error('Midtrans keys are not configured; registration refused before saving anything.');

            return response()->json([
                'success' => false,
                'message' => 'Pembayaran online sedang tidak tersedia, jadi pendaftaran belum disimpan. Silakan coba lagi nanti atau hubungi admin.',
            ], 503);
        }

        $storedFiles = [];
        $stage = 'simpan';

        try {
            // Data sudah tervalidasi oleh PendaftaranRequest

            // 🔹 Ambil harga dari rute
            $rute = RutePendakian::findOrFail($request->rute_pendakian_id);
            $biaya_simaksi = (int) $rute->harga * (int) $request->jumlah_pendaki;

            // 🔹 Hitung biaya peminjaman alat jika ada
            $biaya_alat = 0;
            $peminjaman_id = null;
            if ($request->has('alat_peminjaman') && !empty($request->alat_peminjaman)) {
                // Buat peminjaman otomatis melalui webhook
                $peminjamanResponse = $this->createPeminjamanOtomatis($request);
                Log::info('Peminjaman response', ['response' => $peminjamanResponse]);
                if ($peminjamanResponse['success']) {
                    $peminjaman_id = $peminjamanResponse['peminjaman_id'];
                    $biaya_alat = $peminjamanResponse['total_biaya'];
                } else {
                    // Jika gagal buat peminjaman, lanjutkan tanpa alat
                    Log::warning('Gagal membuat peminjaman otomatis', [
                        'error' => $peminjamanResponse['message'],
                        'user_id' => $request->user_id ?? auth()->id(),
                        'alat_peminjaman' => $request->alat_peminjaman
                    ]);
                }
            }

            // 🔹 Total biaya keseluruhan
            $total_biaya = $biaya_simaksi + (int) $biaya_alat;

            // 🔹 Simpan file identitas utama
            $foto_identitas_path = null;
            if ($request->hasFile('foto_identitas')) {
                $foto_identitas_path = $request->file('foto_identitas')->store('identitas', 'public');
                $storedFiles[] = $foto_identitas_path;
            }

            // Pendaftaran, anggota, dan token Midtrans berhasil bersama atau batal bersama.
            DB::beginTransaction();

            // 🔹 Buat pendaftaran
            $pendaftaran = Pendaftaran::create([
                'user_id' => auth()->id(),
                'rute_pendakian_id' => $request->rute_pendakian_id,
                'tanggal_pendakian' => $request->tanggal_pendakian,
                'tanggal_turun' => $request->tanggal_turun,
                'jumlah_pendaki' => $request->jumlah_pendaki,
                'jenis_identitas' => $request->jenis_identitas,
                'no_identitas' => $request->no_identitas,
                'foto_identitas' => $foto_identitas_path,
                'status' => 'pending',
                'status_pembayaran' => 'belum',
                'total_biaya' => $total_biaya,
                'peminjaman_id' => $peminjaman_id,
                'biaya_alat' => $biaya_alat,
                'status_peminjaman' => $peminjaman_id ? 'menunggu' : null,
                'status_verifikasi_peminjaman' => $peminjaman_id ? 'belum_verifikasi' : null,
            ]);

            // 🔹 Simpan anggota pendakian jika ada
            if ($request->has('anggota') && is_array($request->anggota)) {
                foreach ($request->anggota as $anggotaData) {
                    $foto_anggota_path = null;
                    if (isset($anggotaData['foto_identitas']) && $anggotaData['foto_identitas']) {
                        $foto_anggota_path = $anggotaData['foto_identitas']->store('identitas_anggota', 'public');
                        $storedFiles[] = $foto_anggota_path;
                    }

                    AnggotaPendakian::create([
                        'pendaftaran_id' => $pendaftaran->id_pendaftaran,
                        'nama' => $anggotaData['nama'],
                        'jenis_kelamin' => $anggotaData['jenis_kelamin'],
                        'usia' => $anggotaData['usia'],
                        'no_telepon' => $anggotaData['no_telepon'],
                        'jenis_identitas' => $anggotaData['jenis_identitas'],
                        'no_identitas' => $anggotaData['no_identitas'],
                        'foto_identitas' => $foto_anggota_path,
                    ]);
                }
            }

            // 🔹 Buat transaksi Midtrans
            $stage = 'pembayaran';
            $snapToken = $snap->token($this->snapTransaction($pendaftaran, $rute->nama_rute, $biaya_simaksi, (int) $biaya_alat));

            DB::commit();

            return response()->json([
                'success' => true,
                'snap_token' => $snapToken,
                'total_biaya' => $total_biaya,
                'pendaftaran_id' => $pendaftaran->id_pendaftaran,
                'peminjaman_id' => $peminjaman_id,
            ]);

        } catch (\Throwable $e) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
            if ($storedFiles) {
                Storage::disk('public')->delete($storedFiles);
            }

            Log::error('Error creating pendaftaran ('.$stage.'): ' . $e->getMessage(), [
                'user_id' => auth()->id(),
                'request_data' => $request->except(['foto_identitas', 'anggota']),
            ]);

            return response()->json([
                'success' => false,
                'message' => $stage === 'pembayaran'
                    ? 'Transaksi pembayaran gagal dibuat, jadi pendaftaran belum disimpan. Silakan coba lagi beberapa saat lagi.'
                    : 'Pendaftaran gagal disimpan. Silakan periksa data Anda dan coba lagi.',
            ], $stage === 'pembayaran' ? 502 : 500);
        }
    }

    /**
     * Halaman bayar untuk pendaftaran milik user yang belum lunas (mis. popup pembayaran sempat ditutup).
     */
    public function bayar($id, MidtransSnap $snap)
    {
        $pendaftaran = $this->visibleRegistration($id);

        if (in_array($pendaftaran->status_pembayaran, ['lunas', 'paid'], true)) {
            return redirect()->route('pendaftaran.index')->with('info', 'Pendaftaran ini sudah lunas.');
        }

        if (! $snap->isConfigured()) {
            Log::error('Midtrans keys are not configured; pay page unavailable.');

            return redirect()->route('pendaftaran.index')
                ->with('error', 'Pembayaran online sedang tidak tersedia. Silakan coba lagi nanti atau hubungi admin.');
        }

        $biayaAlat = (int) ($pendaftaran->biaya_alat ?? 0);
        $biayaSimaksi = (int) $pendaftaran->total_biaya - $biayaAlat;

        try {
            $snapToken = $snap->token($this->snapTransaction(
                $pendaftaran, $pendaftaran->rutePendakian->nama_rute ?? 'Rute', $biayaSimaksi, $biayaAlat
            ));
        } catch (\Throwable $e) {
            Log::error('Midtrans token for pay page failed: '.$e->getMessage(), ['pendaftaran_id' => $pendaftaran->id_pendaftaran]);

            return redirect()->route('pendaftaran.index')
                ->with('error', 'Transaksi pembayaran gagal dibuat. Silakan coba lagi beberapa saat lagi.');
        }

        return view('pendaftaran.bayar', compact('pendaftaran', 'snapToken', 'biayaSimaksi', 'biayaAlat'));
    }

    /**
     * Transaksi Snap. order_id SIMAKSI-{id}-{waktu}: callback membaca id pendaftaran dari sini,
     * dan waktu membuat order_id baru setiap kali halaman bayar dibuka ulang.
     */
    private function snapTransaction(Pendaftaran $pendaftaran, string $namaRute, int $biayaSimaksi, int $biayaAlat): array
    {
        $user = $pendaftaran->user ?? auth()->user();

        $items = [[
            'id' => 'simaksi-' . $pendaftaran->id_pendaftaran,
            'price' => $biayaSimaksi,
            'quantity' => 1,
            'name' => mb_substr('Biaya SIMAKSI - ' . $namaRute, 0, 50),
        ]];
        if ($biayaAlat > 0) {
            $items[] = [
                'id' => 'alat-' . $pendaftaran->id_pendaftaran,
                'price' => $biayaAlat,
                'quantity' => 1,
                'name' => 'Biaya Peminjaman Alat Pendakian',
            ];
        }

        return [
            'transaction_details' => [
                'order_id' => 'SIMAKSI-' . $pendaftaran->id_pendaftaran . '-' . time(),
                'gross_amount' => $biayaSimaksi + $biayaAlat,
            ],
            'customer_details' => [
                'first_name' => $user->nama_lengkap ?? $user->name ?? 'Pendaki',
                'email' => $user->email,
            ],
            'item_details' => $items,
        ];
    }

    /**
     * Pendaftaran yang boleh dilihat user ini: miliknya sendiri, atau semua untuk admin.
     * Milik orang lain dijawab 404 agar id pendaftaran lain tidak bisa ditebak-tebak.
     */
    private function visibleRegistration($id): Pendaftaran
    {
        $pendaftaran = Pendaftaran::with(['rutePendakian.gunung', 'anggotaPendakian', 'user'])->findOrFail($id);

        $user = auth()->user();
        if ($user->role !== 'admin' && (int) $pendaftaran->user_id !== (int) $user->id) {
            abort(404);
        }

        return $pendaftaran;
    }

    /**
     * Buat peminjaman otomatis melalui API
     */
    private function createPeminjamanOtomatis(Request $request)
    {
        try {
            $alatPeminjaman = [];
            $totalBiayaAlat = 0;

            // Ambil data alat dari API untuk validasi dan perhitungan
            $alatResponse = Http::get(config('services.peminjaman_api.url') . '/alats');
            if (!$alatResponse->successful()) {
                return [
                    'success' => false,
                    'message' => 'Tidak dapat mengambil data alat dari sistem peminjaman'
                ];
            }

            $alats = $alatResponse->json();

            // Validasi dan hitung biaya alat yang dipilih
            foreach ($request->alat_peminjaman as $alatId => $jumlah) {
                if ($jumlah > 0) {
                    $alat = collect($alats)->firstWhere('id', (int)$alatId);
                    if (!$alat) {
                        continue; // Skip alat yang tidak ditemukan
                    }

                    if ($jumlah > $alat['stok']) {
                        return [
                            'success' => false,
                            'message' => "Stok alat {$alat['nama']} tidak mencukupi"
                        ];
                    }

                    $alatPeminjaman[] = [
                        'alat_id' => (int)$alatId,
                        'jumlah' => (int)$jumlah,
                        'harga' => $alat['harga']
                    ];

                    $totalBiayaAlat += $jumlah * $alat['harga'];
                }
            }

            if (empty($alatPeminjaman)) {
                return [
                    'success' => false,
                    'message' => 'Tidak ada alat yang dipilih'
                ];
            }

            // Buat peminjaman melalui API
            $peminjamanData = [
                'user_id' => auth()->id(),
                'items' => $alatPeminjaman
            ];

            $peminjamanResponse = $this->peminjamanApiService->createPeminjaman(auth()->id(), $alatPeminjaman);

            if ($peminjamanResponse['success']) {
                return [
                    'success' => true,
                    'peminjaman_id' => $peminjamanResponse['peminjaman_id'],
                    'total_biaya' => $totalBiayaAlat
                ];
            } else {
                return [
                    'success' => false,
                    'message' => $peminjamanResponse['message'] ?? 'Gagal membuat peminjaman'
                ];
            }

        } catch (\Exception $e) {
            Log::error('Error creating automatic peminjaman: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Terjadi kesalahan saat membuat peminjaman: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Cetak PDF pendaftaran
     */
    public function cetak($id)
    {
        $pendaftaran = $this->visibleRegistration($id);

        $pdf = Pdf::loadView('pendaftaran.pdf', compact('pendaftaran'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream('Formulir_SIMAKSI_' . $pendaftaran->id_pendaftaran . '.pdf');
    }

    /**
     * Hapus data pendaftaran
     */
    public function destroy($id)
    {
        $pendaftaran = Pendaftaran::findOrFail($id);

        // Hapus foto identitas jika ada (cek disk 'public')
        if ($pendaftaran->foto_identitas && Storage::disk('public')->exists($pendaftaran->foto_identitas)) {
            Storage::disk('public')->delete($pendaftaran->foto_identitas);
        }

        $pendaftaran->delete();

        return redirect()->route('pendaftaran.index')->with('success', 'Data pendaftaran berhasil dihapus.');
    }

    // Tambahkan method untuk edit (admin) agar menampilkan form perubahan
    public function edit($id)
    {
        $pendaftaran = $this->visibleRegistration($id);

        return view('pendaftaran.edit', compact('pendaftaran'));
    }

    // Tambahkan method update (admin) untuk menyimpan perubahan termasuk status
    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'nullable|in:Menunggu,Disetujui,Dibatalkan,Selesai',
            'status_pembayaran' => 'nullable|in:Lunas,Belum',
        ]);

        $pendaftaran = Pendaftaran::findOrFail($id);

        // Stored lowercase like the other writers (admin status form, Midtrans callback, webhook).
        $dirty = false;
        if ($request->filled('status') && $pendaftaran->status !== strtolower($request->status)) {
            $pendaftaran->status = strtolower($request->status);
            $dirty = true;
        }

        if ($request->filled('status_pembayaran') && $pendaftaran->status_pembayaran !== strtolower($request->status_pembayaran)) {
            $pendaftaran->status_pembayaran = strtolower($request->status_pembayaran);
            $dirty = true;
        }

        // Simpan jika ada perubahan
        if ($dirty) {
            $pendaftaran->save();
            return redirect()->back()->with('success', 'Perubahan pendaftaran berhasil disimpan.');
        }

        return redirect()->back()->with('info', 'Tidak ada perubahan yang disimpan.');
    }

    public function createWithParams($gunung_id, $rute_id)
    {
        $gunung = Gunung::findOrFail($gunung_id);
        $rute = RutePendakian::findOrFail($rute_id);

        // arahkan ke view form (misal pendaftaran.create)
        return view('pendaftaran.create', compact('gunung', 'rute'));
    }

    /**
     * Handle Midtrans callback
     */
    public function callback(Request $request)
    {
        try {
            MidtransSnap::configure();

            // Notification asks Midtrans for the order's real status, so a forged request cannot mark anything paid.
            $notif = new \Midtrans\Notification();

            $transaction = $notif->transaction_status;
            $type = $notif->payment_type;
            $order_id = $notif->order_id;
            $fraud = $notif->fraud_status;

            // Extract pendaftaran ID from order_id (format: SIMAKSI-{id}-{timestamp})
            $order_parts = explode('-', $order_id);
            if (count($order_parts) >= 2 && $order_parts[0] === 'SIMAKSI') {
                $pendaftaran_id = $order_parts[1];
            } else {
                Log::error('Invalid order_id format', ['order_id' => $order_id]);
                return response()->json(['status' => 'error'], 400);
            }

            $pendaftaran = Pendaftaran::find($pendaftaran_id);
            if (!$pendaftaran) {
                Log::error('Pendaftaran not found', ['pendaftaran_id' => $pendaftaran_id]);
                return response()->json(['status' => 'error'], 404);
            }

            if ($transaction == 'capture') {
                if ($type == 'credit_card') {
                    if ($fraud == 'challenge') {
                        $pendaftaran->status_pembayaran = 'belum';
                    } else {
                        $pendaftaran->status_pembayaran = 'lunas';
                    }
                }
            } elseif ($transaction == 'settlement') {
                $pendaftaran->status_pembayaran = 'lunas';
            } elseif ($transaction == 'pending') {
                $pendaftaran->status_pembayaran = 'belum';
            } elseif ($transaction == 'deny') {
                $pendaftaran->status_pembayaran = 'belum';
            } elseif ($transaction == 'expire') {
                $pendaftaran->status_pembayaran = 'belum';
            } elseif ($transaction == 'cancel') {
                $pendaftaran->status_pembayaran = 'belum';
            }

            $pendaftaran->save();

            Log::info('Midtrans callback processed', [
                'pendaftaran_id' => $pendaftaran_id,
                'transaction_status' => $transaction,
                'payment_type' => $type,
                'status_pembayaran' => $pendaftaran->status_pembayaran
            ]);

            return response()->json(['status' => 'success']);

        } catch (\Exception $e) {
            Log::error('Midtrans callback error: ' . $e->getMessage(), [
                'request_data' => $request->all()
            ]);
            return response()->json(['status' => 'error'], 500);
        }
    }
}
