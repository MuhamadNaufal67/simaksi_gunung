<?php

namespace Tests\Feature;

use App\Models\Gunung;
use App\Models\Pendaftaran;
use App\Models\RutePendakian;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\MessageBag;
use Illuminate\Support\ViewErrorBag;
use Tests\TestCase;

/**
 * Admin forms (gunung / rute create + edit) and the pendaftaran detail page.
 */
class AdminFormsTest extends TestCase
{
    use RefreshDatabase;

    private const GUNUNG_FIELDS = ['nama_gunung', 'lokasi', 'latitude', 'longitude', 'ketinggian', 'harga_simaksi', 'deskripsi', 'gambar'];

    private const RUTE_FIELDS = ['gunung_id', 'nama_rute', 'deskripsi', 'harga'];

    private User $admin;

    private Gunung $gunung;

    private RutePendakian $rute;

    private Pendaftaran $pendaftaran;

    protected function setUp(): void
    {
        parent::setUp();
        Http::fake();

        $this->gunung = Gunung::create([
            'nama_gunung' => 'Gunung Uji',
            'lokasi' => 'Jawa Tengah',
            'ketinggian' => 3000,
            'deskripsi' => 'Gunung untuk pengujian tampilan.',
            'harga_simaksi' => 20000,
            'gambar' => 'GunungLawu.jpg',
        ]);
        $this->rute = RutePendakian::create([
            'gunung_id' => $this->gunung->id_gunung,
            'nama_rute' => 'Jalur Uji',
            'deskripsi' => 'Rute untuk pengujian.',
            'harga' => 25000,
        ]);
        $this->admin = User::create([
            'nama_lengkap' => 'Admin Uji',
            'email' => 'admin@example.test',
            'password' => bcrypt('rahasia123'),
            'role' => 'admin',
        ]);
        $pendaki = User::create([
            'nama_lengkap' => 'Pendaki Uji',
            'email' => 'pendaki@example.test',
            'password' => bcrypt('rahasia123'),
            'role' => 'user',
        ]);
        $this->pendaftaran = Pendaftaran::create([
            'user_id' => $pendaki->id,
            'rute_pendakian_id' => $this->rute->id_rute,
            'tanggal_pendakian' => now()->addWeek()->toDateString(),
            'tanggal_turun' => now()->addWeek()->addDays(2)->toDateString(),
            'jumlah_pendaki' => 2,
            'status' => 'menunggu',
            'status_pembayaran' => 'belum',
        ]);
    }

    private function page(string $url): string
    {
        return $this->actingAs($this->admin)->get($url)->assertOk()->getContent();
    }

    /** Errors the way a failed validate() leaves them: in the session, read by ShareErrorsFromSession. */
    private function errorBag(array $messages): ViewErrorBag
    {
        return (new ViewErrorBag)->put('default', new MessageBag($messages));
    }

    public function test_admin_forms_use_two_column_grid(): void
    {
        $forms = [
            '/admin/gunung/create' => self::GUNUNG_FIELDS,
            "/admin/gunung/{$this->gunung->id_gunung}/edit" => self::GUNUNG_FIELDS,
            '/admin/rute-pendakian/create' => self::RUTE_FIELDS,
            "/admin/rute-pendakian/{$this->rute->id_rute}/edit" => self::RUTE_FIELDS,
        ];

        foreach ($forms as $url => $fields) {
            $html = $this->page($url);

            $this->assertSame(1, preg_match_all('/<h1[\s>]/', $html), "$url: one h1");
            $this->assertMatchesRegularExpression('/class="[^"]*\bpage-heading-actions\b/', $html, $url);
            $this->assertStringContainsString('class="row g-3"', $html, $url);
            $this->assertGreaterThanOrEqual(2, preg_match_all('/class="col-md-6"/', $html), "$url: paired fields");
            foreach ($fields as $name) {
                $this->assertStringContainsString('name="'.$name.'"', $html, "$url keeps $name");
            }
        }
    }

    public function test_admin_form_errors_mark_the_field(): void
    {
        $html = $this->actingAs($this->admin)
            ->withSession(['errors' => $this->errorBag(['nama_gunung' => 'Nama wajib'])])
            ->get('/admin/gunung/create')
            ->getContent();

        $this->assertMatchesRegularExpression('/id="nama_gunung" class="[^"]*\bis-invalid\b/', $html);
        $this->assertStringContainsString('aria-describedby="nama_gunung-error"', $html);
        $this->assertMatchesRegularExpression('/id="nama_gunung-error"[^>]*>Nama wajib</', $html);
    }

    public function test_admin_edit_form_shows_server_errors_too(): void
    {
        $html = $this->actingAs($this->admin)
            ->withSession(['errors' => $this->errorBag(['harga' => 'Harga wajib'])])
            ->get("/admin/rute-pendakian/{$this->rute->id_rute}/edit")
            ->getContent();

        $this->assertMatchesRegularExpression('/id="harga-error"[^>]*>Harga wajib</', $html);
    }

    public function test_coordinates_keep_a_keyboard_with_minus(): void
    {
        // iOS decimal keypad has no minus key; Indonesian latitudes are negative
        foreach (['/admin/gunung/create', "/admin/gunung/{$this->gunung->id_gunung}/edit"] as $url) {
            $html = $this->page($url);
            foreach (['latitude', 'longitude'] as $name) {
                preg_match('#<input[^>]*name="'.$name.'"[^>]*>#', $html, $m);
                $this->assertStringNotContainsString('inputmode="decimal"', $m[0], "$url $name");
            }
        }
    }

    public function test_detail_action_card_can_stick(): void
    {
        $html = $this->page("/admin/pendaftaran/{$this->pendaftaran->id_pendaftaran}");

        // a sticky card only moves if its column is taller than itself: the row must stretch its columns
        $this->assertMatchesRegularExpression('/<div class="row g-4">\s*<div class="col-12 col-lg-8">/', $html);
    }

    public function test_admin_pendaftaran_show_uses_definition_list(): void
    {
        $html = $this->page("/admin/pendaftaran/{$this->pendaftaran->id_pendaftaran}");

        $this->assertSame(1, preg_match_all('/<h1[\s>]/', $html));
        $this->assertStringContainsString('<dl class="simaksi-dl"', $html);
        $this->assertStringContainsString('id="status"', $html);
        $this->assertStringContainsString('name="status"', $html);
        $this->assertStringNotContainsString('container-fluid', $html);
    }
}
