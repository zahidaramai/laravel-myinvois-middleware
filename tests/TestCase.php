<?php

namespace ZahidAramai\MyInvoisMiddleware\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use ZahidAramai\MyInvoisMiddleware\MyInvoisServiceProvider;

abstract class TestCase extends Orchestra
{
    protected function setUp(): void
    {
        parent::setUp();
    }

    protected function getPackageProviders($app): array
    {
        return [
            MyInvoisServiceProvider::class,
        ];
    }

    protected function getPackageAliases($app): array
    {
        return [
            'MyInvois' => \ZahidAramai\MyInvoisMiddleware\Facades\MyInvois::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('myinvois.base_url', 'https://middleware.example.com');
        $app['config']->set('myinvois.api_key', 'test-api-key');
        $app['config']->set('myinvois.timeout', 30);
        $app['config']->set('myinvois.connect_timeout', 10);
        $app['config']->set('myinvois.verify_ssl', false);
    }
}
