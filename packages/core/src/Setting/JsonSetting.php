<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Setting;

final class JsonSetting implements Setting
{
    public function getType(): string
    {
        return 'json';
    }
}
