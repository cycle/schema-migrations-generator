<?php

declare(strict_types=1);

namespace Cycle\Schema\Generator\Migrations;

use Cycle\Schema\Generator\Migrations\Tests\Support\FrozenClock;

/**
 * Shadows the global `microtime()` for unqualified calls in the source namespace, so a test can make every call
 * land in the same microsecond. Must be loaded before the first such call: PHP caches the resolved function.
 */
function microtime(bool $as_float = false): string|float
{
    return FrozenClock::$frozen
        ? ($as_float ? 1700000000.0 : '0.00000000 1700000000')
        : \microtime($as_float);
}
