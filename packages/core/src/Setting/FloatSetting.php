<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Setting;

final class FloatSetting implements Setting
{
    public function getType(): string
    {
        return 'float';
    }
}
