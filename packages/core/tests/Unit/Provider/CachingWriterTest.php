<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Tests\Unit\Provider;

use PHPUnit\Framework\TestCase;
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
    public function testSaveClearsCache(): void
    {
        $cache = new ArrayCache();
        $cache->set('cached_key', 'cached_value');

        $mockWriter = $this->createMock(Writer::class);
        $mockWriter->expects(self::once())->method('save');

        $cachingWriter = new CachingWriter($mockWriter, $cache);
        $cachingWriter->save(['scope' => 'default', 'setting' => 'site_name', 'value' => 'New Name']);

        self::assertCount(0, $cache->all());
    }

    public function testDeleteClearsCache(): void
    {
        $cache = new ArrayCache();
        $cache->set('cached_key', 'cached_value');

        $mockWriter = $this->createMock(Writer::class);
        $mockWriter->expects(self::once())->method('delete');

        $cachingWriter = new CachingWriter($mockWriter, $cache);
        $cachingWriter->delete(Criteria::create());

        self::assertCount(0, $cache->all());
    }
}
