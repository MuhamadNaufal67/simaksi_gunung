<?php

namespace Tests\Feature;

use Tests\TestCase;

class TrustProxiesTest extends TestCase
{
    public function test_https_forwarded_proto_generates_https_urls(): void
    {
        $this->get('/up', [
            'X-Forwarded-Proto' => 'https',
            'X-Forwarded-For' => '203.0.113.10',
        ])->assertOk();

        $this->assertSame('https', parse_url(url('/'), PHP_URL_SCHEME));
    }
}
