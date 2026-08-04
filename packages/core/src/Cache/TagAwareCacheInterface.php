<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Cache;

use DateInterval;
use Psr\SimpleCache\CacheInterface;

interface TagAwareCacheInterface extends CacheInterface
{
    /**
     * @param mixed $value
     * @param null|DateInterval|int $ttl
     * @param string[] $tags
     */
    public function setWithTags(string $key, $value, $ttl = null, array $tags = []): bool;

    /**
     * Evicts all cache entries associated with any of the specified tags.
     *
     * @param string[] $tags
     */
    public function invalidateTags(array $tags): bool;
}
