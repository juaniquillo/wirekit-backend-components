<?php

declare(strict_types=1);

use Juaniquillo\WirekitBackendComponents\WirekitBackendComponent;
use Juaniquillo\WirekitBackendComponents\WirekitComponentEnum;

it('keeps scalar attributes on the conforming channel', function () {
    $component = (new WirekitBackendComponent(WirekitComponentEnum::BUTTON))
        ->setAttribute('id', 'save-btn')
        ->setAttribute('tabindex', 1);

    expect($component->getAttribute('id'))->toBe('save-btn')
        ->and($component->getAttribute('tabindex'))->toBe(1)
        ->and($component->getAttributes())->toBe(['id' => 'save-btn', 'tabindex' => 1])
        ->and($component->getProps())->toBe([]);
});

it('keeps rich values out of the scalar read path', function () {
    $component = (new WirekitBackendComponent(WirekitComponentEnum::BUTTON))
        ->setProp('iconOnly', true);

    expect($component->getProp('iconOnly'))->toBeTrue()
        ->and($component->getAttribute('iconOnly'))->toBeNull()
        ->and($component->getProps())->toBe(['iconOnly' => true]);
});

it('leaves props out of the exported attributes', function () {
    $component = (new WirekitBackendComponent(WirekitComponentEnum::BUTTON))
        ->setAttribute('id', 'save-btn')
        ->setProp('iconOnly', true);

    expect($component->toArray()['attributes'])->toBe(['id' => 'save-btn'])
        ->and($component->getProps())->toBe(['iconOnly' => true]);
});

it('merges attributes and props in the attribute bag with props winning', function () {
    $component = (new WirekitBackendComponent(WirekitComponentEnum::BUTTON))
        ->setAttribute('id', 'save-btn')
        ->setProp('iconOnly', true);

    expect($component->getAttributeBag()->getAttributesAndProps())
        ->toBe(['id' => 'save-btn', 'iconOnly' => true]);
});

it('renders boolean props', function () {
    $html = (new WirekitBackendComponent(WirekitComponentEnum::BUTTON))
        ->setContent('Save')
        ->setProp('iconOnly', true)
        ->toHtml();

    expect($html)->toContain('data-wk-icon-only');
});

it('holds array and object props outside the export', function () {
    $object = new stdClass;

    $component = (new WirekitBackendComponent(WirekitComponentEnum::BUTTON))
        ->setProp('items', ['Alice'])
        ->setProp('paginator', $object);

    expect($component->getProp('items'))->toBe(['Alice'])
        ->and($component->getProp('paginator'))->toBe($object)
        ->and($component->toArray()['attributes'])->toBe([]);
});

it('accepts multiple props at once', function () {
    $object = new stdClass;

    $component = (new WirekitBackendComponent(WirekitComponentEnum::BUTTON))
        ->setProps(['iconOnly' => true, 'items' => ['Alice'], 'paginator' => $object]);

    expect($component->getProps())->toBe(['iconOnly' => true, 'items' => ['Alice'], 'paginator' => $object])
        ->and($component->getAttributes())->toBe([]);
});

it('overwrites props per key', function () {
    $component = (new WirekitBackendComponent(WirekitComponentEnum::BUTTON))
        ->setProps(['iconOnly' => true, 'wrapLabel' => false])
        ->setProps(['iconOnly' => false]);

    expect($component->getProps())->toBe(['iconOnly' => false, 'wrapLabel' => false]);
});
