<?php

declare(strict_types=1);

namespace Juaniquillo\WirekitBackendComponents\Utils;

use Juaniquillo\BackendComponents\Themes\LocalThemeManager;
use Juaniquillo\BaseBackendComponent\Contracts\BackendComponent;
use Juaniquillo\BaseBackendComponent\Contracts\ThemeManager;
use Juaniquillo\WirekitBackendComponents\WirekitBackendComponent;
use Juaniquillo\WirekitBackendComponents\WirekitComponentEnum;

/**
 * Builds WireKit tabs from a tabs array, in one of two modes:
 *
 * - Tab bar (no tab carries `content`): the panel-less
 *   tabs.list / tabs.tab pair. Selection arrives from the server as
 *   the `selected` prop and the panels are the caller's own markup.
 * - Panelled (any tab carries `content`): the full `tabs` root with
 *   its `items` records and one named panel slot per tab key. The
 *   `selected` key seeds both the `default` and `active` props.
 *   Per-tab `href` and `disabled` belong to the tab-bar pair and are
 *   ignored in this mode.
 *
 * The `selected` key defaults to the first tab in both modes.
 */
final readonly class WirekitTabsUtil
{
    /**
     * @param  array<string|int, array{label: string|BackendComponent, href?: string, disabled?: bool, icon?: string, badge?: string|int, badgeIntent?: string, content?: string|BackendComponent|array<string|int, string|int|BackendComponent>}>  $tabs
     */
    public function __construct(
        private array $tabs,
        private string|int|null $selected = null,
        private string $orientation = 'horizontal',
        private ThemeManager $themeManager = new LocalThemeManager,
    ) {}

    /**
     * @param  array<string|int, array{label: string|BackendComponent, href?: string, disabled?: bool, icon?: string, badge?: string|int, badgeIntent?: string, content?: string|BackendComponent|array<string|int, string|int|BackendComponent>}>  $tabs
     */
    public static function make(array $tabs, string|int|null $selected = null, string $orientation = 'horizontal', ThemeManager $themeManager = new LocalThemeManager): static
    {
        return new self($tabs, $selected, $orientation, $themeManager);
    }

    public function getComponent(): BackendComponent
    {
        return $this->hasPanels() ? $this->panelled() : $this->tabBar();
    }

    private function hasPanels(): bool
    {
        return \array_any($this->tabs, fn (array $tab): bool => \array_key_exists('content', $tab));
    }

    private function tabBar(): BackendComponent
    {
        $selectedKey = $this->selected ?? \array_key_first($this->tabs);

        $tabs = [];

        foreach ($this->tabs as $key => $tab) {
            $tabs[] = $this->tab($tab, $key === $selectedKey);
        }

        return (new WirekitBackendComponent(WirekitComponentEnum::TABS_LIST, $this->themeManager))
            ->setAttribute('orientation', $this->orientation)
            ->setContents($tabs);
    }

    private function panelled(): BackendComponent
    {
        $selectedKey = $this->selected ?? \array_key_first($this->tabs);

        $component = (new WirekitBackendComponent(WirekitComponentEnum::TABS, $this->themeManager))
            ->setAttribute('orientation', $this->orientation)
            ->setProp('default', $selectedKey)
            ->setProp('active', $selectedKey);

        $records = [];

        foreach ($this->tabs as $key => $tab) {
            $record = ['key' => (string) $key, 'label' => $tab['label']];

            foreach (['icon', 'badge', 'badgeIntent'] as $field) {
                if (isset($tab[$field])) {
                    $record[$field] = $tab[$field];
                }
            }

            $records[] = $record;

            if (\array_key_exists('content', $tab)) {
                $component->setSlot((string) $key, $tab['content']);
            }
        }

        return $component->setProp('items', $records);
    }

    /**
     * @param  array{label: string|BackendComponent, href?: string, disabled?: bool, icon?: string, badge?: string|int, badgeIntent?: string, content?: string|BackendComponent|array<string|int, string|int|BackendComponent>}  $tab
     */
    private function tab(array $tab, bool $selected): WirekitBackendComponent
    {
        $component = (new WirekitBackendComponent(WirekitComponentEnum::TABS_TAB, $this->themeManager))
            ->setProp('selected', $selected)
            ->setContent($tab['label']);

        if (isset($tab['href'])) {
            $component->setAttribute('href', $tab['href']);
        }

        if (isset($tab['icon'])) {
            $component->setAttribute('icon', $tab['icon']);
        }

        if (isset($tab['badge'])) {
            $component->setAttribute('badge', $tab['badge']);
        }

        if (isset($tab['badgeIntent'])) {
            $component->setAttribute('badgeIntent', $tab['badgeIntent']);
        }

        if (isset($tab['disabled'])) {
            $component->setProp('disabled', $tab['disabled']);
        }

        return $component;
    }
}
