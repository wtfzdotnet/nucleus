<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Tests\Unit\Provider;

use PHPUnit\Framework\TestCase;
use Wtfzdotnet\Nucleus\Collection\Records;
use Wtfzdotnet\Nucleus\Criteria\Criteria;
use Wtfzdotnet\Nucleus\Definition\SettingDefinition;
use Wtfzdotnet\Nucleus\Exception\Validation\ValidationFailed;
use Wtfzdotnet\Nucleus\Provider\ArrayProvider;
use Wtfzdotnet\Nucleus\Provider\ValidatingWriter;
use Wtfzdotnet\Nucleus\Registry\SettingRegistry;
use Wtfzdotnet\Nucleus\Setting\IntSetting;
use Wtfzdotnet\Nucleus\Setting\StringSetting;
use Wtfzdotnet\Nucleus\Validation\RangeValidator;
use Wtfzdotnet\Nucleus\Validation\RegexValidator;

/**
 * @internal
 *
 * @coversNothing
 */
final class ValidatingWriterTest extends TestCase
{
    private SettingRegistry $registry;

    protected function setUp(): void
    {
        $this->registry = new SettingRegistry();

        $portDef = new SettingDefinition('server.port', 'Server Port', new IntSetting());
        $portDef->addValidator(new RangeValidator(1024, 65535));
        $this->registry->add($portDef);

        $codeDef = new SettingDefinition('promo.code', 'Promo Code', new StringSetting());
        $codeDef->addValidator(new RegexValidator('/^[A-Z0-9]{5,10}$/'));
        $this->registry->add($codeDef);
    }

    public function testSavePassesWhenValidationSucceeds(): void
    {
        $inner = new ArrayProvider(new Records([]));
        $writer = new ValidatingWriter($inner, $this->registry);

        $writer->save(['scope' => 'default', 'setting' => 'server.port', 'value' => 8080]);
        $writer->save(['scope' => 'default', 'setting' => 'promo.code', 'value' => 'SAVE2026']);

        self::assertCount(2, $inner->find(Criteria::create()));
    }

    public function testSaveThrowsWhenRangeValidationFails(): void
    {
        $inner = new ArrayProvider(new Records([]));
        $writer = new ValidatingWriter($inner, $this->registry);

        $this->expectException(ValidationFailed::class);
        $writer->save(['scope' => 'default', 'setting' => 'server.port', 'value' => 80]);
    }

    public function testSaveThrowsWhenRegexValidationFails(): void
    {
        $inner = new ArrayProvider(new Records([]));
        $writer = new ValidatingWriter($inner, $this->registry);

        $this->expectException(ValidationFailed::class);
        $writer->save(['scope' => 'default', 'setting' => 'promo.code', 'value' => 'invalid-code!']);
    }
}
