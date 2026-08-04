<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Provider;

use Wtfzdotnet\Nucleus\Collection\Records;
use Wtfzdotnet\Nucleus\Criteria\Criteria;
use Wtfzdotnet\Nucleus\Encryption\Encryptor;
use Wtfzdotnet\Nucleus\Registry\SettingRegistry;

/**
 * MUST wrap a CachingProvider (or raw Provider), never be wrapped BY one, when caching
 * is in use: only the raw ciphertext produced by the inner Provider may ever reach a
 * cache backend - this class's decryption happens on data already past the cache boundary.
 */
final class EncryptingProvider implements Provider
{
    private Provider $inner;
    private SettingRegistry $registry;
    private Encryptor $encryptor;

    public function __construct(Provider $inner, SettingRegistry $registry, Encryptor $encryptor)
    {
        $this->inner = $inner;
        $this->registry = $registry;
        $this->encryptor = $encryptor;
    }

    public function find(Criteria $criteria): Records
    {
        $records = $this->inner->find($criteria);
        $result = [];

        foreach ($records as $record) {
            if (!isset($record['setting'], $record['scope'])) {
                $result[] = $record;

                continue;
            }

            $settingId = (string) $record['setting'];
            $definition = $this->registry->get($settingId);

            if ($definition === null || !$definition->isSensitive()) {
                $result[] = $record;

                continue;
            }

            $context = "{$record['scope']}:{$settingId}";
            $record['value'] = $this->encryptor->decrypt((string) $record['value'], $context);
            $result[] = $record;
        }

        return new Records($result);
    }
}
