<?php

namespace Tests\Feature;

use Illuminate\Support\Env;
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

    /**
     * Laravel's env repository is immutable and phpunit.xml forces
     * UPLOAD_DRIVER into $_SERVER/$_ENV, so Env::getRepository()->set()
     * cannot override it. Swap the raw variables for the callback instead.
     */
    private function withEnv(string $name, string $value, callable $callback): mixed
    {
        $server = $_SERVER[$name] ?? null;
        $env = $_ENV[$name] ?? null;
        $putenv = getenv($name);

        $_SERVER[$name] = $_ENV[$name] = $value;
        putenv("{$name}={$value}");

        try {
            $this->assertSame($value, Env::get($name));

            return $callback();
        } finally {
            if ($server === null) { unset($_SERVER[$name]); } else { $_SERVER[$name] = $server; }
            if ($env === null) { unset($_ENV[$name]); } else { $_ENV[$name] = $env; }
            putenv($putenv === false ? $name : "{$name}={$putenv}");
        }
    }
}
