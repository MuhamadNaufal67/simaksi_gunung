<?php

namespace Tests\Unit;

use App\Support\IdentityPhoto;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class IdentityPhotoTest extends TestCase
{
    // 1x1 transparent PNG; avoids UploadedFile::fake()->image(), which needs GD.
    private const PNG_1X1 = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg==';

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    public function test_returns_data_uri_for_existing_file(): void
    {
        Storage::disk('public')->put($path = 'foto_identitas/ktp.png', base64_decode(self::PNG_1X1));

        $uri = IdentityPhoto::dataUri($path);

        $this->assertSame(
            'data:image/png;base64,'.base64_encode(Storage::disk('public')->get($path)),
            $uri
        );
    }

    public function test_returns_null_for_missing_file(): void
    {
        $this->assertNull(IdentityPhoto::dataUri('foto_identitas/tidak-ada.png'));
    }

    public function test_returns_null_for_empty_path(): void
    {
        $this->assertNull(IdentityPhoto::dataUri(null));
        $this->assertNull(IdentityPhoto::dataUri(''));
    }
}
