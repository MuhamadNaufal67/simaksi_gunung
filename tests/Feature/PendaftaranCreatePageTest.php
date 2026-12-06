<?php

namespace Tests\Feature;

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

    private function createPage(): string
    {
        config(['services.peminjaman_api.url' => '']);
        Http::fake();

        $user = User::create([
            'nama_lengkap' => 'Pendaki Uji',
            'email' => 'pendaki.uji@example.test',
            'password' => 'sandi-tes-pengguna',
            'role' => 'user',
        ]);

        return $this->actingAs($user)->get('/pendaftaran/create')->assertOk()->getContent();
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
}
