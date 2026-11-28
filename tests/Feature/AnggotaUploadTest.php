<?php

namespace Tests\Feature;

use App\Http\Controllers\AnggotaPendakianController;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AnggotaUploadTest extends TestCase
{
    use RefreshDatabase;

    private const URI = '/_test/anggota-pendakian';

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');

        // routes/web.php registers no route for AnggotaPendakianController,
        // so mount store() on a test-only route to exercise its validation.
        Route::middleware('web')->post(self::URI, [AnggotaPendakianController::class, 'store']);
    }

    private function payload(UploadedFile $foto): array
    {
        return [
            'pendaftaran_id' => 999,
            'nama' => 'Anggota Fiktif',
            'jenis_kelamin' => 'Laki-laki',
            'usia' => 25,
            'no_telepon' => '080000000000',
            'foto_identitas' => $foto,
        ];
    }

    public function test_oversized_or_non_image_photo_is_rejected(): void
    {
        $user = User::create([
            'nama_lengkap' => 'Pendaki Fiktif',
            'email' => 'pendaki@example.test',
            'password' => 'rahasia-tes',
            'role' => 'user',
        ]);

        $this->actingAs($user)
            ->from('/form')
            ->post(self::URI, $this->payload(UploadedFile::fake()->create('big.png', 5000, 'image/png')))
            ->assertSessionHasErrors('foto_identitas');

        $this->actingAs($user)
            ->from('/form')
            ->post(self::URI, $this->payload(UploadedFile::fake()->create('catatan.txt', 1, 'text/plain')))
            ->assertSessionHasErrors('foto_identitas');

        $this->assertSame([], Storage::disk('public')->allFiles());
    }
}
