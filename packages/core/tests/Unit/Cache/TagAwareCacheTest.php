<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Tests\Unit\Cache;

use PHPUnit\Framework\TestCase;
use Wtfzdotnet\Nucleus\Cache\ArrayCache;
use Wtfzdotnet\Nucleus\Collection\Records;
use Wtfzdotnet\Nucleus\Criteria\Criteria;
use Wtfzdotnet\Nucleus\Provider\ArrayProvider;
use Wtfzdotnet\Nucleus\Provider\CachingProvider;
use Wtfzdotnet\Nucleus\Provider\CachingWriter;

/**
 * @internal
 *
 * @coversNothing
 */
final class TagAwareCacheTest extends TestCase
{
    public function testTagAwareCacheInvalidatesOnlyMatchingTags(): void
    {
        $cache = new ArrayCache();
        $cache->setWithTags('k1', 'val1', 60, ['scope:org1', 'setting:theme']);
        $cache->setWithTags('k2', 'val2', 60, ['scope:org2', 'setting:theme']);

        self::assertTrue($cache->has('k1'));
        self::assertTrue($cache->has('k2'));

        // Invalidate only org1
        $cache->invalidateTags(['scope:org1']);

        self::assertFalse($cache->has('k1'));
        self::assertTrue($cache->has('k2'));
    }

    public function testCachingWriterUsesTagAwareInvalidationWhenSupported(): void
    {
        $backingStore = new ArrayProvider(new Records([
            ['scope' => 'org1', 'setting' => 'theme', 'value' => 'dark'],
            ['scope' => 'org2', 'setting' => 'font', 'value' => 'inter'],
        ]));

        $cache = new ArrayCache();
        $cachingProvider = new CachingProvider($backingStore, $cache, 60);
        $cachingWriter = new CachingWriter($backingStore, $cache);

        $crit1 = Criteria::create()->andWhere(Criteria::expr()->eq('scope', 'org1'));
        $crit2 = Criteria::create()->andWhere(Criteria::expr()->eq('scope', 'org2'));

        // Populate cache for both scopes
        $cachingProvider->find($crit1);
        $cachingProvider->find($crit2);

        self::assertCount(2, $cache->all());

        // Update org1
        $cachingWriter->save(['scope' => 'org1', 'setting' => 'theme', 'value' => 'blue']);

        // org1 is invalidated, but org2 remains in cache!
        self::assertCount(1, $cache->all());
    }
}
