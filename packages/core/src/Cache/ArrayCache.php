<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Cache;

use DateInterval;
use DateTime;
use InvalidArgumentException;

use function is_int;
use function is_string;
use function microtime;

use Psr\SimpleCache\InvalidArgumentException as PsrInvalidArgumentException;

final class ArrayCache implements TagAwareCacheInterface
{
    /**
     * @var array<string, array{value: mixed, expiresAt: ?float}>
     */
    private array $storage = [];

    /**
     * @var array<string, array<string, bool>>
     */
    private array $tagIndex = [];

    /**
     * @param string $key
     * @param mixed $default
     *
     * @return mixed
     */
    public function get($key, $default = null)
    {
        $this->validateKey($key);

        if (!isset($this->storage[$key])) {
            return $default;
        }

        $entry = $this->storage[$key];
        if ($entry['expiresAt'] !== null && microtime(true) >= $entry['expiresAt']) {
            unset($this->storage[$key]);

            return $default;
        }

        return $entry['value'];
    }

    /**
     * @param string $key
     * @param mixed $value
     * @param null|DateInterval|int $ttl
     */
    public function set($key, $value, $ttl = null): bool
    {
        $this->validateKey($key);

        $expiresAt = $this->calculateExpiry($ttl);
        if ($expiresAt !== null && microtime(true) >= $expiresAt) {
            unset($this->storage[$key]);

            return true;
        }

        $this->storage[$key] = [
            'value' => $value,
            'expiresAt' => $expiresAt,
        ];

        return true;
    }

    /**
     * @param string $key
     */
    public function delete($key): bool
    {
        $this->validateKey($key);

        unset($this->storage[$key]);

        return true;
    }

    public function clear(): bool
    {
        $this->storage = [];
        $this->tagIndex = [];

        return true;
    }

    /**
     * @param mixed $value
     * @param null|DateInterval|int $ttl
     * @param string[] $tags
     */
    public function setWithTags(string $key, $value, $ttl = null, array $tags = []): bool
    {
        $this->set($key, $value, $ttl);

        foreach ($tags as $tag) {
            $this->tagIndex[$tag][$key] = true;
        }

        return true;
    }

    /**
     * @param string[] $tags
     */
    public function invalidateTags(array $tags): bool
    {
        foreach ($tags as $tag) {
            if (isset($this->tagIndex[$tag])) {
                foreach ($this->tagIndex[$tag] as $key => $_) {
                    unset($this->storage[$key]);
                }
                unset($this->tagIndex[$tag]);
            }
        }

        return true;
    }

    /**
     * @param iterable $keys
     * @param mixed $default
     *
     * @return array<string, mixed>
     */
    public function getMultiple($keys, $default = null): array
    {
        $result = [];
        foreach ($keys as $key) {
            $result[(string) $key] = $this->get((string) $key, $default);
        }

        return $result;
    }

    /**
     * @param iterable $values
     * @param null|DateInterval|int $ttl
     */
    public function setMultiple($values, $ttl = null): bool
    {
        $success = true;
        foreach ($values as $key => $value) {
            if (!$this->set((string) $key, $value, $ttl)) {
                $success = false;
            }
        }

        return $success;
    }

    /**
     * @param iterable $keys
     */
    public function deleteMultiple($keys): bool
    {
        $success = true;
        foreach ($keys as $key) {
            if (!$this->delete((string) $key)) {
                $success = false;
            }
        }

        return $success;
    }

    /**
     * @param string $key
     */
    public function has($key): bool
    {
        return $this->get($key, $this) !== $this;
    }

    /**
     * Helper for inspecting internal raw cache contents in tests/verification.
     *
     * @return array<string, mixed>
     */
    public function all(): array
    {
        $now = microtime(true);
        $result = [];

        foreach ($this->storage as $key => $entry) {
            if ($entry['expiresAt'] === null || $now < $entry['expiresAt']) {
                $result[$key] = $entry['value'];
            }
        }

        return $result;
    }

    /**
     * @param mixed $key
     */
    private function validateKey($key): void
    {
        if (!is_string($key) || $key === '') {
            throw new class('Cache key must be a non-empty string.') extends InvalidArgumentException implements PsrInvalidArgumentException {};
        }
    }

    /**
     * @param null|DateInterval|int $ttl
     */
    private function calculateExpiry($ttl): ?float
    {
        if ($ttl === null) {
            return null;
        }

        if (is_int($ttl)) {
            return microtime(true) + (float) $ttl;
        }

        if ($ttl instanceof DateInterval) {
            $now = new DateTime();
            $then = (clone $now)->add($ttl);

            return microtime(true) + (float) ($then->getTimestamp() - $now->getTimestamp());
        }

        throw new class('TTL must be an int, DateInterval, or null.') extends InvalidArgumentException implements PsrInvalidArgumentException {};
    }
}
