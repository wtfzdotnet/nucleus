<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Tests\Unit\Provider;

use PHPUnit\Framework\TestCase;
use Wtfzdotnet\Nucleus\Audit\ArrayAuditLogger;
use Wtfzdotnet\Nucleus\Collection\Records;
use Wtfzdotnet\Nucleus\Criteria\Criteria;
use Wtfzdotnet\Nucleus\Definition\SettingDefinition;
use Wtfzdotnet\Nucleus\Provider\ArrayProvider;
use Wtfzdotnet\Nucleus\Provider\AuditingWriter;
use Wtfzdotnet\Nucleus\Registry\SettingRegistry;
use Wtfzdotnet\Nucleus\Setting\StringSetting;

/**
 * @internal
 *
 * @coversNothing
 */
final class AuditingWriterTest extends TestCase
{
    public function testSaveLogsAuditEntryAndRedactsSensitiveValue(): void
    {
        $registry = new SettingRegistry();

        $plainDef = new SettingDefinition('site_name', 'Site Name', new StringSetting());
        $registry->add($plainDef);

        $sensitiveDef = new SettingDefinition('api_secret', 'API Secret', new StringSetting());
        $sensitiveDef->setSensitive(true);
        $registry->add($sensitiveDef);

        $inner = new ArrayProvider(new Records([]));
        $logger = new ArrayAuditLogger();
        $writer = new AuditingWriter($inner, $logger, $registry);

        $writer->save(['scope' => 'default', 'setting' => 'site_name', 'value' => 'Nucleus Store']);
        $writer->save(['scope' => 'default', 'setting' => 'api_secret', 'value' => 'raw_secret_value']);

        $entries = $logger->getEntries();
        self::assertCount(2, $entries);

        self::assertSame('save', $entries[0]->getAction());
        self::assertSame('site_name', $entries[0]->getSetting());
        self::assertSame('Nucleus Store', $entries[0]->getValue());

        self::assertSame('save', $entries[1]->getAction());
        self::assertSame('api_secret', $entries[1]->getSetting());
        self::assertSame('***REDACTED***', $entries[1]->getValue());
    }

    public function testDeleteLogsAuditEntry(): void
    {
        $inner = new ArrayProvider(new Records([]));
        $logger = new ArrayAuditLogger();
        $writer = new AuditingWriter($inner, $logger, new SettingRegistry());

        $writer->delete(Criteria::create());

        $entries = $logger->getEntries();
        self::assertCount(1, $entries);
        self::assertSame('delete', $entries[0]->getAction());
    }
}
