<?php

declare(strict_types=1);

use Pushery\WireKit\Icons\Presets\HeroiconsPreset;

require __DIR__.'/../vendor/autoload.php';

/*
 * WireKit resolves semantic aliases through the configured preset.
 * This enum mirrors the default heroicons preset catalog; applications
 * on another preset use string names with WirekitIconUtil instead.
 */
$aliases = array_keys((new HeroiconsPreset)->icons());

sort($aliases, SORT_STRING);

$cases = [];
$names = [];

foreach ($aliases as $alias) {
    $name = (string) preg_replace('/[^A-Z0-9]+/', '_', strtoupper($alias));

    if (preg_match('/^[A-Z][A-Z0-9_]*$/', $name) !== 1) {
        fwrite(STDERR, sprintf("Invalid case name '%s' derived from icon alias '%s'.\n", $name, $alias));
        exit(1);
    }

    if (isset($names[$name])) {
        fwrite(
            STDERR,
            sprintf(
                "Case name collision: '%s' is derived from both '%s' and '%s'. Add an override in bin/generate-wirekit-icon-enum.php.\n",
                $name,
                $names[$name],
                $alias,
            ),
        );
        exit(1);
    }

    $names[$name] = $alias;
    $cases[] = sprintf("    case %s = '%s';", $name, $alias);
}

$header = <<<'PHP'
<?php

declare(strict_types=1);

namespace Juaniquillo\WirekitBackendComponents;

/**
 * Semantic icon aliases from WireKit's default heroicons preset.
 *
 * Values are alias names for the `icon` component's `name` attribute,
 * so a case can be passed straight to `WirekitIconUtil`:
 *
 *     WirekitIconUtil::make(WirekitIconEnum::CHECK);
 *
 * Applications configured with another WireKit icon preset (lucide,
 * phosphor, tabler, ...) should pass that preset's alias names as
 * strings instead. Rendering still requires blade-icons and an icon
 * set in the consuming application.
 *
 * Regenerate with: composer icons:enum
 */
enum WirekitIconEnum: string
{
PHP;

$contents = $header."\n".implode("\n", $cases)."\n}\n";

file_put_contents(__DIR__.'/../src/WirekitIconEnum.php', $contents);

echo sprintf("Generated WirekitIconEnum with %d icons.\n", \count($aliases));
