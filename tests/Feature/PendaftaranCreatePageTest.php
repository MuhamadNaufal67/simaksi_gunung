<?php

namespace Tests\Feature;

use App\Models\Gunung;
use App\Models\RutePendakian;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PendaftaranCreatePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_form_renders_when_peminjaman_url_empty(): void
    {
        config(['services.peminjaman_api.url' => '']);
        Http::preventStrayRequests();

        $user = User::create([
            'nama_lengkap' => 'Pendaki Demo',
            'email' => 'pendaki.demo@example.test',
            'password' => 'sandi-tes-pengguna',
            'role' => 'user',
        ]);

        $this->actingAs($user)->get('/pendaftaran/create')->assertOk();
    }

    private function user(): User
    {
        return User::create([
            'nama_lengkap' => 'Pendaki Uji',
            'email' => 'pendaki.uji@example.test',
            'password' => 'sandi-tes-pengguna',
            'role' => 'user',
        ]);
    }

    private function createPage(): string
    {
        config(['services.peminjaman_api.url' => '']);
        Http::fake();

        return $this->actingAs($this->user())->get('/pendaftaran/create')->assertOk()->getContent();
    }

    /** Every hook the page scripts look up (getElementById / querySelector) must stay in the markup. */
    public function test_create_form_keeps_script_hooks(): void
    {
        $html = $this->createPage();

        $ids = [
            'formPendaftaran', 'gunung_id', 'rute_pendakian_id', 'harga', 'tanggal_pendakian', 'tanggal_turun',
            'jumlah_pendaki', 'jenis_identitas', 'anggotaContainer', 'anggotaList', 'alatContainer',
            'totalBiayaAlat', 'totalBiayaKeseluruhan', 'total_biaya', 'agreeDummy',
            'modalPembayaran', 'modalGunung', 'modalRute', 'modalTanggal', 'modalBiayaSimaksi',
            'modalBiayaAlatContainer', 'modalBiayaAlat', 'modalAlatDetail', 'modalTotal', 'btnBayarSekarang',
        ];
        foreach ($ids as $id) {
            $this->assertStringContainsString('id="'.$id.'"', $html, $id);
        }
        foreach (['gunung_id', 'rute_pendakian_id', 'no_identitas', '_token'] as $name) {
            $this->assertStringContainsString('name="'.$name.'"', $html, $name);
        }
        foreach (['name', 'phone', 'age', 'file'] as $rule) {
            $this->assertStringContainsString('data-validate="'.$rule.'"', $html, $rule);
        }
        $this->assertStringContainsString('<button type="submit"', $html);
    }

    public function test_create_with_params_keeps_price_hook(): void
    {
        config(['services.peminjaman_api.url' => '']);
        Http::fake();

        $gunung = Gunung::create([
            'nama_gunung' => 'Gunung Uji', 'lokasi' => 'Jawa Tengah', 'ketinggian' => 3000,
            'deskripsi' => 'Uji.', 'harga_simaksi' => 20000, 'gambar' => 'GunungLawu.jpg',
        ]);
        $rute = RutePendakian::create([
            'gunung_id' => $gunung->id_gunung, 'nama_rute' => 'Jalur Uji', 'deskripsi' => 'Uji.', 'harga' => 25000,
        ]);

        $this->actingAs($this->user())
            ->get('/pendaftaran/create/'.$gunung->id_gunung.'/'.$rute->id_rute)
            ->assertOk()
            ->assertSee('id="harga_raw"', false);
    }

    /**
     * The change listener is attached on DOMContentLoaded, which waits for snap.js and Bootstrap from CDNs.
     * A gunung chosen before that (or restored by the browser) fires no change we hear, so the page must
     * load routes for an already-chosen gunung right after attaching the listener.
     */
    public function test_routes_load_for_a_gunung_chosen_before_the_listener(): void
    {
        $this->assertMatchesRegularExpression(
            '/gunungSelect\.addEventListener\(\'change\'[\s\S]*?if \(gunungSelect\.value\) \{\s*loadRute\(gunungSelect\.value\);/',
            $this->createPage()
        );
    }

    /** jQuery is not loaded on this page: an unguarded $(...) throws "$ is not defined". */
    public function test_page_does_not_call_jquery_unguarded(): void
    {
        $this->assertStringNotContainsString('$(document)', $this->createPage());
    }

    public function test_form_sections_follow_the_order_a_climber_fills_them_in(): void
    {
        $html = $this->createPage();
        preg_match_all('#<h2 class="h6[^"]*"[^>]*>(.*?)</h2>#s', $html, $m);
        $titles = array_map(fn ($t) => trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($t)))), $m[1]);

        $this->assertSame(
            ['Tujuan & jadwal', 'Pendaki utama', 'Rombongan & biaya', 'Anggota rombongan', 'Sewa alat (opsional)', 'Ringkasan biaya', 'Persetujuan'],
            $titles
        );
    }

    public function test_identity_fields_have_real_labels(): void
    {
        $html = $this->createPage();

        foreach (['foto_identitas', 'no_identitas', 'jenis_kelamin', 'usia'] as $id) {
            $this->assertMatchesRegularExpression('#<label[^>]*for="'.$id.'"#', $html, $id);
            $this->assertMatchesRegularExpression('#<(input|select)[^>]*id="'.$id.'"#', $html, $id);
        }
    }

    public function test_equipment_outage_is_not_shown_as_an_error(): void
    {
        $html = $this->createPage();

        $this->assertStringNotContainsString('text-danger">Gagal memuat daftar alat', $html);
        $this->assertStringContainsString('tetap bisa mendaftar tanpa menyewa alat', $html);
    }
}
