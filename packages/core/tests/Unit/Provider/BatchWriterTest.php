<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Tests\Unit\Provider;

use PDO;
use PHPUnit\Framework\TestCase;
use Wtfzdotnet\Nucleus\Criteria\Criteria;
use Wtfzdotnet\Nucleus\Provider\PdoProvider;

/**
 * @internal
 *
 * @coversNothing
 */
final class BatchWriterTest extends TestCase
{
    public function testSaveMultiplePersistsAllRecordsInSingleBatch(): void
    {
        $pdo = new PDO('sqlite::memory:');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $provider = new PdoProvider($pdo, 'nucleus_settings');
        $provider->createTableSchema();

        $records = [
            ['scope' => 'default', 'setting' => 'currency', 'value' => 'USD'],
            ['scope' => 'default', 'setting' => 'timezone', 'value' => 'UTC'],
            ['scope' => 'website', 'setting' => 'currency', 'value' => 'EUR'],
        ];

        $provider->saveMultiple($records);

        $found = $provider->find(Criteria::create());
        self::assertCount(3, $found);
    }
}
