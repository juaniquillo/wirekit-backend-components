<?php

declare(strict_types=1);

use Juaniquillo\WirekitBackendComponents\Utils\WirekitAccordionUtil;
use Juaniquillo\WirekitBackendComponents\WirekitBackendComponent;
use Juaniquillo\WirekitBackendComponents\WirekitComponentEnum;

it('builds accordion items from a titles and bodies array', function () {
    $component = WirekitAccordionUtil::make(
        items: [
            'item-1' => ['title' => 'First', 'content' => 'First body'],
            'item-2' => ['title' => 'Second', 'content' => 'Second body'],
        ],
    )->getComponent();

    expect($component->getName())->toBe('accordion');

    $items = $component->getContents();

    expect($items)->toHaveCount(2)
        ->and($items[0])->toBeInstanceOf(WirekitBackendComponent::class)
        ->and($items[0]->getName())->toBe('accordion.item')
        ->and($items[0]->getAttribute('id'))->toBe('item-1')
        ->and($items[0]->getAttribute('title'))->toBe('First')
        ->and($items[0]->getContents())->toBe(['First body']);
});

it('passes mode to the root', function () {
    $component = WirekitAccordionUtil::make(
        items: ['item-1' => ['title' => 'First', 'content' => 'Body']],
        mode: 'multiple',
    )->getComponent();

    expect($component->getAttribute('mode'))->toBe('multiple');
});

it('marks items open with the open prop', function () {
    $component = WirekitAccordionUtil::make(
        items: [
            'item-1' => ['title' => 'First', 'content' => 'Body', 'open' => true],
            'item-2' => ['title' => 'Second', 'content' => 'Body'],
        ],
    )->getComponent();

    $items = $component->getContents();

    expect($items[0]->getProp('open'))->toBeTrue()
        ->and($items[1]->getProp('open'))->toBeNull();
});

it('accepts component instances as titles and bodies', function () {
    $badge = (new WirekitBackendComponent(WirekitComponentEnum::BADGE))->setContent('New');

    $component = WirekitAccordionUtil::make(
        items: ['item-1' => ['title' => $badge, 'content' => $badge]],
    )->getComponent();

    $item = $component->getContents()[0];

    expect($item->getProp('title'))->toBe($badge)
        ->and($item->getContents())->toBe([$badge]);

    $this->blade('{{ $component }}', ['component' => $component])
        ->assertSee('New')
        ->assertDontSee('"name":"badge"', false);
});

it('renders the accordion to html', function () {
    $component = WirekitAccordionUtil::make(
        items: [
            'item-1' => ['title' => 'First', 'content' => 'First body'],
            'item-2' => ['title' => 'Second', 'content' => 'Second body'],
        ],
    )->getComponent();

    $this->blade('{{ $component }}', ['component' => $component])
        ->assertSee('First')
        ->assertSee('First body')
        ->assertSee('Second')
        ->assertSee('data-wk-accordion-item', false);
});
