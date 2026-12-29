<?php

declare(strict_types=1);

namespace Juaniquillo\WirekitBackendComponents\Tests;

use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ViewErrorBag;
use Juaniquillo\BackendComponents\BackendComponentsServiceProvider;
use Juaniquillo\WirekitBackendComponents\WirekitBackendComponentsServiceProvider;
use Livewire\LivewireServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;
use Pushery\WireKit\WireKitServiceProvider;

abstract class TestCase extends Orchestra
{
    protected function setUp(): void
    {
        parent::setUp();

        View::share('errors', new ViewErrorBag);
    }

    /**
     * @param  Application  $app
     * @return array<int, class-string>
     */
    protected function getPackageProviders($app): array
    {
        return [
            LivewireServiceProvider::class,
            WireKitServiceProvider::class,
            BackendComponentsServiceProvider::class,
            WirekitBackendComponentsServiceProvider::class,
        ];
    }
}
