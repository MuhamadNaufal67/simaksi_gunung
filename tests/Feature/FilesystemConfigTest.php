<?php

namespace Tests\Feature;

use Tests\TestCase;

class FilesystemConfigTest extends TestCase
{
    public function test_public_disk_defaults_to_local(): void
    {
        $this->assertSame('local', config('filesystems.disks.public.driver'));
    }

    public function test_public_disk_switches_to_s3_with_env(): void
    {
        $disk = $this->withEnv('UPLOAD_DRIVER', 's3', function () {
            return (require base_path('config/filesystems.php'))['disks']['public'];
        });

        $this->assertSame('s3', $disk['driver']);
        $this->assertTrue($disk['use_path_style_endpoint']);
        $this->assertSame('private', $disk['visibility']);
        $this->assertSame('when_required', $disk['request_checksum_calculation']);
        $this->assertSame('when_required', $disk['response_checksum_validation']);
    }

    public function test_timezone_defaults_to_jakarta(): void
    {
        $this->assertSame('Asia/Jakarta', config('app.timezone'));
    }
}
