<?php

declare(strict_types=1);

namespace Juaniquillo\WirekitBackendComponents\Utils;

use InvalidArgumentException;
use Juaniquillo\BackendComponents\Themes\LocalThemeManager;
use Juaniquillo\BaseBackendComponent\Contracts\BackendComponent;
use Juaniquillo\BaseBackendComponent\Contracts\ThemeManager;
use Juaniquillo\WirekitBackendComponents\WirekitBackendComponent;
use Juaniquillo\WirekitBackendComponents\WirekitComponentEnum;

/**
 * Builds a complete WireKit overlay component tree (modal, drawer, or
 * alert-dialog) from content, trigger, title, description, and footer.
 *
 * The trigger travels in the root's named `trigger` slot, which modal
 * and alert-dialog render outside their panels. Drawer has no trigger
 * slot: its trigger is a standalone `drawer.trigger` component that
 * names the drawer, so passing one here is rejected and the caller
 * builds that trigger separately.
 *
 * Modal and drawer have no description part, so a description given
 * for those roots becomes the first line of the body. Content
 * attributes and themes apply to the modal/drawer body part; they are
 * ignored for alert-dialog, which has no body part.
 */
final class WirekitOverlayUtil
{
    /**
     * @var array<string, bool|int|string|null>
     */
    private array $rootAttributes = [];

    /**
     * @var array<string, bool|int|string|null>
     */
    private array $triggerAttributes = [];

    /**
     * @var array<string, bool|int|string|null>
     */
    private array $contentAttributes = [];

    /**
     * @var array<string, string|array<string|int, string>>
     */
    private array $rootThemes = [];

    /**
     * @var array<string, string|array<string|int, string>>
     */
    private array $triggerThemes = [];

    /**
     * @var array<string, string|array<string|int, string>>
     */
    private array $contentThemes = [];

    private bool $showCloseButton = true;

    /**
     * @param  string|BackendComponent|array<string|int, string|BackendComponent>  $content
     * @param  string|BackendComponent|array<string|int, string|BackendComponent>|null  $trigger
     * @param  string|BackendComponent|array<string|int, string|BackendComponent>|null  $title
     * @param  string|BackendComponent|array<string|int, string|BackendComponent>|null  $description
     * @param  string|BackendComponent|array<string|int, string|BackendComponent>|null  $footer
     */
    public function __construct(
        private readonly WirekitComponentEnum $root,
        private readonly string|BackendComponent|array $content,
        private readonly string|BackendComponent|array|null $trigger = null,
        private readonly string|BackendComponent|array|null $title = null,
        private readonly string|BackendComponent|array|null $description = null,
        private readonly string|BackendComponent|array|null $footer = null,
        private readonly ThemeManager $themeManager = new LocalThemeManager,
    ) {
        if (! \in_array($this->root, [WirekitComponentEnum::MODAL, WirekitComponentEnum::DRAWER, WirekitComponentEnum::ALERT_DIALOG], true)) {
            throw new InvalidArgumentException(
                'WirekitOverlayUtil only supports MODAL, DRAWER, and ALERT_DIALOG roots.',
            );
        }

        if ($this->root === WirekitComponentEnum::DRAWER && $this->trigger !== null) {
            throw new InvalidArgumentException(
                'WirekitOverlayUtil drawers take no trigger: a drawer trigger is a standalone drawer.trigger component that names the drawer (its `for` prop matches the drawer `name` attribute).',
            );
        }
    }

    /**
     * @param  string|BackendComponent|array<string|int, string|BackendComponent>  $content
     * @param  string|BackendComponent|array<string|int, string|BackendComponent>|null  $trigger
     * @param  string|BackendComponent|array<string|int, string|BackendComponent>|null  $title
     * @param  string|BackendComponent|array<string|int, string|BackendComponent>|null  $description
     * @param  string|BackendComponent|array<string|int, string|BackendComponent>|null  $footer
     */
    public static function make(
        WirekitComponentEnum $root,
        string|BackendComponent|array $content,
        string|BackendComponent|array|null $trigger = null,
        string|BackendComponent|array|null $title = null,
        string|BackendComponent|array|null $description = null,
        string|BackendComponent|array|null $footer = null,
        ThemeManager $themeManager = new LocalThemeManager,
    ): static {
        return new self($root, $content, $trigger, $title, $description, $footer, $themeManager);
    }

    /**
     * @param  array<string, bool|int|string|null>  $attributes
     */
    public function setRootAttributes(array $attributes): static
    {
        $this->rootAttributes = $attributes;

        return $this;
    }

    /**
     * @param  array<string, bool|int|string|null>  $attributes
     */
    public function setTriggerAttributes(array $attributes): static
    {
        $this->triggerAttributes = $attributes;

        return $this;
    }

    /**
     * @param  array<string, bool|int|string|null>  $attributes
     */
    public function setContentAttributes(array $attributes): static
    {
        $this->contentAttributes = $attributes;

        return $this;
    }

    /**
     * @param  array<string, string|array<string|int, string>>  $themes
     */
    public function setRootThemes(array $themes): static
    {
        $this->rootThemes = $themes;

        return $this;
    }

