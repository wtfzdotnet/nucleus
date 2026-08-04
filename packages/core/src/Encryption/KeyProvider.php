<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Encryption;

use Wtfzdotnet\Nucleus\Exception\Encryption\UnknownKey;

interface KeyProvider
{
    /**
     * @throws UnknownKey
     */
    public function getCurrentKey(): Key;

    /**
     * @throws UnknownKey
     */
    public function getKey(string $id): Key;
}
