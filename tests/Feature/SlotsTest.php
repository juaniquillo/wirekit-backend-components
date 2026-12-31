<?php

declare(strict_types=1);

use Juaniquillo\WirekitBackendComponents\WirekitBackendComponent;
use Juaniquillo\WirekitBackendComponents\WirekitComponentEnum;

it('stores named slots', function () {
    $component = (new WirekitBackendComponent(WirekitComponentEnum::MODAL))
        ->setSlot('trigger', 'Open dialog');

    expect($component->getSlot('trigger'))->toBe('Open dialog')
        ->and($component->hasSlot('trigger'))->toBeTrue()
        ->and($component->hasSlot('missing'))->toBeFalse()
        ->and($component->getSlot('missing'))->toBeNull()
        ->and($component->getSlots())->toBe(['trigger' => 'Open dialog']);
});

it('overwrites a slot set twice and in batch', function () {
    $component = (new WirekitBackendComponent(WirekitComponentEnum::MODAL))
        ->setSlot('trigger', 'First')
        ->setSlot('trigger', 'Second')
        ->setSlots(['footer' => 'Footer content']);

    expect($component->getSlots())->toBe(['trigger' => 'Second', 'footer' => 'Footer content']);
});

it('appends content to a slot', function () {
    $component = (new WirekitBackendComponent(WirekitComponentEnum::MODAL))
        ->addToSlot('trigger', 'First')
        ->addToSlot('trigger', 'Second');

    expect($component->getSlot('trigger'))->toBe(['First', 'Second']);
});

it('leaves slots out of the exported array', function () {
    $component = (new WirekitBackendComponent(WirekitComponentEnum::MODAL))
        ->setSlot('trigger', 'Open dialog')
        ->setContent('Body');

    expect($component->toArray())->not->toHaveKey('slots');
});

it('renders the modal trigger slot outside the panel', function () {
    $component = (new WirekitBackendComponent(WirekitComponentEnum::MODAL))
        ->setAttribute('ariaLabel', 'Spike dialog')
        ->setSlot('trigger', 'OpenDialog')
        ->setContent('DialogBody');

    $html = $component->toHtml();

    expect($html)->toContain('OpenDialog')
        ->and($html)->toContain('DialogBody')
        ->and(strpos($html, 'OpenDialog'))->toBeLessThan(strpos($html, '<template'));
});

it('renders keyed tab panels from named slots', function () {
    $component = (new WirekitBackendComponent(WirekitComponentEnum::TABS))
        ->setProp('items', ['overview' => 'Overview', 'settings' => 'Settings'])
        ->setSlot('overview', 'OverviewPanel')
        ->setSlot('settings', 'SettingsPanel');

    $this->blade('{{ $component }}', ['component' => $component])
        ->assertSee('OverviewPanel')
        ->assertSee('SettingsPanel')
        ->assertSee('role="tabpanel"', false);
});

it('renders a button iconLeft slot', function () {
    $badge = (new WirekitBackendComponent(WirekitComponentEnum::BADGE))->setContent('IconBadge');

    $component = (new WirekitBackendComponent(WirekitComponentEnum::BUTTON))
        ->setContent('Save')
        ->setSlot('iconLeft', $badge);

    $html = $component->toHtml();

    expect($html)->toContain('Save')
        ->and($html)->toContain('IconBadge');
});

it('renders component instances in slots', function () {
    $trigger = (new WirekitBackendComponent(WirekitComponentEnum::BUTTON))->setContent('OpenModal');

    $component = (new WirekitBackendComponent(WirekitComponentEnum::MODAL))
        ->setAttribute('ariaLabel', 'Spike dialog')
        ->setSlot('trigger', $trigger)
        ->setContent('DialogBody');

    $html = $component->toHtml();

    expect($html)->toContain('OpenModal')
        ->and($html)->toContain('DialogBody');
});
