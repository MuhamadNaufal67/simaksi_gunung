<?php

namespace Tests\Feature;

use Tests\TestCase;

class DatabaseConfigTest extends TestCase
{
    public function test_pgsql_direct_connection_exists(): void
    {
        $this->assertSame('pgsql', config('database.connections.pgsql_direct.driver'));
    }

    public function test_pgsql_direct_reads_direct_url_key(): void
    {
        $url = 'postgres://direct-host.invalid:5432/neondb';

        $connections = $this->withEnv('DB_DIRECT_URL', $url, function () {
            return (require base_path('config/database.php'))['connections'];
        });

        $this->assertArrayHasKey('url', $connections['pgsql_direct']);
        $this->assertSame($url, $connections['pgsql_direct']['url']);
        $this->assertNotSame($url, $connections['pgsql']['url']);
    }
}
