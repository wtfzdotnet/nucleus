<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Provider;

use Psr\SimpleCache\CacheInterface;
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
        $this->cache->clear();
    }

    public function delete(Criteria $criteria): void
    {
        $this->inner->delete($criteria);
        $this->cache->clear();
    }
}
