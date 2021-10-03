<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Setting;

use Wtfzdotnet\Nucleus\Collection\Options;

interface Setting
{
    public function getIdentifier(): string;

    public function getLabel(): string;

    public function getValue(): void;

    public function getOptions(): Options;
}
