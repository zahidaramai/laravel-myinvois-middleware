<?php

namespace ZahidAramai\MyInvoisMiddleware\Tests\Feature;

use ZahidAramai\MyInvoisMiddleware\Facades\MyInvois;
use ZahidAramai\MyInvoisMiddleware\MyInvoisClient;
use ZahidAramai\MyInvoisMiddleware\Tests\TestCase;

class ServiceProviderTest extends TestCase
{
    public function test_client_is_bound_in_container(): void
    {
        $this->assertTrue($this->app->bound(MyInvoisClient::class));
    }

    public function test_client_is_singleton(): void
    {
        $instance1 = $this->app->make(MyInvoisClient::class);
        $instance2 = $this->app->make(MyInvoisClient::class);

        $this->assertSame($instance1, $instance2);
    }

    public function test_client_can_be_resolved_via_alias(): void
    {
        $client = $this->app->make('myinvois');

        $this->assertInstanceOf(MyInvoisClient::class, $client);
    }

    public function test_client_can_be_resolved_via_dependency_injection(): void
    {
        $client = $this->app->make(MyInvoisClient::class);

        $this->assertInstanceOf(MyInvoisClient::class, $client);
    }

    public function test_facade_resolves_to_client(): void
    {
        $httpClient = MyInvois::getHttpClient();

        $this->assertInstanceOf(\GuzzleHttp\Client::class, $httpClient);
    }

    public function test_config_is_merged(): void
    {
        $this->assertNotNull(config('myinvois'));
        $this->assertEquals('https://middleware.example.com', config('myinvois.base_url'));
        $this->assertEquals('test-api-key', config('myinvois.api_key'));
    }
}
