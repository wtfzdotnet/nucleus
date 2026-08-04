<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Provider;

use function array_unique;
use function is_array;

use Psr\SimpleCache\CacheInterface;
use Wtfzdotnet\Nucleus\Cache\CacheKeyGenerator;
use Wtfzdotnet\Nucleus\Cache\TagAwareCacheInterface;
use Wtfzdotnet\Nucleus\Collection\Records;
use Wtfzdotnet\Nucleus\Criteria\Criteria;

final class CachingProvider implements Provider
{
    private Provider $inner;
    private CacheInterface $cache;
    private int $ttl;
    private CacheKeyGenerator $keys;

    public function __construct(
        Provider $inner,
        CacheInterface $cache,
        int $ttl = 60,
        ?CacheKeyGenerator $keys = null
    ) {
        $this->inner = $inner;
        $this->cache = $cache;
        $this->ttl = $ttl;
        $this->keys = $keys ?? new CacheKeyGenerator();
    }

    public function find(Criteria $criteria): Records
    {
        $key = $this->keys->generate($criteria);
        $cached = $this->cache->get($key);

        if (is_array($cached)) {
            return new Records($cached);
        }

        $records = $this->inner->find($criteria);
        $arrayRecords = $records->toArray();

        if ($this->cache instanceof TagAwareCacheInterface) {
            $tags = [];
            foreach ($arrayRecords as $rec) {
                if (isset($rec['scope'])) {
                    $tags[] = "scope:{$rec['scope']}";
                }
                if (isset($rec['setting'])) {
                    $tags[] = "setting:{$rec['setting']}";
                }
            }
            $this->cache->setWithTags($key, $arrayRecords, $this->ttl, array_unique($tags));
        } else {
            $this->cache->set($key, $arrayRecords, $this->ttl);
        }

        return $records;
    }
}
