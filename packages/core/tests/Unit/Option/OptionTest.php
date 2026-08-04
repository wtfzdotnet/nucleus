<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Tests\Unit\Option;

use PHPUnit\Framework\TestCase;
use Wtfzdotnet\Nucleus\Option\Option;

/**
 * @internal
 *
 * @coversNothing
 */
final class OptionTest extends TestCase
{
    public function testGetters(): void
    {
        $option = new Option('EUR', 'Euro');

        self::assertSame('EUR', $option->getValue());
        self::assertSame('Euro', $option->getLabel());
    }
}
