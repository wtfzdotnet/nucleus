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
final class PdoProviderTest extends TestCase
{
    private PDO $pdo;
    private PdoProvider $provider;

    protected function setUp(): void
    {
        $this->pdo = new PDO('sqlite::memory:');
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $this->provider = new PdoProvider($this->pdo, 'nucleus_settings');
        $this->provider->createTableSchema();
    }

    public function testSaveAndFindAndDelete(): void
    {
        $this->provider->save(['scope' => 'default', 'setting' => 'site_title', 'value' => 'My Nucleus Site']);
        $this->provider->save(['scope' => 'website', 'setting' => 'site_title', 'value' => 'Website Specific']);

        $allRecords = $this->provider->find(Criteria::create());
        self::assertCount(2, $allRecords);

        // Filter by scope IN ('website')
        $crit = Criteria::create()->andWhere(Criteria::expr()->in('scope', ['website']));
        $webRecords = $this->provider->find($crit);
        self::assertCount(1, $webRecords);
        self::assertSame('Website Specific', $webRecords->first()['value']);

        // Delete website scope setting
        $this->provider->delete($crit);
        self::assertCount(1, $this->provider->find(Criteria::create()));

        // Delete all
        $this->provider->delete(Criteria::create());
        self::assertCount(0, $this->provider->find(Criteria::create()));
    }

    public function testUpsertOverwritesExistingRecord(): void
    {
        $this->provider->save(['scope' => 'default', 'setting' => 'theme', 'value' => 'light']);
        $this->provider->save(['scope' => 'default', 'setting' => 'theme', 'value' => 'dark']);

        $records = $this->provider->find(Criteria::create());
        self::assertCount(1, $records);
        self::assertSame('dark', $records->first()['value']);
    }
}
