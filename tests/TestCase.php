<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\ConfigurationUrlParser;
use Illuminate\Support\Env;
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

    /**
     * Run $callback with an environment variable temporarily set.
     *
     * Laravel's env repository is immutable and phpunit.xml forces some
     * variables into $_SERVER/$_ENV, so Env::getRepository()->set() cannot
     * override them. Swap the raw variables instead and always restore them.
     */
    protected function withEnv(string $name, string $value, callable $callback): mixed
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
