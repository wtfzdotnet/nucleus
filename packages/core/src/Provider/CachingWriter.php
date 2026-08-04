<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Provider;

use Psr\SimpleCache\CacheInterface;
use Wtfzdotnet\Nucleus\Cache\TagAwareCacheInterface;
use Wtfzdotnet\Nucleus\Criteria\Criteria;

final class CachingWriter implements Writer
{
    private Writer $inner;
    private CacheInterface $cache;

    public function __construct(Writer $inner, CacheInterface $cache)
    {
        $this->inner = $inner;
        $this->cache = $cache;
    }

    public function save(array $record): void
    {
        $this->inner->save($record);

        if (
            $this->cache instanceof TagAwareCacheInterface
            && isset($record['scope'], $record['setting'])
        ) {
            $this->cache->invalidateTags([
                "scope:{$record['scope']}",
                "setting:{$record['setting']}",
            ]);
        } else {
            $this->cache->clear();
        }
    }

    public function delete(Criteria $criteria): void
    {
        $this->inner->delete($criteria);
        $this->cache->clear();
    }
}
