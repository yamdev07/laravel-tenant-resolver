<?php

namespace Yamdev07\TenantResolver\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use Yamdev07\TenantResolver\TenantResolverServiceProvider;

abstract class TestCase extends Orchestra
{
    /**
     * Get package providers.
     *
     * @param \Illuminate\Foundation\Application $app
     * @return array
     */
    protected function getPackageProviders($app): array
    {
        return [
            TenantResolverServiceProvider::class,
        ];
    }

    /**
     * Define environment setup.
     *
     * @param \Illuminate\Foundation\Application $app
     * @return void
     */
    protected function defineEnvironment($app): void
    {
        // Setup default environment variables for tests
        $app['config']->set('tenant.driver', 'header');
        $app['config']->set('tenant.header_name', 'X-Tenant-ID');
    }
}
