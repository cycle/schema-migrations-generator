<?php

declare(strict_types=1);

namespace Cycle\Schema\Generator\Migrations\Tests\Support;

/**
 * Switch for the `microtime()` shadow in `frozen-clock.php`.
 */
final class FrozenClock
{
    public static bool $frozen = false;
}
