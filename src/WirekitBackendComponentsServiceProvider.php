<?php

declare(strict_types=1);

namespace Juaniquillo\WirekitBackendComponents;

use Illuminate\Support\ServiceProvider;

class WirekitBackendComponentsServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'wirekit-backend-components');
    }
}
