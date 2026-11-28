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
}
