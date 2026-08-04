<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Tests\Integration\Scenarios;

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
final class UserProfileAndLocalePreferencesTest extends TestCase
{
    public function testUserProfileValidationAndLocalePreferences(): void
    {
        $registry = new SettingRegistry();

        $emailDef = new SettingDefinition('user.email', 'Email Address', new StringSetting());
        $emailDef->addValidator(new RegexValidator('/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/'));
        $registry->add($emailDef);

        $ageDef = new SettingDefinition('user.age', 'User Age', new IntSetting());
        $ageDef->addValidator(new RangeValidator(18, 120));
        $registry->add($ageDef);

        $backingStore = new ArrayProvider(new Records([]));
        $writer = new ValidatingWriter($backingStore, $registry);

        // 1. Valid user profile write succeeds
        $writer->save(['scope' => 'user_42', 'setting' => 'user.email', 'value' => 'john.doe@example.com']);
        $writer->save(['scope' => 'user_42', 'setting' => 'user.age', 'value' => 30]);

        self::assertCount(2, $backingStore->find(Criteria::create()));

        // 2. Underage user fails range validation
        $this->expectException(ValidationFailed::class);
        $writer->save(['scope' => 'user_99', 'setting' => 'user.age', 'value' => 15]);
    }
}
