<?php

namespace Tests;

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use RuntimeException;

abstract class TestCase extends BaseTestCase
{
    public function createApplication(): Application
    {
        $app = parent::createApplication();

        // Check the resolved configuration before RefreshDatabase can run migrations.
        $config = $app['config'];
        $sqlite = $config->get('database.connections.sqlite', []);
        if (! $app->environment('testing')
            || $config->get('database.default') !== 'sqlite'
            || ($sqlite['driver'] ?? null) !== 'sqlite'
            || ($sqlite['database'] ?? null) !== ':memory:'
            || ! empty($sqlite['url'])
            || isset($sqlite['read']) || isset($sqlite['write'])) {
            throw new RuntimeException('Tests require in-memory SQLite. Clear cached configuration and check phpunit.xml.');
        }

        return $app;
    }
}
