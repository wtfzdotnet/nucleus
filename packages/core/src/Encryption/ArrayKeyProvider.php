<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Encryption;

use Wtfzdotnet\Nucleus\Exception\Encryption\UnknownKey;

final class ArrayKeyProvider implements KeyProvider
{
    /**
     * @var array<string, Key>
     */
    private array $keys = [];

    private string $currentKeyId;

    /**
     * @param Key[] $keys
     */
    public function __construct(array $keys, string $currentKeyId)
    {
        foreach ($keys as $key) {
            $this->keys[$key->getId()] = $key;
        }

        if (!isset($this->keys[$currentKeyId])) {
            throw UnknownKey::forId($currentKeyId);
        }

        $this->currentKeyId = $currentKeyId;
    }

    public function getCurrentKey(): Key
    {
        return $this->keys[$this->currentKeyId];
    }

    public function getKey(string $id): Key
    {
        if (!isset($this->keys[$id])) {
            throw UnknownKey::forId($id);
        }

        return $this->keys[$id];
    }
}
