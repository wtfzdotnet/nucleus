<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Setting;

use Wtfzdotnet\Nucleus\Collection\Scopes;

interface ScopesLockedSetting
{
    public function lockedForScopes(): Scopes;
}
