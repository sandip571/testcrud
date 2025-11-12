<?php

namespace Sandipmahto\TestCrud;

use Illuminate\Support\ServiceProvider;

class TestCrudServiceProvider extends ServiceProvider
{
    public function boot()
    {
        // Load routes
        $this->loadRoutesFrom(__DIR__.'/routes.php');

        // Load migrations
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');
    }

    public function register()
    {
        // Yahan future me bindings/config add kar sakte ho
    }
}
