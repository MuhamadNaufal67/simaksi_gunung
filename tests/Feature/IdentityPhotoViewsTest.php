<?php

namespace Tests\Feature;

use App\Models\Gunung;
use App\Models\Pendaftaran;
use App\Models\RutePendakian;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class IdentityPhotoViewsTest extends TestCase
{
    // 1x1 transparent PNG; avoids UploadedFile::fake()->image(), which needs GD.
    private const PNG_1X1 = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg==';

    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // A bucket-style URL, so a disk url() is distinguishable from asset('storage/...').
        Storage::fake('public', ['url' => 'https://bucket.example.test/simaksi-uploads']);
    }

    private function makePendaftaran(?string $fotoPath): Pendaftaran
    {
        $user = User::create([
            'nama_lengkap' => 'Pendaki Fiktif',
            'email' => 'pendaki@example.test',
            'password' => 'rahasia-tes',
            'role' => 'user',
        ]);

        $gunung = Gunung::create([
            'nama_gunung' => 'Gunung Contoh',
            'lokasi' => 'Jawa Barat',
            'ketinggian' => 2000,
        ]);

        $rute = RutePendakian::create([
            'gunung_id' => $gunung->id_gunung,
            'nama_rute' => 'Jalur Contoh',
        ]);

        return Pendaftaran::create([
            'user_id' => $user->id,
            'rute_pendakian_id' => $rute->id_rute,
            'tanggal_pendakian' => '2026-12-01',
            'tanggal_turun' => '2026-12-02',
            'jumlah_pendaki' => 1,
            'jenis_identitas' => 'KTP',
            'no_identitas' => '0000000000000000',
            'foto_identitas' => $fotoPath,
        ])->load(['user', 'rutePendakian.gunung', 'anggotaPendakian']);
    }

    private function makeAdmin(): User
    {
        return User::create([
            'nama_lengkap' => 'Admin Fiktif',
            'email' => 'admin@example.test',
            'password' => 'rahasia-tes',
            'role' => 'admin',
        ]);
    }

    public function test_pdf_view_embeds_data_uri_and_not_public_path(): void
    {
        Storage::disk('public')->put($path = 'foto_identitas/ktp.png', base64_decode(self::PNG_1X1));
        $pendaftaran = $this->makePendaftaran($path);

        $html = view('pendaftaran.pdf', compact('pendaftaran'))->render();

        $this->assertStringContainsString('data:image/', $html);
        $this->assertStringNotContainsString('storage/', $html);
    }

    public function test_pdf_view_renders_without_photo(): void
    {
        $pendaftaran = $this->makePendaftaran('foto_identitas/hilang.png');

        $html = view('pendaftaran.pdf', compact('pendaftaran'))->render();

        $this->assertStringContainsString('Foto Identitas', $html);
        $this->assertStringNotContainsString('storage/', $html);
    }

    public function test_admin_show_uses_disk_url(): void
    {
        Storage::disk('public')->put($path = 'foto_identitas/ktp.png', base64_decode(self::PNG_1X1));
        $pendaftaran = $this->makePendaftaran($path);

        $response = $this->actingAs($this->makeAdmin())
            ->get('/admin/pendaftaran/'.$pendaftaran->id_pendaftaran);

        $response->assertOk();
        $response->assertSee(Storage::disk('public')->url($path), false);
    }

    public function test_admin_show_renders_when_photo_missing(): void
    {
        $pendaftaran = $this->makePendaftaran('foto_identitas/hilang.png');

        $this->actingAs($this->makeAdmin())
            ->get('/admin/pendaftaran/'.$pendaftaran->id_pendaftaran)
            ->assertOk();
    }
}
