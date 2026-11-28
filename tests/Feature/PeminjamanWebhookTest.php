<?php

namespace Tests\Feature;

use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PeminjamanWebhookTest extends TestCase
{
    use RefreshDatabase;

    private const URI = '/webhooks/peminjaman-status';

    private const SECRET = 'secret-palsu-khusus-tes';

    protected function setUp(): void
    {
        parent::setUp();
        config(['services.peminjaman_api.webhook_secret' => self::SECRET]);

        // Laravel skips CSRF checks while running unit tests. Force the real
        // check so the test proves the route is excluded from CSRF.
        $this->app->bind(ValidateCsrfToken::class, fn ($app) => new class($app, $app['encrypter']) extends ValidateCsrfToken {
            protected function runningUnitTests()
            {
                return false;
            }
        });
    }

    private function payload(): array
    {
        return [
            'peminjaman_id' => 'SIMAKSI_TIDAK_ADA',
            'status' => 'disetujui',
            'status_verifikasi' => 'terverifikasi',
        ];
    }

    public function test_request_without_signature_is_rejected_with_401(): void
    {
        $this->postJson(self::URI, $this->payload())->assertStatus(401);
    }

    public function test_valid_signature_for_unknown_peminjaman_returns_404(): void
    {
        $payload = $this->payload();
        $signature = hash_hmac('sha256', json_encode($payload), self::SECRET);

        $this->postJson(self::URI, $payload, ['X-Webhook-Signature' => $signature])
            ->assertStatus(404);
    }
}
