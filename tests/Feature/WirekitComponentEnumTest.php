<?php

declare(strict_types=1);

use Juaniquillo\WirekitBackendComponents\WirekitComponentEnum;

it('maps cases to dotted wirekit component names', function () {
    expect(WirekitComponentEnum::BUTTON->value)->toBe('button')
        ->and(WirekitComponentEnum::ACCORDION_ITEM->value)->toBe('accordion.item')
        ->and(WirekitComponentEnum::ALERT_DIALOG_TITLE->value)->toBe('alert-dialog.title')
        ->and(WirekitComponentEnum::CARD_BODY->value)->toBe('card.body');
});

it('distinguishes button-group from its button.group sub-component', function () {
    expect(WirekitComponentEnum::BUTTON_GROUP->value)->toBe('button-group')
        ->and(WirekitComponentEnum::BUTTON_SUB_GROUP->value)->toBe('button.group');
});

it('exposes unique values and no internal partials', function () {
    $values = array_column(WirekitComponentEnum::cases(), 'value');

    expect($values)->toBe(array_unique($values))
        ->and(collect($values)->contains(fn (string $value): bool => str_starts_with($value, 'partials.')))->toBeFalse();
});
