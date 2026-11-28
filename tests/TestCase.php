<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\ConfigurationUrlParser;
use RuntimeException;

abstract class TestCase extends BaseTestCase
{
    /**
     * Boot the application, then refuse to continue unless the default
     * database connection is in-memory SQLite. This runs before any test
     * trait (e.g. RefreshDatabase), so a misconfigured environment can never
     * migrate or wipe a real database such as Neon.
     */
    public function createApplication()
    {
        $app = parent::createApplication();

        $default = $app['config']->get('database.default');
        $connection = (new ConfigurationUrlParser)->parseConfiguration(
            $app['config']->get("database.connections.{$default}", [])
        );

        if (($connection['driver'] ?? null) !== 'sqlite' || ($connection['database'] ?? null) !== ':memory:') {
            throw new RuntimeException('refusing to run tests against a non-memory database');
        }

        return $app;
    }
}
