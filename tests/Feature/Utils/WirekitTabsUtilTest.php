<?php

declare(strict_types=1);

use Juaniquillo\WirekitBackendComponents\Utils\WirekitTabsUtil;
use Juaniquillo\WirekitBackendComponents\WirekitBackendComponent;
use Juaniquillo\WirekitBackendComponents\WirekitComponentEnum;

it('builds a tab bar from a labels array', function () {
    $component = WirekitTabsUtil::make(
        tabs: [
            'overview' => ['label' => 'Overview'],
            'settings' => ['label' => 'Settings'],
        ],
    )->getComponent();

    expect($component->getName())->toBe('tabs.list');

    $tabs = $component->getContents();

    expect($tabs)->toHaveCount(2)
        ->and($tabs[0])->toBeInstanceOf(WirekitBackendComponent::class)
        ->and($tabs[0]->getName())->toBe('tabs.tab')
        ->and($tabs[0]->getContents())->toBe(['Overview']);
});

it('selects the first tab by default and the given key when selected', function () {
    $tabs = WirekitTabsUtil::make(
        tabs: [
            'overview' => ['label' => 'Overview'],
            'settings' => ['label' => 'Settings'],
        ],
    )->getComponent()->getContents();

    expect($tabs[0]->getProp('selected'))->toBeTrue()
        ->and($tabs[1]->getProp('selected'))->toBeFalse();

    $tabs = WirekitTabsUtil::make(
        tabs: [
            'overview' => ['label' => 'Overview'],
            'settings' => ['label' => 'Settings'],
        ],
        selected: 'settings',
    )->getComponent()->getContents();

    expect($tabs[0]->getProp('selected'))->toBeFalse()
        ->and($tabs[1]->getProp('selected'))->toBeTrue();
});

it('passes orientation to the root', function () {
    $component = WirekitTabsUtil::make(
        tabs: ['overview' => ['label' => 'Overview']],
        orientation: 'vertical',
    )->getComponent();

    expect($component->getAttribute('orientation'))->toBe('vertical');
});

it('passes href, badge, and disabled per tab', function () {
    $tabs = WirekitTabsUtil::make(
        tabs: [
            'overview' => ['label' => 'Overview', 'href' => '/overview', 'badge' => 3],
            'settings' => ['label' => 'Settings', 'disabled' => true],
        ],
    )->getComponent()->getContents();

    expect($tabs[0]->getAttribute('href'))->toBe('/overview')
        ->and($tabs[0]->getAttribute('badge'))->toBe(3)
        ->and($tabs[1]->getProp('disabled'))->toBeTrue();
});

it('accepts component instances as labels', function () {
    $badge = (new WirekitBackendComponent(WirekitComponentEnum::BADGE))->setContent('New');

    $tabs = WirekitTabsUtil::make(
        tabs: ['overview' => ['label' => $badge]],
    )->getComponent()->getContents();

    expect($tabs[0]->getContents())->toBe([$badge]);
});

it('renders the tab bar to html', function () {
    $component = WirekitTabsUtil::make(
        tabs: [
            'overview' => ['label' => 'Overview'],
            'settings' => ['label' => 'Settings'],
        ],
    )->getComponent();

    $this->blade('{{ $component }}', ['component' => $component])
        ->assertSee('Overview')
        ->assertSee('Settings')
        ->assertSee('role="tablist"', false)
        ->assertSee('aria-selected="true"', false);
});
