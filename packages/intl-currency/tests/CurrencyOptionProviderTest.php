<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Intl\Currency\Tests;

use PHPUnit\Framework\TestCase;
use Wtfzdotnet\Nucleus\Collection\Contexts;
use Wtfzdotnet\Nucleus\Context\LocaleContext;
use Wtfzdotnet\Nucleus\Intl\Currency\CurrencyOptionProvider;

/**
 * @internal
 *
 * @coversNothing
 */
final class CurrencyOptionProviderTest extends TestCase
{
    public function testDefaultsToEnglishLabelsWithoutLocaleContext(): void
    {
        $provider = new CurrencyOptionProvider();

        $options = $provider->getOptions();

        $match = null;
        foreach ($options as $option) {
            if ($option->getValue() === 'EUR') {
                $match = $option;

                break;
            }
        }

        self::assertNotNull($match);
        self::assertSame('Euro', $match->getLabel());
    }

    public function testLocalizesLabelsWithLocaleContext(): void
    {
        $provider = new CurrencyOptionProvider();
        $contexts = new Contexts([new LocaleContext('nl')]);

        $options = $provider->getOptions($contexts);

        $match = null;
        foreach ($options as $option) {
            if ($option->getValue() === 'EUR') {
                $match = $option;

                break;
            }
        }

        self::assertNotNull($match);
        self::assertSame('Euro', $match->getLabel());
    }
}
