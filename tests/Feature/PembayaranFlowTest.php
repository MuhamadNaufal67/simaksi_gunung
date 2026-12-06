<?php

namespace Tests\Feature;

use App\Models\Gunung;
use App\Models\Pendaftaran;
use App\Models\RutePendakian;
use App\Models\User;
use App\Services\MidtransSnap;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\TestCase;

/**
 * Registration + payment: a registration is only kept when Midtrans hands out a payment token,
 * unpaid registrations can be paid later, Midtrans can reach its callback, and only admins can
 * change a registration's status.
 */
class PembayaranFlowTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;

    private User $other;

    private User $admin;

    private RutePendakian $rute;

    private Pendaftaran $unpaid;

    /** Transactions the fake Snap was asked for. */
    private array $snapCalls = [];

    protected function setUp(): void
    {
        parent::setUp();
        Http::fake();
        Storage::fake('public');
        config(['services.peminjaman_api.url' => '']);

        $gunung = Gunung::create([
            'nama_gunung' => 'Gunung Kerinci', 'lokasi' => 'Jambi', 'ketinggian' => 3805,
            'deskripsi' => 'Uji.', 'harga_simaksi' => 20000, 'gambar' => 'Gunung_Kerinci.png',
        ]);
        $this->rute = RutePendakian::create([
            'gunung_id' => $gunung->id_gunung, 'nama_rute' => 'Kersik Tuo', 'deskripsi' => 'Uji.', 'harga' => 25000,
        ]);
        $this->owner = User::create(['nama_lengkap' => 'Pendaki Pemilik', 'email' => 'pemilik@example.test', 'password' => bcrypt('rahasia123'), 'role' => 'user']);
        $this->other = User::create(['nama_lengkap' => 'Pendaki Lain', 'email' => 'lain@example.test', 'password' => bcrypt('rahasia123'), 'role' => 'user']);
        $this->admin = User::create(['nama_lengkap' => 'Admin Uji', 'email' => 'admin@example.test', 'password' => bcrypt('rahasia123'), 'role' => 'admin']);

        $this->unpaid = Pendaftaran::create([
            'user_id' => $this->owner->id, 'rute_pendakian_id' => $this->rute->id_rute,
            'tanggal_pendakian' => now()->addWeek()->toDateString(), 'jumlah_pendaki' => 2,
            'jenis_identitas' => 'KTP', 'no_identitas' => '3201000000000001',
            'status' => 'pending', 'status_pembayaran' => 'belum', 'total_biaya' => 50000,
        ]);
    }

    private function useSnap(?string $token, ?string $failure = null, bool $configured = true): void
    {
        $test = $this;
        $this->app->instance(MidtransSnap::class, new class($test, $token, $failure, $configured) extends MidtransSnap
        {
            public function __construct(private $test, private ?string $token, private ?string $failure, private bool $configured) {}

            public function isConfigured(): bool
            {
                return $this->configured;
            }

            public function token(array $transaction): string
            {
                $this->test->recordSnapCall($transaction);
                if ($this->failure) {
                    throw new RuntimeException($this->failure);
                }

                return $this->token;
            }
        });
    }

    public function recordSnapCall(array $transaction): void
    {
        $this->snapCalls[] = $transaction;
    }

    private function registration(array $overrides = []): array
    {
        $photo = tempnam(sys_get_temp_dir(), 'ktp');
        copy(public_path('images/gunung/GunungPrau.jpg'), $photo);

        return array_merge([
            'rute_pendakian_id' => $this->rute->id_rute,
            'tanggal_pendakian' => now()->addDays(3)->toDateString(),
            'tanggal_turun' => now()->addDays(4)->toDateString(),
            'jumlah_pendaki' => 1,
            'jenis_identitas' => 'KTP',
            'no_identitas' => '3201000000000099',
            'foto_identitas' => new UploadedFile($photo, 'ktp.jpg', 'image/jpeg', null, true),
            'jenis_kelamin' => 'Laki-laki',
            'usia' => 25,
        ], $overrides);
    }

    private function submit(array $overrides = [])
    {
        return $this->actingAs($this->owner)->post('/pendaftaran', $this->registration($overrides), ['Accept' => 'application/json']);
    }

    // ---------- saving a registration ----------

    public function test_without_midtrans_keys_nothing_is_saved_and_the_user_gets_a_plain_message(): void
    {
        $this->useSnap(null, configured: false);
        $before = Pendaftaran::count();

        $response = $this->submit();

        $response->assertStatus(503)->assertJson(['success' => false]);
        $this->assertStringNotContainsString('ServerKey', $response->json('message'));
        $this->assertSame($before, Pendaftaran::count());
        $this->assertSame([], Storage::disk('public')->allFiles());
        $this->assertSame([], $this->snapCalls);
    }

    public function test_when_midtrans_refuses_the_registration_and_its_photo_are_rolled_back(): void
    {
        $this->useSnap(null, 'Access denied due to unauthorized transaction');
        $before = Pendaftaran::count();

        $response = $this->submit();

        $response->assertStatus(502)->assertJson(['success' => false]);
        $this->assertStringNotContainsString('unauthorized', $response->json('message'));
        $this->assertSame($before, Pendaftaran::count());
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_a_successful_registration_returns_the_snap_token_with_the_climbers_name(): void
    {
        $this->useSnap('snap-token-123');

        $response = $this->submit();

        $response->assertOk()->assertJson(['success' => true, 'snap_token' => 'snap-token-123']);
        $saved = Pendaftaran::where('no_identitas', '3201000000000099')->firstOrFail();
        $this->assertSame('belum', $saved->status_pembayaran);
        $this->assertSame('Pendaki Pemilik', $this->snapCalls[0]['customer_details']['first_name']);
        $this->assertSame(25000, $this->snapCalls[0]['transaction_details']['gross_amount']);
    }

    // ---------- paying later ----------

    public function test_owner_can_open_the_pay_page_of_an_unpaid_registration(): void
    {
        $this->useSnap('snap-token-later');

        $this->actingAs($this->owner)->get('/bayar/'.$this->unpaid->id_pendaftaran)
            ->assertOk()
            ->assertSee('snap-token-later', false);
        $this->assertStringStartsWith('SIMAKSI-'.$this->unpaid->id_pendaftaran.'-', $this->snapCalls[0]['transaction_details']['order_id']);
    }

    public function test_pay_page_itemises_the_bill_and_the_trip(): void
    {
        $this->useSnap('snap-token-later');
        $this->unpaid->update(['biaya_alat' => 10000, 'tanggal_pendakian' => '2026-12-13', 'tanggal_turun' => '2026-12-15']);

        $html = $this->actingAs($this->owner)->get('/bayar/'.$this->unpaid->id_pendaftaran)->assertOk()->getContent();

        $this->assertStringContainsString('Rp 40.000', $html);   // SIMAKSI part
        $this->assertStringContainsString('Rp 10.000', $html);   // equipment part
        $this->assertStringContainsString('Rp 50.000', $html);   // total
        $this->assertStringContainsString('13–15 Des 2026', $html);
        $this->assertStringContainsString('Jalur Kersik Tuo', $html);
        $this->assertStringNotContainsString('💳', $html);
        $this->assertSame(1, substr_count($html, '>Kembali'));
    }

    public function test_pay_page_of_someone_elses_registration_is_not_found(): void
    {
        $this->useSnap('snap-token-later');

        $this->actingAs($this->other)->get('/bayar/'.$this->unpaid->id_pendaftaran)->assertNotFound();
        $this->assertSame([], $this->snapCalls);
    }

    public function test_pay_page_of_a_paid_registration_goes_back_to_the_list(): void
    {
        $this->useSnap('snap-token-later');
        $this->unpaid->update(['status_pembayaran' => 'lunas']);

        $this->actingAs($this->owner)->get('/bayar/'.$this->unpaid->id_pendaftaran)
            ->assertRedirect(route('pendaftaran.index'));
        $this->assertSame([], $this->snapCalls);
    }

    public function test_pay_page_without_midtrans_keys_goes_back_with_a_message(): void
    {
        $this->useSnap(null, configured: false);

        $this->actingAs($this->owner)->get('/bayar/'.$this->unpaid->id_pendaftaran)
            ->assertRedirect(route('pendaftaran.index'))
            ->assertSessionHas('error');
    }

    /** Only a Midtrans notification may mark a registration paid; opening the list must not. */
    public function test_opening_the_list_does_not_mark_unpaid_registrations_paid(): void
    {
        $this->actingAs($this->owner)->get('/pendaftaran')->assertOk();

        $this->assertSame('belum', $this->unpaid->fresh()->status_pembayaran);
    }

    public function test_registration_list_offers_to_pay_an_unpaid_registration(): void
    {
        $this->actingAs($this->owner)->get('/pendaftaran')
            ->assertOk()
            ->assertSee(route('pendaftaran.bayar', $this->unpaid->id_pendaftaran), false);
    }

    public function test_registration_list_has_no_redundant_climber_column_and_indonesian_dates(): void
    {
        $this->unpaid->update(['tanggal_pendakian' => '2026-12-13', 'tanggal_turun' => '2026-12-15']);

        $html = $this->actingAs($this->owner)->get('/pendaftaran')->assertOk()->getContent();
        preg_match('#<thead>(.*?)</thead>#s', $html, $head);
        $labels = array_map(fn ($l) => trim(html_entity_decode(strip_tags($l))), preg_split('#</th>#', $head[1], -1, PREG_SPLIT_NO_EMPTY));

        $this->assertSame(['#', 'Gunung & rute', 'Jadwal', 'Status', 'Pembayaran', 'Aksi'], array_values(array_filter($labels)));
        $this->assertStringContainsString('13–15 Des 2026', $html);
    }

    // ---------- Midtrans callback ----------

    public function test_midtrans_callback_does_not_require_a_login(): void
    {
        $response = $this->postJson('/midtrans/callback', ['order_id' => 'SIMAKSI-1-1']);

        $this->assertNotSame(302, $response->getStatusCode());
        $this->assertNotSame(401, $response->getStatusCode());
    }

    public function test_midtrans_callback_is_exempt_from_csrf(): void
    {
        $neverVerify = (new \ReflectionProperty(ValidateCsrfToken::class, 'neverVerify'))->getValue();

        $this->assertContains('midtrans/callback', $neverVerify);
    }

    // ---------- who may change a registration ----------

    public function test_a_climber_cannot_mark_their_own_registration_paid(): void
    {
        $this->actingAs($this->owner)
            ->put('/pendaftaran/'.$this->unpaid->id_pendaftaran, ['status' => 'Disetujui', 'status_pembayaran' => 'Lunas']);

        $this->assertSame('belum', $this->unpaid->fresh()->status_pembayaran);
        $this->assertSame('pending', $this->unpaid->fresh()->status);
    }

    public function test_a_climber_cannot_delete_a_registration(): void
    {
        $this->actingAs($this->other)->delete('/pendaftaran/'.$this->unpaid->id_pendaftaran);

        $this->assertNotNull($this->unpaid->fresh());
    }

    public function test_detail_and_pdf_of_someone_elses_registration_are_not_found(): void
    {
        $this->actingAs($this->other)->get('/pendaftaran/'.$this->unpaid->id_pendaftaran.'/edit')->assertNotFound();
        $this->actingAs($this->other)->get('/pendaftaran/'.$this->unpaid->id_pendaftaran.'/cetak')->assertNotFound();
    }

    public function test_owner_can_still_open_their_registration_detail(): void
    {
        $this->actingAs($this->owner)->get('/pendaftaran/'.$this->unpaid->id_pendaftaran.'/edit')->assertOk();
    }

    public function test_admin_can_still_change_the_status(): void
    {
        $this->actingAs($this->admin)
            ->put('/admin/pendaftaran/'.$this->unpaid->id_pendaftaran, ['status' => 'Disetujui'])
            ->assertRedirect();

        // stored lowercase, like every other status writer, so the climber's list and PDF recognise it
        $this->assertSame('disetujui', $this->unpaid->fresh()->status);
    }

    public function test_admin_marking_paid_is_stored_like_midtrans_does(): void
    {
        $this->actingAs($this->admin)
            ->put('/admin/pendaftaran/'.$this->unpaid->id_pendaftaran, ['status_pembayaran' => 'Lunas']);

        $this->assertSame('lunas', $this->unpaid->fresh()->status_pembayaran);
    }

    // ---------- dashboard ----------

    /** The step a climber is on, read from the dashboard's progress stepper. */
    private function currentStep(): string
    {
        $html = $this->actingAs($this->owner)->get('/dashboard')->assertOk()->getContent();
        $this->assertSame(1, preg_match('#<div class="progress-step[^"]*\bis-current\b[^"]*">(.*?)</div>\s*</div>#s', $html, $m), 'no current step');
        preg_match('#<div class="step-label">(.*?)</div>#s', $m[1].'</div>', $label);

        return trim(strip_tags($label[1]));
    }

    public function test_unpaid_registration_is_waiting_for_payment_not_approval(): void
    {
        $this->assertSame('Pembayaran', $this->currentStep());
    }

    public function test_paid_registration_waits_for_admin_verification(): void
    {
        $this->unpaid->update(['status_pembayaran' => 'lunas']);

        $this->assertSame('Verifikasi Admin', $this->currentStep());
    }

    public function test_dashboard_shows_each_mountains_own_photo(): void
    {
        $html = $this->actingAs($this->owner)->get('/dashboard')->assertOk()->getContent();

        $this->assertMatchesRegularExpression('#<img class="thumb" src="[^"]*images/gunung/[^"]*kerinci[^"]*"#i', $html);
        $this->assertStringNotContainsString('images/background.jpg', $html);
    }
}
