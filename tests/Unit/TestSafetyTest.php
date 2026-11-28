<?php

namespace Tests\Unit;

use Tests\TestCase;

class TestSafetyTest extends TestCase
{
    public function test_default_connection_is_in_memory_sqlite(): void
    {
        $this->assertSame('sqlite', config('database.default'));
        $this->assertSame(':memory:', config('database.connections.sqlite.database'));
    }

    public function test_sqlite_connection_has_no_url(): void
    {
        $this->assertEmpty(config('database.connections.sqlite.url'));
    }
}
