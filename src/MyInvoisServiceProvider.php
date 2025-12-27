<?php

namespace ZahidAramai\MyInvoisMiddleware;

use Illuminate\Support\ServiceProvider;

class MyInvoisServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Merge package config with application config
        $this->mergeConfigFrom(
            __DIR__ . '/../config/myinvois.php',
            'myinvois'
        );

        // Register the main client as a singleton
        $this->app->singleton(MyInvoisClient::class, function ($app) {
            return new MyInvoisClient(
                baseUrl: config('myinvois.base_url'),
                apiKey: config('myinvois.api_key'),
                timeout: config('myinvois.timeout', 30),
                connectTimeout: config('myinvois.connect_timeout', 10),
                verifySsl: config('myinvois.verify_ssl', true)
            );
        });

        // Register alias binding
        $this->app->alias(MyInvoisClient::class, 'myinvois');
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            // Publish config file
            $this->publishes([
                __DIR__ . '/../config/myinvois.php' => config_path('myinvois.php'),
            ], 'myinvois-config');
        }
    }

    /**
     * Get the services provided by the provider.
     *
     * @return array<int, string>
     */
    public function provides(): array
    {
        return [
            MyInvoisClient::class,
            'myinvois',
        ];
    }
}
