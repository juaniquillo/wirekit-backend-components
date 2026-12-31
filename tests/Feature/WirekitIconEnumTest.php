<?php

declare(strict_types=1);

use Juaniquillo\WirekitBackendComponents\WirekitIconEnum;
use Pushery\WireKit\Icons\Presets\HeroiconsPreset;

it('mirrors the heroicons preset aliases', function () {
    $presetAliases = array_keys((new HeroiconsPreset)->icons());
    sort($presetAliases, SORT_STRING);

    $values = array_column(WirekitIconEnum::cases(), 'value');
    sort($values, SORT_STRING);

    expect($values)->toBe($presetAliases)
        ->and(WirekitIconEnum::CHECK->value)->toBe('check')
        ->and(WirekitIconEnum::CHEVRON_DOWN->value)->toBe('chevron-down');
});

it('exposes unique values', function () {
    $values = array_column(WirekitIconEnum::cases(), 'value');

    expect($values)->toBe(array_unique($values));
});
