<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/**
 * The top bar stays uncluttered: five links, search behind an icon, and the account
 * actions (incl. Logout) in one user menu instead of separate buttons.
 */
class NavbarTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Http::fake();
        config(['services.peminjaman_api.url' => '']);
    }

    private function pendaki(): User
    {
        return User::create(['nama_lengkap' => 'Pendaki Navbar', 'email' => 'nav@example.test', 'password' => bcrypt('rahasia123'), 'role' => 'user']);
    }

    /** The markup of one desktop navbar region, cut at the next region. */
    private function region(string $html, string $class, string $until): string
    {
        $start = strpos($html, 'class="'.$class);
        $this->assertNotFalse($start, "no $class");
        $end = strpos($html, $until, $start);

        return substr($html, $start, $end - $start);
    }

    private function desktopLabels(string $html): array
    {
        preg_match_all('#<a href="[^"]*" class="nav-link[^"]*"[^>]*>(.*?)</a>#s', $this->region($html, 'navbar-menu-wrap', 'navbar-actions-wrap'), $m);

        return array_map(fn ($l) => trim(strip_tags($l)), $m[1]);
    }

    public function test_signed_in_bar_has_five_short_links(): void
    {
        $html = $this->actingAs($this->pendaki())->get('/dashboard')->assertOk()->getContent();

        $this->assertSame(['Home', 'Gunung', 'Rute', 'Pendaftaran', 'Panduan'], $this->desktopLabels($html));
    }

    public function test_guest_bar_keeps_the_about_link(): void
    {
        $html = $this->get('/panduan')->assertOk()->getContent();

        $this->assertSame(['Home', 'Gunung', 'Rute', 'Panduan', 'Tentang'], $this->desktopLabels($html));
    }

    public function test_logout_and_about_live_in_the_user_menu(): void
    {
        $html = $this->actingAs($this->pendaki())->get('/dashboard')->getContent();
        $actions = $this->region($html, 'navbar-actions-wrap', 'navbar-toggler-simaksi');

        $this->assertMatchesRegularExpression('#<button[^>]*class="[^"]*navbar-user-toggle[^"]*"[^>]*data-bs-toggle="dropdown"#s', $actions);
        $menu = substr($actions, strpos($actions, 'navbar-user-menu'));
        $this->assertStringContainsString('action="'.route('logout').'"', $menu);
        $this->assertStringContainsString('href="'.route('tentang').'"', $menu);
        $this->assertStringContainsString('href="'.route('pendaftaran.index').'"', $menu);
        $this->assertSame(1, substr_count($actions, 'action="'.route('logout').'"'));
    }

    public function test_desktop_search_opens_from_an_icon(): void
    {
        $html = $this->actingAs($this->pendaki())->get('/dashboard')->getContent();
        $actions = $this->region($html, 'navbar-actions-wrap', 'navbar-toggler-simaksi');

        $this->assertMatchesRegularExpression('#<button[^>]*data-bs-toggle="dropdown"[^>]*aria-label="Cari gunung"#s', $actions);
        $this->assertStringContainsString('name="q"', $actions);
        $this->assertStringNotContainsString('class="search-container', $actions);
    }
}
