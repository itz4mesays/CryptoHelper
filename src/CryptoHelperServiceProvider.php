<?php

namespace Oyedele\CryptoHelper;

use Illuminate\Support\ServiceProvider;

class CryptoHelperServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any package services.
     */
    public function boot(): void
    {
        // Publish config
        $this->publishes([
            __DIR__ . '/../config/crypto-helper.php' => config_path('crypto-helper.php'),
        ], 'config');
    }

    /**
     * Register services.
     */
    public function register(): void
    {
        // Merge config
        $this->mergeConfigFrom(
            __DIR__ . '/../config/crypto-helper.php',
            'crypto-helper'
        );
    }
}
