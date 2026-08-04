<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Setting;

final class BooleanSetting implements Setting
{
    public function getType(): string
    {
        return 'boolean';
    }
}
