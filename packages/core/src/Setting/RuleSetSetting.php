<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Setting;

final class RuleSetSetting implements Setting
{
    public function getType(): string
    {
        return 'ruleset';
    }
}
