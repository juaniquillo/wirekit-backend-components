<?php

declare(strict_types=1);

namespace Juaniquillo\WirekitBackendComponents\Utils;

use BackedEnum;
use Juaniquillo\BackendComponents\Themes\LocalThemeManager;
use Juaniquillo\BaseBackendComponent\Contracts\ThemeManager;
use Juaniquillo\WirekitBackendComponents\WirekitBackendComponent;
use Juaniquillo\WirekitBackendComponents\WirekitComponentEnum;

use function Juaniquillo\BaseBackendComponent\isBackedEnum;

/**
 * Builds a WireKit icon component from a semantic alias.
 *
 * Accepts plain alias strings (any configured preset) or a backed enum
 * such as `WirekitIconEnum` (heroicons preset aliases). Rendering
 * still requires blade-icons and an icon set in the consuming
 * application; without them WireKit renders an empty placeholder.
 */
final class WirekitIconUtil
{
    public static function make(
        string|BackedEnum $name,
        ?string $size = null,
        ThemeManager $themeManager = new LocalThemeManager,
    ): WirekitBackendComponent {
        $component = (new WirekitBackendComponent(WirekitComponentEnum::ICON, $themeManager))
            ->setAttribute('name', isBackedEnum($name) ? (string) $name->value : $name);

        if ($size !== null) {
            $component->setAttribute('size', $size);
        }

        return $component;
    }
}
