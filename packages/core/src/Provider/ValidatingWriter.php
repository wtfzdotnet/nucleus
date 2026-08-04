<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Provider;

use Wtfzdotnet\Nucleus\Criteria\Criteria;
use Wtfzdotnet\Nucleus\Exception\Validation\ValidationFailed;
use Wtfzdotnet\Nucleus\Registry\SettingRegistry;

final class ValidatingWriter implements Writer
{
    private Writer $inner;
    private SettingRegistry $registry;

    public function __construct(Writer $inner, SettingRegistry $registry)
    {
        $this->inner = $inner;
        $this->registry = $registry;
    }

    public function save(array $record): void
    {
        if (isset($record['setting'])) {
            $settingId = (string) $record['setting'];
            $definition = $this->registry->get($settingId);

            if ($definition !== null) {
                $value = $record['value'] ?? null;
                foreach ($definition->getValidators() as $validator) {
                    if (!$validator->validate($value)) {
                        throw ValidationFailed::forSetting($settingId, $validator->getErrorMessage($settingId));
                    }
                }
            }
        }

        $this->inner->save($record);
    }

    public function delete(Criteria $criteria): void
    {
        $this->inner->delete($criteria);
    }
}
