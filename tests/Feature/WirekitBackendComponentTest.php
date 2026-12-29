<?php

declare(strict_types=1);

use Juaniquillo\BackendComponents\Themes\DefaultThemeManager;
use Juaniquillo\BaseBackendComponent\Contracts\ContentsComponent;
use Juaniquillo\WirekitBackendComponents\WirekitBackendComponent;
use Juaniquillo\WirekitBackendComponents\WirekitComponentEnum;

it('resolves a component name from the enum', function () {
    $component = new WirekitBackendComponent(WirekitComponentEnum::CARD);

    expect($component->getName())->toBe('card');
});

it('uses the wirekit view namespace for the component path', function () {
    $component = new WirekitBackendComponent(WirekitComponentEnum::CARD);

    expect($component->getContext())->toBe('wirekit::')
        ->and($component->getComponentPath())->toBe('wirekit::.card');
});

it('uses the wirekit namespace for dotted enum values', function () {
    $component = new WirekitBackendComponent(WirekitComponentEnum::ACCORDION_ITEM);

    expect($component->getComponentPath())->toBe('wirekit::.accordion.item');
});

it('drops the wirekit namespace for local resolution', function () {
    $component = (new WirekitBackendComponent(WirekitComponentEnum::BUTTON))->useLocal();

    expect($component->getNamespace())->toBeNull()
        ->and($component->getComponentPath())->toBe('button');
});

it('appends a custom path to the component path', function () {
    $component = (new WirekitBackendComponent(WirekitComponentEnum::CARD))->setPath('pro');

    expect($component->getPathOnly())->toBe('pro')
        ->and($component->getComponentPath())->toBe('wirekit::pro.card');
});

it('keeps the wirekit context regardless of the namespace', function () {
    $component = (new WirekitBackendComponent(WirekitComponentEnum::CARD))->setNamespace('other');

    expect($component->getContext())->toBe('wirekit::')
        ->and($component->getComponentPath())->toBe('wirekit::.card');
});

it('accepts attributes', function () {
    $component = (new WirekitBackendComponent(WirekitComponentEnum::BUTTON))
        ->setAttribute('id', 'save-btn');

    expect($component->getAttribute('id'))->toBe('save-btn')
        ->and($component->getAttributes())->toBe(['id' => 'save-btn']);
});

it('accepts multiple attributes at once', function () {
    $component = (new WirekitBackendComponent(WirekitComponentEnum::BUTTON))
        ->setAttributes(['id' => 'save-btn', 'class' => 'primary']);

    expect($component->getAttributes())->toBe(['id' => 'save-btn', 'class' => 'primary']);
});

it('returns null for a missing attribute', function () {
    expect((new WirekitBackendComponent(WirekitComponentEnum::BUTTON))->getAttribute('missing'))->toBeNull();
});

it('accepts content', function () {
    $component = (new WirekitBackendComponent(WirekitComponentEnum::BUTTON))
        ->setContent('Click me');

    expect($component->processContent())->toBeInstanceOf(ContentsComponent::class)
        ->and($component->processContent()->toArray())->toBe(['Click me']);
});

it('accepts keyed content', function () {
    $component = (new WirekitBackendComponent(WirekitComponentEnum::BUTTON))
        ->setContent('Hello', 'greeting');

    expect($component->getContent('greeting'))->toBe('Hello')
        ->and($component->processContent()->toArray())->toBe(['greeting' => 'Hello']);
});

it('accepts a batch of content', function () {
    $component = (new WirekitBackendComponent(WirekitComponentEnum::BUTTON))
        ->setContents(['Hello', 'World']);

    expect($component->getContents())->toBe(['Hello', 'World'])
        ->and($component->processContent()->toArray())->toBe(['Hello', 'World']);
});

it('accepts a keyed batch of content with overwrite', function () {
    $component = (new WirekitBackendComponent(WirekitComponentEnum::BUTTON))
        ->setContents(['first' => 'Hello', 'second' => 'World'], overwrite: true);

    expect($component->getContents())->toBe(['first' => 'Hello', 'second' => 'World']);
});

it('prepends content in order', function () {
    $component = (new WirekitBackendComponent(WirekitComponentEnum::BUTTON))
        ->setContent('World')
        ->prependContent('Hello');

    expect($component->getContents())->toBe(['Hello', 'World']);
});

