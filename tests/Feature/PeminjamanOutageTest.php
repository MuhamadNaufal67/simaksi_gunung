<?php

namespace Tests\Feature;

use App\Services\PeminjamanApiService;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PeminjamanOutageTest extends TestCase
{
    public function test_equipment_fetch_returns_empty_when_unreachable(): void
    {
        config(['services.peminjaman_api.url' => 'https://peminjaman.invalid/api']);
        Http::preventStrayRequests();
        Http::fake(function () {
            throw new ConnectionException('unreachable');
        });

        $alats = (new PeminjamanApiService)->getAvailableAlats();

        $this->assertSame([], $alats);
    }
}