    /**
     * @param  array<string, string|array<string|int, string>>  $themes
     */
    public function setTriggerThemes(array $themes): static
    {
        $this->triggerThemes = $themes;

        return $this;
    }

    /**
     * @param  array<string, string|array<string|int, string>>  $themes
     */
    public function setContentThemes(array $themes): static
    {
        $this->contentThemes = $themes;

        return $this;
    }

    /**
     * Applies to modal and drawer headers. Alert dialogs use action
     * buttons instead and ignore this setting.
     */
    public function setShowCloseButton(bool $show = true): static
    {
        $this->showCloseButton = $show;

        return $this;
    }

    public function getComponent(): BackendComponent
    {
        $component = $this->composeComponent(
            $this->root,
            $this->contents(),
            $this->rootThemes,
            $this->rootAttributes,
        );

        if ($this->trigger !== null) {
            $component->setSlot('trigger', $this->triggerSlot());
        }

        return $component;
    }

    /**
     * @return array<string|int, string|BackendComponent>
     */
    private function contents(): array
    {
        if ($this->root === WirekitComponentEnum::ALERT_DIALOG) {
            return $this->alertContents();
        }

        return $this->panelContents();
    }

    /**
     * @return array<string|int, string|BackendComponent>
     */
    private function panelContents(): array
    {
        $contents = [];

        if ($this->title !== null) {
            $header = $this->composeComponent($this->part('header'), $this->title);

            if (! $this->showCloseButton) {
                $header->setProp('close', false);
            }

            $contents[] = $header;
        }

        $bodyContents = $this->asList($this->content);

        if ($this->description !== null) {
            $bodyContents = [...$this->asList($this->description), ...$bodyContents];
        }

        $contents[] = $this->composeComponent(
            $this->part('body'),
            $bodyContents,
            $this->contentThemes,
            $this->contentAttributes,
        );

        if ($this->footer !== null) {
            $contents[] = $this->composeComponent($this->part('footer'), $this->footer);
        }

        return $contents;
    }

    /**
     * @return array<string|int, string|BackendComponent>
     */
    private function alertContents(): array
    {
        $contents = [];

        if ($this->title !== null) {
            $contents[] = $this->composeComponent(WirekitComponentEnum::ALERT_DIALOG_TITLE, $this->title);
        }

        if ($this->description !== null) {
            $contents[] = $this->composeComponent(WirekitComponentEnum::ALERT_DIALOG_DESCRIPTION, $this->description);
        }

        foreach ($this->asList($this->content) as $item) {
            $contents[] = $item;
        }

        if ($this->footer !== null) {
            $contents[] = $this->composeComponent(WirekitComponentEnum::ALERT_DIALOG_ACTIONS, $this->footer);
        }

        return $contents;
    }

    /**
     * Plain-text triggers become buttons, mirroring the trigger part
     * behaviour of the sibling packages; component triggers pass
     * through as-is.
     *
     * @return array<string|int, BackendComponent>
     */
    private function triggerSlot(): array
    {
        $triggers = [];

        foreach ($this->asList($this->trigger ?? []) as $trigger) {
            if ($trigger instanceof BackendComponent) {
                $triggers[] = $trigger;

                continue;
            }

            $button = (new WirekitBackendComponent(WirekitComponentEnum::BUTTON, $this->themeManager))
                ->setContent($trigger);

            if ($this->triggerThemes) {
                $button->setThemes($this->triggerThemes);
            }

            if ($this->triggerAttributes) {
                $this->setComponentAttributes($button, $this->triggerAttributes);
            }

            $triggers[] = $button;
        }

        return $triggers;
    }

    private function part(string $name): WirekitComponentEnum
    {
        return WirekitComponentEnum::from($this->root->value.'.'.$name);
    }

    /**
     * @param  string|BackendComponent|array<string|int, string|BackendComponent>  $slot
     * @return array<string|int, string|BackendComponent>
     */
    private function asList(string|BackendComponent|array $slot): array
    {
        return \is_array($slot) ? $slot : [$slot];
    }

    /**
     * @param  int|string|BackendComponent|array<int|string, int|string|BackendComponent>  $contents
     * @param  array<string, string|array<string|int, string>>|null  $theme
     * @param  array<string, bool|int|string|null>|null  $attributes
     */
    private function composeComponent(WirekitComponentEnum $name, int|array|string|BackendComponent $contents, ?array $theme = null, ?array $attributes = null): WirekitBackendComponent
    {
        $contents = \is_array($contents) ? $contents : [$contents];

        $component = (new WirekitBackendComponent($name, $this->themeManager))
            ->setContents($contents);

        if ($theme) {
            $component->setThemes($theme);
        }

        if ($attributes) {
            $this->setComponentAttributes($component, $attributes);
        }

        return $component;
    }

    /**
     * Scalar values use the conforming attribute channel, anything richer
     * (booleans, arrays, objects) goes through the mixed content channel.
     *
     * @param  array<string, bool|int|string|null>  $attributes
     */
    private function setComponentAttributes(WirekitBackendComponent $component, array $attributes): void
    {
        foreach ($attributes as $name => $value) {
            if (\is_string($value) || \is_int($value) || $value === null) {
                $component->setAttribute($name, $value);
            } else {
                $component->setProp($name, $value);
            }
        }
    }
}
