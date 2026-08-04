<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Tests\Unit\Provider;

use PHPUnit\Framework\TestCase;
use Wtfzdotnet\Nucleus\Cache\ArrayCache;
use Wtfzdotnet\Nucleus\Collection\Records;
use Wtfzdotnet\Nucleus\Criteria\Criteria;
use Wtfzdotnet\Nucleus\Provider\CachingProvider;
use Wtfzdotnet\Nucleus\Provider\Provider;

/**
 * @internal
 *
 * @coversNothing
 */
final class CachingProviderTest extends TestCase
{
    public function testFindCachesResultOnFirstCallAndHitsCacheOnSecondCall(): void
    {
        $criteria = Criteria::create();
        $criteria->andWhere(Criteria::expr()->eq('setting', 'site_name'));

        $records = new Records([
            ['scope' => 'default', 'setting' => 'site_name', 'value' => 'Nucleus Shop'],
        ]);

        $mockInner = $this->createMock(Provider::class);
        $mockInner->expects(self::once())
            ->method('find')
            ->with($criteria)
            ->willReturn($records)
        ;

        $cache = new ArrayCache();
        $cachingProvider = new CachingProvider($mockInner, $cache, 60);

        // First call: cache miss, inner provider invoked
        $res1 = $cachingProvider->find($criteria);
        self::assertEquals($records->toArray(), $res1->toArray());

        // Second call: cache hit, inner provider NOT invoked again
        $res2 = $cachingProvider->find($criteria);
        self::assertEquals($records->toArray(), $res2->toArray());
    }
}
