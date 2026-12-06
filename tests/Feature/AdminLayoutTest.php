<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/**
 * The admin shell (resources/views/admin/layouts/app.blade.php): skip link,
 * an off-canvas sidebar that keyboard and screen-reader users can rely on,
 * and the shared scripts that must stay byte-identical.
 */
class AdminLayoutTest extends TestCase
{
    use RefreshDatabase;

    /**
     * sha1 of the notify/alert block (recorded from HEAD c8f9510) and the validation/confirm block
     * (re-recorded after the multi-word name fix: typing no longer trims the space just typed).
     */
    private const LAYOUT_SCRIPT_HASHES = [
        '8a83ad7b82f2fb9f0dbf58c552b1af51909ecc6d',
        'a24d2e85ca81ec845402c2e71dc60a9e914e166d',
    ];

    private function adminDashboard(): string
    {
        Http::fake();
        $admin = User::create([
            'nama_lengkap' => 'Admin Uji',
            'email' => 'admin@example.test',
            'password' => bcrypt('rahasia123'),
            'role' => 'admin',
        ]);

        return $this->actingAs($admin)->get('/admin/dashboard')->assertOk()->getContent();
    }

    public function test_skip_link_targets_admin_content(): void
    {
        $html = $this->adminDashboard();

        $this->assertStringContainsString('class="skip-link" href="#admin-content"', $html);
        $this->assertStringContainsString('id="admin-content"', $html);
    }

    public function test_sidebar_toggle_announces_state(): void
    {
        $html = $this->adminDashboard();

        $this->assertMatchesRegularExpression('/id="sidebarToggleBtn"[^>]*aria-controls="adminSidebar"[^>]*aria-expanded="false"/', $html);
        $this->assertMatchesRegularExpression('/id="sidebarCloseBtn"[^>]*aria-label="Tutup menu"/', $html);
    }

    public function test_active_admin_link_is_current(): void
    {
        $html = $this->adminDashboard();

        $this->assertSame(1, substr_count($html, 'aria-current="page"'));
        $this->assertMatchesRegularExpression('/href="[^"]*\/admin\/dashboard"[^>]*aria-current="page"/', $html);
    }

    public function test_closed_sidebar_is_hidden_from_tab_order(): void
    {
        $html = $this->adminDashboard();

        $this->assertMatchesRegularExpression(
            '/@media \(max-width: 991\.98px\)\{[^@]*\.admin-sidebar\{[^}]*visibility:hidden/',
            $html
        );
    }

    public function test_phone_sidebar_fits_the_visible_viewport(): void
    {
        $html = $this->adminDashboard();

        // 100vh is taller than the visible area on iOS Safari; Logout would sit under the toolbar
        $this->assertMatchesRegularExpression(
            '/@media \(max-width: 991\.98px\)\{[^@]*\.admin-sidebar\{[^}]*height:100dvh;/',
            $html
        );
    }

    public function test_admin_scripts_unchanged_except_sidebar(): void
    {
        $source = file_get_contents(resource_path('views/admin/layouts/app.blade.php'));
        preg_match_all('#<script>(.*?)</script>#s', $source, $m);

        $hashes = [];
        foreach ($m[1] as $block) {
            if (! str_contains($block, 'Sidebar toggle')) {
                $hashes[] = sha1($block);
            }
        }

        $this->assertSame(self::LAYOUT_SCRIPT_HASHES, $hashes);
    }
}
