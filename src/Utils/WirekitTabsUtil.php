<?php

declare(strict_types=1);

namespace Juaniquillo\WirekitBackendComponents\Utils;

use Juaniquillo\BackendComponents\Themes\LocalThemeManager;
use Juaniquillo\BaseBackendComponent\Contracts\BackendComponent;
use Juaniquillo\BaseBackendComponent\Contracts\ThemeManager;
use Juaniquillo\WirekitBackendComponents\WirekitBackendComponent;
use Juaniquillo\WirekitBackendComponents\WirekitComponentEnum;

/**
 * Builds a WireKit server-selected tab bar (the panel-less
 * tabs.list / tabs.tab pair) from a tabs array.
 *
 * WireKit's full `tabs` component wires panels through named slots,
 * which this adapter cannot fill yet, so this util builds the tab bar
 * only: selection arrives from the server as the `selected` prop and
 * the panels are the caller's own markup. The `selected` key defaults
 * to the first tab.
 */
final readonly class WirekitTabsUtil
{
    /**
     * @param  array<string|int, array{label: string|BackendComponent, href?: string, disabled?: bool, icon?: string, badge?: string|int, badgeIntent?: string}>  $tabs
     */
    public function __construct(
        private array $tabs,
        private string|int|null $selected = null,
        private string $orientation = 'horizontal',
        private ThemeManager $themeManager = new LocalThemeManager,
    ) {}

    /**
     * @param  array<string|int, array{label: string|BackendComponent, href?: string, disabled?: bool, icon?: string, badge?: string|int, badgeIntent?: string}>  $tabs
     */
    public static function make(array $tabs, string|int|null $selected = null, string $orientation = 'horizontal', ThemeManager $themeManager = new LocalThemeManager): static
    {
        return new self($tabs, $selected, $orientation, $themeManager);
    }

    public function getComponent(): BackendComponent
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

    /**
     * @param  array{label: string|BackendComponent, href?: string, disabled?: bool, icon?: string, badge?: string|int, badgeIntent?: string}  $tab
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
