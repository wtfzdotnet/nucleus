<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Cache;

use DateInterval;
use Symfony\Component\Cache\Adapter\ArrayAdapter;
use Symfony\Component\Cache\Adapter\TagAwareAdapter;
use Symfony\Component\Cache\Psr16Cache;

final class ArrayCache implements TagAwareCacheInterface
{
    private TagAwareAdapter $adapter;

    private Psr16Cache $psr16;

    public function __construct()
    {
        $this->adapter = new TagAwareAdapter(new ArrayAdapter());
        $this->psr16 = new Psr16Cache($this->adapter);
    }

    /**
     * @param string $key
     * @param mixed $default
     *
     * @psalm-suppress ReservedWord
     */
    public function get($key, $default = null)
    {
        return $this->psr16->get($key, $default);
    }

    /**
     * @param string $key
     * @param mixed $value
     * @param null|DateInterval|int $ttl
     */
    public function set($key, $value, $ttl = null): bool
    {
        return $this->psr16->set($key, $value, $ttl);
    }

    /**
     * @param string $key
     */
    public function delete($key): bool
    {
        return $this->psr16->delete($key);
    }

    public function clear(): bool
    {
        return $this->psr16->clear();
    }

    /**
     * @param mixed $value
     * @param null|DateInterval|int $ttl
     * @param string[] $tags
     *
     * @psalm-suppress InvalidArgument
     */
    public function setWithTags(string $key, $value, $ttl = null, array $tags = []): bool
    {
        $item = $this->adapter->getItem($key);
        $item->set($value);
        $item->expiresAfter($ttl);
        $item->tag($tags);

        return $this->adapter->save($item);
    }

    /**
     * @param string[] $tags
     */
    public function invalidateTags(array $tags): bool
    {
        return $this->adapter->invalidateTags($tags);
    }

    /**
     * @param iterable<mixed> $keys
     * @param mixed $default
     *
     * @return iterable<mixed>
     */
    public function getMultiple($keys, $default = null): iterable
    {
        return $this->psr16->getMultiple($keys, $default);
    }

    /**
     * @param iterable<mixed, mixed> $values
     * @param null|DateInterval|int $ttl
     */
    public function setMultiple($values, $ttl = null): bool
    {
        return $this->psr16->setMultiple($values, $ttl);
    }

    /**
     * @param iterable<mixed> $keys
     */
    public function deleteMultiple($keys): bool
    {
        return $this->psr16->deleteMultiple($keys);
    }

    /**
     * @param string $key
     */
    public function has($key): bool
    {
        return $this->psr16->has($key);
    }
}
