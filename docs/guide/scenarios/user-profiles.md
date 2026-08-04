# Scenario: User Profiles & Preference Validation

This scenario demonstrates input validation rules enforced on user profile settings.

```php
use Wtfzdotnet\Nucleus\Definition\SettingDefinition;
use Wtfzdotnet\Nucleus\Exception\Validation\ValidationFailed;
use Wtfzdotnet\Nucleus\Provider\ArrayProvider;
use Wtfzdotnet\Nucleus\Provider\ValidatingWriter;
use Wtfzdotnet\Nucleus\Registry\SettingRegistry;
use Wtfzdotnet\Nucleus\Setting\IntSetting;
use Wtfzdotnet\Nucleus\Setting\StringSetting;
use Wtfzdotnet\Nucleus\Validation\RangeValidator;
use Wtfzdotnet\Nucleus\Validation\RegexValidator;

$registry = new SettingRegistry();

$emailDef = new SettingDefinition('user.email', 'Email Address', new StringSetting());
$emailDef->addValidator(new RegexValidator('/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/'));
$registry->add($emailDef);

$ageDef = new SettingDefinition('user.age', 'User Age', new IntSetting());
$ageDef->addValidator(new RangeValidator(18, 120));
$registry->add($ageDef);

$writer = new ValidatingWriter(new ArrayProvider(new Records([])), $registry);

// 1. Valid user profile write succeeds
$writer->save(['scope' => 'user_42', 'setting' => 'user.email', 'value' => 'john.doe@example.com']);
$writer->save(['scope' => 'user_42', 'setting' => 'user.age', 'value' => 30]);

// 2. Underage user throws ValidationFailed exception!
try {
    $writer->save(['scope' => 'user_99', 'setting' => 'user.age', 'value' => 15]);
} catch (ValidationFailed $e) {
    // "Validation failed for setting <user.age>: Value must be within range [18, 120]."
}
```
