<?php

declare(strict_types=1);

namespace Juaniquillo\WirekitBackendComponents\Factories;

use BackedEnum;
use Illuminate\Contracts\Support\Htmlable;
use Juaniquillo\BackendComponents\Contracts\StaticFactory;
use Juaniquillo\BaseBackendComponent\Contracts\CompoundComponent;
use Juaniquillo\WirekitBackendComponents\WirekitBackendComponent;

class WirekitComponentFactory implements StaticFactory
{
    public static function make(string|BackedEnum $name): Htmlable|CompoundComponent
    {
        return new WirekitBackendComponent($name);
    }
}
