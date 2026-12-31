<?php

declare(strict_types=1);

use Juaniquillo\WirekitBackendComponents\Utils\WirekitIconUtil;
use Juaniquillo\WirekitBackendComponents\WirekitBackendComponent;
use Juaniquillo\WirekitBackendComponents\WirekitIconEnum;

it('builds an icon component from a string alias', function () {
    $component = WirekitIconUtil::make('check');

    expect($component)->toBeInstanceOf(WirekitBackendComponent::class)
        ->and($component->getName())->toBe('icon')
        ->and($component->getAttribute('name'))->toBe('check')
        ->and($component->getAttribute('size'))->toBeNull();
});

it('builds an icon component from an enum case', function () {
    $component = WirekitIconUtil::make(WirekitIconEnum::CHEVRON_DOWN);

    expect($component->getAttribute('name'))->toBe('chevron-down');
});

it('sets the size only when one is given', function () {
    $component = WirekitIconUtil::make('check', size: 'lg');

    expect($component->getAttribute('name'))->toBe('check')
        ->and($component->getAttribute('size'))->toBe('lg');
});

it('renders the icon to html', function () {
    $component = WirekitIconUtil::make(WirekitIconEnum::CHECK, size: 'sm');

    $this->blade('{{ $component }}', ['component' => $component])
        ->assertSee('<svg', false)
        ->assertSee('h-4 w-4', false);
});
