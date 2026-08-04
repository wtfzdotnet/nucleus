<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Tests\Unit\Provider;

use PHPUnit\Framework\TestCase;
use Psr\SimpleCache\CacheInterface;
use Wtfzdotnet\Nucleus\Cache\ArrayCache;
use Wtfzdotnet\Nucleus\Criteria\Criteria;
use Wtfzdotnet\Nucleus\Provider\CachingWriter;
use Wtfzdotnet\Nucleus\Provider\Writer;

/**
 * @internal
 *
 * @coversNothing
 */
final class CachingWriterTest extends TestCase
{
    public function testSaveClearsUntaggedCache(): void
    {
        $mockCache = $this->createMock(CacheInterface::class);
        $mockCache->expects(self::once())->method('clear');

        $mockWriter = $this->createMock(Writer::class);
        $mockWriter->expects(self::once())->method('save');

        $cachingWriter = new CachingWriter($mockWriter, $mockCache);
        $cachingWriter->save(['scope' => 'default', 'setting' => 'site_name', 'value' => 'New Name']);
    }

    public function testSaveInvalidatesTagAwareCache(): void
    {
        $cache = new ArrayCache();
        $cache->setWithTags('key1', 'val1', 60, ['scope_default']);

        $mockWriter = $this->createMock(Writer::class);
        $mockWriter->expects(self::once())->method('save');

        $cachingWriter = new CachingWriter($mockWriter, $cache);
        $cachingWriter->save(['scope' => 'default', 'setting' => 'site_name', 'value' => 'New Name']);

        self::assertFalse($cache->has('key1'));
    }

    public function testDeleteClearsCache(): void
    {
        $cache = new ArrayCache();
        $cache->set('cached_key', 'cached_value');

        $mockWriter = $this->createMock(Writer::class);
        $mockWriter->expects(self::once())->method('delete');

        $cachingWriter = new CachingWriter($mockWriter, $cache);
        $cachingWriter->delete(Criteria::create());

        self::assertFalse($cache->has('cached_key'));
    }
}
