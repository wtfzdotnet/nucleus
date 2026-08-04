<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Tests\Unit\Cache;

use function is_array;

use PHPUnit\Framework\TestCase;
use Wtfzdotnet\Nucleus\Cache\ArrayCache;

/**
 * @internal
 *
 * @coversNothing
 */
final class ArrayCacheTest extends TestCase
{
    private ArrayCache $cache;

    protected function setUp(): void
    {
        $this->cache = new ArrayCache();
    }

    public function testSetGetHasDeleteClear(): void
    {
        self::assertFalse($this->cache->has('key1'));
        self::assertNull($this->cache->get('key1'));

        self::assertTrue($this->cache->set('key1', 'value1'));
        self::assertTrue($this->cache->has('key1'));
        self::assertSame('value1', $this->cache->get('key1'));

        self::assertTrue($this->cache->delete('key1'));
        self::assertFalse($this->cache->has('key1'));

        $this->cache->set('k1', 'v1');
        $this->cache->set('k2', 'v2');
        self::assertTrue($this->cache->has('k1'));
        self::assertTrue($this->cache->has('k2'));

        self::assertTrue($this->cache->clear());
        self::assertFalse($this->cache->has('k1'));
        self::assertFalse($this->cache->has('k2'));
    }

    public function testGetMultipleAndSetMultiple(): void
    {
        $this->cache->setMultiple(['a' => 1, 'b' => 2]);
        $res = $this->cache->getMultiple(['a', 'b']);
        $arrayRes = is_array($res) ? $res : iterator_to_array($res);
        self::assertSame(['a' => 1, 'b' => 2], $arrayRes);

        $this->cache->deleteMultiple(['a', 'b']);
        self::assertNull($this->cache->get('a'));
    }

    public function testTtlExpiry(): void
    {
        // Set with 0 TTL - immediate expiry
        $this->cache->set('temp', 'foo', 0);
        self::assertNull($this->cache->get('temp'));
        self::assertFalse($this->cache->has('temp'));
    }
}
