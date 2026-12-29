<?php

declare(strict_types=1);

use Juaniquillo\WirekitBackendComponents\WirekitBackendComponentsServiceProvider;

it('registers the service provider', function () {
    $provider = $this->app->getProvider(WirekitBackendComponentsServiceProvider::class);

    expect($provider)->toBeInstanceOf(WirekitBackendComponentsServiceProvider::class);
});

it('boots the service provider', function () {
    $loadedProviders = $this->app->getLoadedProviders();

    expect($loadedProviders[WirekitBackendComponentsServiceProvider::class] ?? false)->toBeTrue();
});
