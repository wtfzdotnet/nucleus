<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Intl\Country\Tests;

use PHPUnit\Framework\TestCase;
use Wtfzdotnet\Nucleus\Collection\Contexts;
use Wtfzdotnet\Nucleus\Context\LocaleContext;
use Wtfzdotnet\Nucleus\Intl\Country\CountryOptionProvider;

/**
 * @internal
 *
 * @coversNothing
 */
final class CountryOptionProviderTest extends TestCase
{
    public function testDefaultsToEnglishLabelsWithoutLocaleContext(): void
    {
        $provider = new CountryOptionProvider();

        $options = $provider->getOptions();

        $match = null;
        foreach ($options as $option) {
            if ($option->getValue() === 'NL') {
                $match = $option;

                break;
            }
        }

        self::assertNotNull($match);
        self::assertSame('Netherlands', $match->getLabel());
    }

    public function testLocalizesLabelsWithLocaleContext(): void
    {
        $provider = new CountryOptionProvider();
        $contexts = new Contexts([new LocaleContext('nl')]);

        $options = $provider->getOptions($contexts);

        $match = null;
        foreach ($options as $option) {
            if ($option->getValue() === 'NL') {
                $match = $option;

                break;
            }
        }

        self::assertNotNull($match);
        self::assertSame('Nederland', $match->getLabel());
    }
}
