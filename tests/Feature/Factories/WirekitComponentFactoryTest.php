<?php

declare(strict_types=1);

use Juaniquillo\BackendComponents\Themes\LocalThemeManager;
use Juaniquillo\WirekitBackendComponents\Factories\WirekitComponentFactory;
use Juaniquillo\WirekitBackendComponents\Factories\WirekitLocalThemeComponentFactory;
use Juaniquillo\WirekitBackendComponents\WirekitBackendComponent;
use Juaniquillo\WirekitBackendComponents\WirekitComponentEnum;

it('builds a component from the enum', function () {
    $component = WirekitComponentFactory::make(WirekitComponentEnum::BUTTON);

    expect($component)->toBeInstanceOf(WirekitBackendComponent::class)
        ->and($component->getName())->toBe('button');
});

it('resolves local themes with the local theme factory', function () {
    $component = WirekitLocalThemeComponentFactory::make(WirekitComponentEnum::BUTTON);

    expect($component)->toBeInstanceOf(WirekitBackendComponent::class)
        ->and($component->getThemeManager())->toBeInstanceOf(LocalThemeManager::class)
        ->and($component->getName())->toBe('button');
});

it('compiles themes from the app local theme path', function () {
    $component = WirekitLocalThemeComponentFactory::make(WirekitComponentEnum::BUTTON)
        ->setTheme('color', 'success');

    $component->getThemeManager()->setDefaultPath(__DIR__.'/../../fixtures/views/_themes/tailwind');

    expect($component->compileTheme())->toBe('text-violet-900');
});

it('renders a factory component to html', function () {
    $component = WirekitComponentFactory::make(WirekitComponentEnum::BUTTON)
        ->setContent('Click me');

    $this->blade('{{ $component }}', ['component' => $component])
        ->assertSee('<button', false)
        ->assertSee('data-wk-prose-skip', false)
        ->assertSee('Click me');
});
