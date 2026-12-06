<?php

namespace Tests\Feature;

use App\Models\Gunung;
use App\Models\Pendaftaran;
use App\Models\RutePendakian;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class UserPagesTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Pendaftaran $pendaftaran;

    protected function setUp(): void
    {
        parent::setUp();
        Http::fake();

        $gunung = Gunung::create([
            'nama_gunung' => 'Gunung Uji',
            'lokasi' => 'Jawa Tengah',
            'ketinggian' => 3000,
            'deskripsi' => 'Gunung untuk pengujian tampilan.',
            'harga_simaksi' => 20000,
            'gambar' => 'GunungLawu.jpg',
        ]);
        $rute = RutePendakian::create([
            'gunung_id' => $gunung->id_gunung,
            'nama_rute' => 'Jalur Uji',
            'deskripsi' => 'Rute untuk pengujian.',
            'harga' => 25000,
        ]);
        $this->user = $this->makeUser('pendaki@example.test');
        $this->pendaftaran = Pendaftaran::create([
            'user_id' => $this->user->id,
            'rute_pendakian_id' => $rute->id_rute,
            'tanggal_pendakian' => now()->addWeek()->toDateString(),
            'tanggal_turun' => now()->addWeek()->addDays(2)->toDateString(),
            'jumlah_pendaki' => 2,
            'status' => 'pending',
            'status_pembayaran' => 'belum',
        ]);
    }

    private function makeUser(string $email): User
    {
        return User::create([
            'nama_lengkap' => 'Pendaki Uji',
            'email' => $email,
            'password' => bcrypt('rahasia123'),
            'role' => 'user',
        ]);
    }

    private function firstBodyRow(string $html): string
    {
        $tbody = substr($html, strpos($html, '<tbody>'));

        return substr($tbody, 0, strpos($tbody, '</tr>'));
    }

    public function test_dashboard_has_h1_and_stacked_history(): void
    {
        $html = $this->actingAs($this->user)->get('/dashboard')->assertOk()->getContent();

        $this->assertSame(1, substr_count($html, '<h1'));
        $this->assertMatchesRegularExpression('/<table class="[^"]*\btable-stack\b/', $html);
        $this->assertStringContainsString('data-label="Gunung"', $html);
        $this->assertStringContainsString('class="table-stack-actions"', $html);
        $this->assertStringNotContainsString('history-table', $html);
    }

    public function test_pendaftaran_index_table_stacks_on_phones(): void
    {
        $html = $this->actingAs($this->user)->get('/pendaftaran')->assertOk()->getContent();

        $this->assertMatchesRegularExpression('/<table class="[^"]*\btable-stack\b/', $html);
        $this->assertStringContainsString('data-label="Status"', $html);
        $this->assertStringContainsString('data-label="Aksi"', $html);
        $this->assertMatchesRegularExpression('/class="[^"]*\bpage-heading-actions\b/', $html);
        $this->assertSame(6, preg_match_all('/<th[\s>]/', $html));
        $this->assertSame(6, substr_count($this->firstBodyRow($html), 'data-label='));
    }

    public function test_pendaftaran_index_empty_state(): void
    {
        $other = $this->makeUser('kosong@example.test');

        $this->actingAs($other)->get('/pendaftaran')
            ->assertOk()
            ->assertSee('colspan="6"', false)
            ->assertSee('Belum ada data pendaftaran.');
    }

    public function test_pendaftaran_edit_labels_are_linked(): void
    {
        $html = $this->actingAs($this->user)
            ->get('/pendaftaran/'.$this->pendaftaran->id_pendaftaran.'/edit')
            ->assertOk()
            ->getContent();

        foreach (['detailGunung', 'detailRute', 'detailTanggalNaik', 'detailTanggalTurun', 'detailJumlah', 'detailUser'] as $id) {
            $this->assertStringContainsString('for="'.$id.'"', $html);
            $this->assertStringContainsString('id="'.$id.'"', $html);
        }
        $this->assertStringNotContainsString('<h5 class="fw-bold mb-3">', $html);
    }
}
