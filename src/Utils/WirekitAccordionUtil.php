<?php

declare(strict_types=1);

namespace Juaniquillo\WirekitBackendComponents\Utils;

use Juaniquillo\BackendComponents\Themes\LocalThemeManager;
use Juaniquillo\BaseBackendComponent\Contracts\BackendComponent;
use Juaniquillo\BaseBackendComponent\Contracts\ThemeManager;
use Juaniquillo\WirekitBackendComponents\WirekitBackendComponent;
use Juaniquillo\WirekitBackendComponents\WirekitComponentEnum;

/**
 * Builds a complete WireKit accordion component tree from an items array.
 *
 * Item keys become the accordion-item ids that WireKit tracks open state
 * by, so panels stay wired without hand-written id props. Titles travel
 * as the item's `title` prop (scalar titles as attributes, component
 * titles as props); the item body is the default slot.
 */
final readonly class WirekitAccordionUtil
{
    /**
     * @param  array<string|int, array{title: string|BackendComponent, content: string|BackendComponent, open?: bool}>  $items
     */
    public function __construct(
        private array $items,
        private string $mode = 'single',
        private ThemeManager $themeManager = new LocalThemeManager,
    ) {}

    /**
     * @param  array<string|int, array{title: string|BackendComponent, content: string|BackendComponent, open?: bool}>  $items
     */
    public static function make(array $items, string $mode = 'single', ThemeManager $themeManager = new LocalThemeManager): static
    {
        return new self($items, $mode, $themeManager);
    }

    public function getComponent(): BackendComponent
    {
        $items = [];

        foreach ($this->items as $id => $item) {
            $items[] = $this->item($id, $item['title'], $item['content'], $item['open'] ?? null);
        }

        return (new WirekitBackendComponent(WirekitComponentEnum::ACCORDION, $this->themeManager))
            ->setAttribute('mode', $this->mode)
            ->setContents($items);
    }

    private function item(string|int $id, string|BackendComponent $title, string|BackendComponent $content, ?bool $open): WirekitBackendComponent
    {
        $item = (new WirekitBackendComponent(WirekitComponentEnum::ACCORDION_ITEM, $this->themeManager))
            ->setAttribute('id', (string) $id)
            ->setContent($content);

        if (\is_string($title)) {
            $item->setAttribute('title', $title);
        } else {
            $item->setProp('title', $title);
        }

        if ($open !== null) {
            $item->setProp('open', $open);
        }

        return $item;
    }
}
