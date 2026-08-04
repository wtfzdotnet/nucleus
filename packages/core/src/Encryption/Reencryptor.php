<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Encryption;

use Wtfzdotnet\Nucleus\Criteria\Criteria;
use Wtfzdotnet\Nucleus\Provider\Provider;
use Wtfzdotnet\Nucleus\Provider\Writer;
use Wtfzdotnet\Nucleus\Registry\SettingRegistry;

final class Reencryptor
{
    private SettingRegistry $registry;
    private Encryptor $encryptor;

    public function __construct(SettingRegistry $registry, Encryptor $encryptor)
    {
        $this->registry = $registry;
        $this->encryptor = $encryptor;
    }

    /**
     * Re-encrypts sensitive setting values matching $criteria using the current key.
     *
     * @return int Number of records re-encrypted
     */
    public function reencrypt(Provider $provider, Writer $writer, ?Criteria $criteria = null): int
    {
        $criteria = $criteria ?? Criteria::create();
        $records = $provider->find($criteria);
        $reencryptedCount = 0;

        foreach ($records as $record) {
            if (!isset($record['setting'], $record['scope'], $record['value'])) {
                continue;
            }

            $settingId = (string) $record['setting'];
            $definition = $this->registry->get($settingId);

            if ($definition === null || !$definition->isSensitive()) {
                continue;
            }

            $context = "{$record['scope']}:{$settingId}";
            $envelope = (string) $record['value'];

            if ($this->encryptor->isEncryptedWithCurrentKey($envelope)) {
                continue;
            }

            $newEnvelope = $this->encryptor->reencrypt($envelope, $context);
            $record['value'] = $newEnvelope;

            $writer->save($record);
            ++$reencryptedCount;
        }

        return $reencryptedCount;
    }
}
