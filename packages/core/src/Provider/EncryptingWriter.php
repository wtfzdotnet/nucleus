<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Provider;

use Wtfzdotnet\Nucleus\Criteria\Criteria;
use Wtfzdotnet\Nucleus\Encryption\Encryptor;
use Wtfzdotnet\Nucleus\Registry\SettingRegistry;

final class EncryptingWriter implements Writer
{
    private Writer $inner;
    private SettingRegistry $registry;
    private Encryptor $encryptor;

    public function __construct(Writer $inner, SettingRegistry $registry, Encryptor $encryptor)
    {
        $this->inner = $inner;
        $this->registry = $registry;
        $this->encryptor = $encryptor;
    }

    public function save(array $record): void
    {
        if (isset($record['setting'], $record['scope'])) {
            $settingId = (string) $record['setting'];
            $definition = $this->registry->get($settingId);

            if ($definition !== null && $definition->isSensitive()) {
                $context = "{$record['scope']}:{$settingId}";
                $record['value'] = $this->encryptor->encrypt($record['value'], $context);
            }
        }

        $this->inner->save($record);
    }

    public function delete(Criteria $criteria): void
    {
        $this->inner->delete($criteria);
    }
}
