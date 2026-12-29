<?php

declare(strict_types=1);

namespace Juaniquillo\WirekitBackendComponents\Tests;

use Illuminate\Foundation\Application;
use Juaniquillo\WirekitBackendComponents\WirekitBackendComponentsServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    /**
     * @param  Application  $app
     * @return array<int, class-string>
     */
    protected function getPackageProviders($app): array
    {
        return [
            WirekitBackendComponentsServiceProvider::class,
        ];
    }
}
