<?php

declare(strict_types=1);

use Juaniquillo\WirekitBackendComponents\Utils\WirekitOverlayUtil;
use Juaniquillo\WirekitBackendComponents\WirekitBackendComponent;
use Juaniquillo\WirekitBackendComponents\WirekitComponentEnum;

it('rejects non-overlay roots', function () {
    WirekitOverlayUtil::make(WirekitComponentEnum::BUTTON, 'Body');
})->throws(InvalidArgumentException::class);

it('rejects a drawer trigger', function () {
    WirekitOverlayUtil::make(WirekitComponentEnum::DRAWER, 'Body', trigger: 'Open');
})->throws(InvalidArgumentException::class);

it('builds a modal tree from trigger, title, and body', function () {
    $component = WirekitOverlayUtil::make(
        root: WirekitComponentEnum::MODAL,
        content: 'Modal body',
        trigger: 'Open dialog',
        title: 'Edit profile',
        description: 'Make changes below.',
    )->getComponent();

    expect($component->getName())->toBe('modal');

    $contents = $component->getContents();

    expect($contents)->toHaveCount(2)
        ->and($contents[0])->toBeInstanceOf(WirekitBackendComponent::class)
        ->and($contents[0]->getName())->toBe('modal.header')
        ->and($contents[0]->getContents())->toBe(['Edit profile'])
        ->and($contents[1]->getName())->toBe('modal.body')
        ->and($contents[1]->getContents())->toBe(['Make changes below.', 'Modal body']);

    $trigger = $component->getSlot('trigger');

    expect($trigger)->toBeArray()->toHaveCount(1)
        ->and($trigger[0])->toBeInstanceOf(WirekitBackendComponent::class)
        ->and($trigger[0]->getName())->toBe('button')
        ->and($trigger[0]->getContents())->toBe(['Open dialog']);
});

it('omits the trigger slot when none is given', function () {
    $component = WirekitOverlayUtil::make(
        root: WirekitComponentEnum::MODAL,
        content: 'Modal body',
    )->getComponent();

    expect($component->hasSlot('trigger'))->toBeFalse();
});

it('wraps the footer in the root footer part', function () {
    $component = WirekitOverlayUtil::make(
        root: WirekitComponentEnum::DRAWER,
        content: 'Drawer body',
        footer: 'Drawer footer',
    )->getComponent();

    $contents = $component->getContents();

    expect($contents)->toHaveCount(2)
        ->and($contents[0]->getName())->toBe('drawer.body')
        ->and($contents[1]->getName())->toBe('drawer.footer')
        ->and($contents[1]->getContents())->toBe(['Drawer footer']);
});

it('builds an alert dialog with title, description, and actions', function () {
    $action = (new WirekitBackendComponent(WirekitComponentEnum::BUTTON))->setContent('Delete');
    $cancel = (new WirekitBackendComponent(WirekitComponentEnum::BUTTON))->setContent('Cancel');

    $component = WirekitOverlayUtil::make(
        root: WirekitComponentEnum::ALERT_DIALOG,
        content: 'This action cannot be undone.',
        trigger: 'Delete account',
        title: 'Are you sure?',
        description: 'Deleting is permanent.',
        footer: [$action, $cancel],
    )->getComponent();

    $contents = $component->getContents();

    expect($contents)->toHaveCount(4)
        ->and($contents[0]->getName())->toBe('alert-dialog.title')
        ->and($contents[1]->getName())->toBe('alert-dialog.description')
        ->and($contents[2])->toBe('This action cannot be undone.')
        ->and($contents[3]->getName())->toBe('alert-dialog.actions')
        ->and($contents[3]->getContents())->toBe([$action, $cancel]);
});

it('passes component triggers through as-is', function () {
    $button = (new WirekitBackendComponent(WirekitComponentEnum::BUTTON))->setContent('Open');

    $component = WirekitOverlayUtil::make(
        root: WirekitComponentEnum::MODAL,
        content: 'Body',
        trigger: $button,
    )->getComponent();

    expect($component->getSlot('trigger'))->toBe([$button]);
});

it('hides the header close button when requested', function () {
    $component = WirekitOverlayUtil::make(
        root: WirekitComponentEnum::MODAL,
        content: 'Body',
        title: 'Title',
    )->setShowCloseButton(false)->getComponent();

    expect($component->getContents()[0]->getProp('close'))->toBeFalse();
});

it('renders the modal to html with its trigger outside the panel', function () {
    $component = WirekitOverlayUtil::make(
        root: WirekitComponentEnum::MODAL,
        content: 'Modal body',
        trigger: 'Open dialog',
        title: 'Edit profile',
    )->getComponent();

    $html = $component->toHtml();

    expect($html)->toContain('Edit profile')
        ->and($html)->toContain('Modal body')
        ->and(strpos($html, 'Open dialog'))->toBeLessThan(strpos($html, '<template'));
});

it('renders the alert dialog to html', function () {
    $component = WirekitOverlayUtil::make(
        root: WirekitComponentEnum::ALERT_DIALOG,
        content: 'This action cannot be undone.',
        trigger: 'Delete account',
        title: 'Are you sure?',
        footer: [(new WirekitBackendComponent(WirekitComponentEnum::BUTTON))->setContent('Delete')],
    )->getComponent();

    $this->blade('{{ $component }}', ['component' => $component])
        ->assertSee('Are you sure?')
        ->assertSee('This action cannot be undone.')
        ->assertSee('Delete account')
        ->assertSee('role="alertdialog"', false);
});

it('routes rich trigger attributes to props', function () {
    $component = WirekitOverlayUtil::make(
        root: WirekitComponentEnum::MODAL,
        content: 'Body',
        trigger: 'Open',
    )
        ->setTriggerAttributes(['id' => 'open-btn', 'iconOnly' => true])
        ->getComponent();

    $trigger = $component->getSlot('trigger')[0];

    expect($trigger->getAttribute('id'))->toBe('open-btn')
        ->and($trigger->getAttribute('iconOnly'))->toBeNull()
        ->and($trigger->getProp('iconOnly'))->toBeTrue();
});
