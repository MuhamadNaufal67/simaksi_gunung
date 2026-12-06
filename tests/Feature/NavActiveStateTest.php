<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * The navbar in layouts/main marks the current section with .active and
 * aria-current="page", once in the desktop bar and once in the mobile panel.
 */
class NavActiveStateTest extends TestCase
{
    use RefreshDatabase;

    private function pendaki(): User
    {
        return User::create([
            'nama_lengkap' => 'Pendaki Demo',
            'email' => 'pendaki.nav@example.test',
            'password' => 'sandi-tes-pengguna',
            'role' => 'user',
        ]);
    }

    /** Labels of the links that carry aria-current="page". */
    private function currentLabels(string $html): array
    {
        preg_match_all('/<a [^>]*aria-current="page"[^>]*>([^<]+)<\/a>/', $html, $m);

        return array_map('trim', $m[1]);
    }

    public function test_rute_is_current_on_rute_pendakian_index(): void
    {
        $html = $this->actingAs($this->pendaki())->get('/rute_pendakian')->assertOk()->getContent();

        $this->assertSame(['Rute', 'Rute'], $this->currentLabels($html));
    }

    public function test_home_is_current_on_user_dashboard(): void
    {
        $html = $this->actingAs($this->pendaki())->get('/dashboard')->assertOk()->getContent();

        $this->assertSame(['Home', 'Home'], $this->currentLabels($html));
    }

    public function test_gunung_is_current_on_gunung_search(): void
    {
        $html = $this->get('/gunung/search?q=merapi')->getContent();

        $this->assertSame(['Gunung', 'Gunung'], $this->currentLabels($html));
    }
}
