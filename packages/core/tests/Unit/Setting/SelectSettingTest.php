<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Tests\Unit\Setting;

use PHPUnit\Framework\TestCase;
use Wtfzdotnet\Nucleus\Collection\Options;
use Wtfzdotnet\Nucleus\Option\OptionProvider;
use Wtfzdotnet\Nucleus\Setting\SelectSetting;

/**
 * @internal
 *
 * @coversNothing
 */
final class SelectSettingTest extends TestCase
{
    public function testSingleSelectType(): void
    {
        $optionProvider = $this->createMock(OptionProvider::class);
        $setting = new SelectSetting($optionProvider);

        self::assertSame('select', $setting->getType());
        self::assertSame($optionProvider, $setting->getOptionProvider());
    }

    public function testMultipleSelectType(): void
    {
        $optionProvider = $this->createMock(OptionProvider::class);
        $setting = new SelectSetting($optionProvider, true);

        self::assertSame('select_multiple', $setting->getType());
    }

    public function testDelegatesOptionsToProvider(): void
    {
        $optionProvider = $this->createMock(OptionProvider::class);
        $options = new Options();
        $optionProvider->method('getOptions')->willReturn($options);

        $setting = new SelectSetting($optionProvider);

        self::assertSame($options, $setting->getOptionProvider()->getOptions());
    }
}