it('removes content by key', function () {
    $component = (new WirekitBackendComponent(WirekitComponentEnum::BUTTON))
        ->setContents(['first' => 'Hello', 'second' => 'World'], overwrite: true)
        ->unsetContent('first');

    expect($component->getContents())->toBe(['second' => 'World']);
});

it('clears all content', function () {
    $component = (new WirekitBackendComponent(WirekitComponentEnum::BUTTON))
        ->setContent('Hello')
        ->setContent('World')
        ->unsetContent();

    expect($component->getContents())->toBe([]);
});

it('merges compiled themes into the attribute bag', function () {
    $component = (new WirekitBackendComponent(WirekitComponentEnum::BUTTON))
        ->setTheme('color', 'success');

    expect($component->getTheme('color'))->toBe('success')
        ->and($component->compileTheme())->toBe('text-teal-900')
        ->and($component->getAttributeBag()->getAttributes())->toHaveKey('class', 'text-teal-900');
});

it('accumulates theme variants for the same theme name', function () {
    $component = (new WirekitBackendComponent(WirekitComponentEnum::BUTTON))
        ->setTheme('color', 'success')
        ->setTheme('color', 'error');

    expect($component->getTheme('color'))->toBe(['success', 'error']);
});

it('overwrites a theme variant when requested', function () {
    $component = (new WirekitBackendComponent(WirekitComponentEnum::BUTTON))
        ->setTheme('color', 'success')
        ->setTheme('color', 'danger', overwrite: true);

    expect($component->getTheme('color'))->toBe('danger');
});

it('builds themes in batch', function () {
    $component = (new WirekitBackendComponent(WirekitComponentEnum::BUTTON))
        ->setThemes(['color' => 'success', 'action' => 'link']);

    expect($component->getThemes())->toBe(['color' => 'success', 'action' => 'link']);
});

it('compiles to null when no themes are set', function () {
    expect((new WirekitBackendComponent(WirekitComponentEnum::BUTTON))->compileTheme())->toBeNull();
});

it('accepts settings', function () {
    $component = (new WirekitBackendComponent(WirekitComponentEnum::CARD))
        ->setSetting('transition', 'fade')
        ->setSettings(['setting_1' => 'value_1']);

    expect($component->getSettings())->toBe(['transition' => 'fade', 'setting_1' => 'value_1'])
        ->and($component->toArray()['settings'])->toBe(['transition' => 'fade', 'setting_1' => 'value_1']);
});

it('serializes the component to an array', function () {
    $component = (new WirekitBackendComponent(WirekitComponentEnum::CARD))
        ->setAttribute('id', 'my-card')
        ->setContent('Hello');

    $array = $component->toArray();

    expect($array)
        ->toHaveKey('name', 'card')
        ->toHaveKey('component', WirekitBackendComponent::class)
        ->toHaveKey('attributes', ['id' => 'my-card'])
        ->toHaveKey('contents', ['Hello'])
        ->toHaveKey('path', null)
        ->toHaveKey('settings', [])
        ->toHaveKey('theme.manager', DefaultThemeManager::class)
        ->toHaveKey('theme.themes', $component->getThemes())
        ->toHaveKey('theme.path', $component->getThemeManager()->getDefaultPath())
        ->toHaveKey('theme.realPath', $component->getThemeManager()->getThemePath());
});

it('serializes to json when cast to string', function () {
    $component = (new WirekitBackendComponent(WirekitComponentEnum::CARD))
        ->setContent('Hello');

    expect((string) $component)->toBe(\json_encode($component->toArray()));
});

it('renders the button component to html', function () {
    $component = (new WirekitBackendComponent(WirekitComponentEnum::BUTTON))
        ->setContent('Click me')
        ->setAttribute('id', 'save-btn')
        ->setTheme('color', 'success');

    $this->blade('{{ $component }}', ['component' => $component])
        ->assertSee('<button', false)
        ->assertSee('data-wk-prose-skip', false)
        ->assertSee('Click me')
        ->assertSee('id="save-btn"', false)
        ->assertSee('text-teal-900');
});

it('renders a nested dotted component to html', function () {
    $component = (new WirekitBackendComponent(WirekitComponentEnum::CARD_BODY))
        ->setContent('Card body content');

    $this->blade('{{ $component }}', ['component' => $component])
        ->assertSee('Card body content')
        ->assertSee('wk-card-body', false);
});
