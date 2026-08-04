# Validation, Events & Auditing

## Input Validation (`ValidatingWriter`)

Validators implementing `ValidatorInterface` can be attached directly to setting definitions:

```php
use Wtfzdotnet\Nucleus\Validation\RegexValidator;
use Wtfzdotnet\Nucleus\Validation\RangeValidator;

$portDef = new SettingDefinition('server.port', 'Server Port', new IntSetting());
$portDef->addValidator(new RangeValidator(1024, 65535));

$emailDef = new SettingDefinition('user.email', 'Email', new StringSetting());
$emailDef->addValidator(new RegexValidator('/^[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$/i'));
```

Wrapping your writer in `ValidatingWriter` guarantees that invalid inputs throw `ValidationFailed` before persistence.

## PSR-14 Event Dispatching (`EventDispatchingWriter`)

`EventDispatchingWriter` emits lifecycle events on mutations:
- `SettingUpdatedEvent`: Dispatched when a setting value is saved.
- `SettingDeletedEvent`: Dispatched when settings match a deletion criteria.

Compatible with any standard **PSR-14** `Psr\EventDispatcher\EventDispatcherInterface`.

## PSR-3 Audit Logging (`AuditingWriter` & `PsrAuditLogger`)

`AuditingWriter` records `AuditEntry` records on write operations. Sensitive settings (`$def->isSensitive() === true`) are automatically redacted (`***REDACTED***`).

Use `PsrAuditLogger` to bridge entries to Monolog or any PSR-3 `LoggerInterface`:

```php
use Wtfzdotnet\Nucleus\Audit\PsrAuditLogger;
use Wtfzdotnet\Nucleus\Provider\AuditingWriter;

$psrLogger = new Monolog\Logger('audit');
$auditLogger = new PsrAuditLogger($psrLogger);

$writer = new AuditingWriter($innerWriter, $auditLogger, $registry);
```
