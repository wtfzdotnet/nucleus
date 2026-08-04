<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Setting;

/**
 * A pure type descriptor for a setting's value shape - it does not hold a value itself.
 * Resolved values live exclusively on Model\ResolvedSetting.
 */
interface Setting
{
    public function getType(): string;
}
