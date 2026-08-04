<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Setting;

final class IntSetting implements Setting
{
    public function getType(): string
    {
        return 'int';
    }
}
