<?php

namespace Tests\Feature;

use App\Models\Gunung;
use App\Models\RutePendakian;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Http::fake();
    }

    private function makeGunung(): Gunung
    {
        return Gunung::create([
            'nama_gunung' => 'Gunung Uji',
            'lokasi' => 'Jawa Tengah',
            'ketinggian' => 3000,
            'deskripsi' => 'Gunung untuk pengujian tampilan.',
            'harga_simaksi' => 20000,
            'gambar' => 'GunungLawu.jpg',
        ]);
    }

    public static function guestPages(): array
    {
        return [
            'panduan' => ['/panduan', 'page-heading-eyebrow'],
            'tentang' => ['/tentang', 'simaksi-hero'],
        ];
    }

    #[DataProvider('guestPages')]
    public function test_public_pages_have_single_h1_and_page_heading(string $url, string $marker): void
    {
        $html = $this->get($url)->assertOk()->getContent();

        $this->assertSame(1, substr_count($html, '<h1'));
        $this->assertMatchesRegularExpression('/class="[^"]*\b'.$marker.'\b/', $html);
        $this->assertStringNotContainsString('container py-4 py-md-5', $html);
    }

    public function test_panduan_steps_are_an_ordered_list(): void
    {
        $html = $this->get('/panduan')->getContent();
        $content = substr($html, strpos($html, 'id="main-content"'));
        $content = substr($content, 0, strpos($content, '</main>'));

        $this->assertStringContainsString('<ol', $content);
        $this->assertSame(5, substr_count($content, '<li'));
    }

    public function test_gunung_search_cards_are_lazy_and_lifted(): void
    {
        $this->makeGunung();

        $html = $this->get('/gunung/search?q=Uji')
            ->assertOk()
            ->assertSee('loading="lazy"', false)
            ->assertSee('for="gunungSearch"', false)
            ->assertSee('id="gunungSearch"', false)
            ->assertSee('data-search-input', false)
            ->getContent();

        $this->assertMatchesRegularExpression('/class="[^"]*\bcard-lift\b/', $html);
    }

    public function test_gunung_search_empty_state(): void
    {
        $html = $this->get('/gunung/search?q=zzz')->assertOk()->getContent();

        $this->assertMatchesRegularExpression('/class="[^"]*\bempty-state\b/', $html);
    }

    public function test_authed_public_pages_render(): void
    {
        $gunung = $this->makeGunung();
        RutePendakian::create([
            'gunung_id' => $gunung->id_gunung,
            'nama_rute' => 'Jalur Uji',
            'deskripsi' => 'Rute untuk pengujian.',
            'harga' => 25000,
        ]);
        $user = User::create([
            'nama_lengkap' => 'Pendaki Uji',
            'email' => 'pendaki@example.test',
            'password' => bcrypt('rahasia123'),
            'role' => 'user',
        ]);

        foreach (['/gunung', '/gunung/'.$gunung->id_gunung, '/rute_pendakian', '/rute-by-gunung/'.$gunung->id_gunung] as $url) {
            $html = $this->actingAs($user)->get($url)->assertOk()->getContent();

            $this->assertSame(1, substr_count($html, '<h1'), $url);
            $this->assertStringNotContainsString('container py-4 py-md-5', $html, $url);
        }
    }
}
