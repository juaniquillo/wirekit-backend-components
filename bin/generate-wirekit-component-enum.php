<?php

declare(strict_types=1);

use Composer\InstalledVersions;
use Pushery\WireKit\WireKitServiceProvider;

require __DIR__.'/../vendor/autoload.php';

$packagePath = InstalledVersions::isInstalled('pushery/wirekit')
    ? InstalledVersions::getInstallPath('pushery/wirekit')
    : dirname((new ReflectionClass(WireKitServiceProvider::class))->getFileName(), 2);

$componentsPath = $packagePath.'/resources/views/components';

/*
 * WireKit ships both a standalone `button-group` component and a
 * `button.group` sub-component. Both would derive the case name
 * BUTTON_GROUP, so the dotted sub-component keeps its own name.
 */
$caseOverrides = [
    'button.group' => 'BUTTON_SUB_GROUP',
];

$values = [];

$files = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($componentsPath, FilesystemIterator::SKIP_DOTS),
);

foreach ($files as $file) {
    if (! $file instanceof SplFileInfo || ! $file->isFile()) {
        continue;
    }

    $pathname = str_replace('\\', '/', $file->getPathname());

    if (! str_ends_with($pathname, '.blade.php')) {
        continue;
    }

    $relative = substr($pathname, \strlen(str_replace('\\', '/', $componentsPath)) + 1, -10);

    // Internal views are not part of the public component API.
    if (str_starts_with($relative, 'partials/')) {
        continue;
    }

    $values[] = str_replace('/', '.', $relative);
}

sort($values, SORT_STRING);

$cases = [];
$names = [];

foreach ($values as $value) {
    $name = $caseOverrides[$value] ?? (string) preg_replace('/[^A-Z0-9]+/', '_', strtoupper($value));

    if (preg_match('/^[A-Z][A-Z0-9_]*$/', $name) !== 1) {
        fwrite(STDERR, sprintf("Invalid case name '%s' derived from component '%s'.\n", $name, $value));
        exit(1);
    }

    if (isset($names[$name])) {
        fwrite(
            STDERR,
            sprintf(
                "Case name collision: '%s' is derived from both '%s' and '%s'. Add an override in bin/generate-wirekit-component-enum.php.\n",
                $name,
                $names[$name],
                $value,
            ),
        );
        exit(1);
    }

    $names[$name] = $value;

    if ($value === 'button-group') {
        $cases[] = '    // button (button-group is the standalone component; button.group is its sub-component)';
    }

    $cases[] = sprintf("    case %s = '%s';", $name, $value);
}

$header = <<<'PHP'
<?php

declare(strict_types=1);

namespace Juaniquillo\WirekitBackendComponents;

/**
 * Every public component shipped by pushery/wirekit.
 *
 * Values are dotted WireKit component names, so a case can be passed
 * straight to `WirekitBackendComponent`:
 *
 *     new WirekitBackendComponent(WirekitComponentEnum::BUTTON);
 *
 * Internal `partials.*` views are not part of this enum. The standalone
 * `button-group` component is BUTTON_GROUP; its `button.group`
 * sub-component is BUTTON_SUB_GROUP.
 *
 * Regenerate with: composer components:enum
 */
enum WirekitComponentEnum: string
{
PHP;

$contents = $header."\n".implode("\n", $cases)."\n}\n";

file_put_contents(__DIR__.'/../src/WirekitComponentEnum.php', $contents);

echo sprintf("Generated WirekitComponentEnum with %d components.\n", \count($values));
