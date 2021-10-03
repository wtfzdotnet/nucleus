<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Setting;

use Wtfzdotnet\Nucleus\Collection\Options;

class DefaultSetting implements Setting
{
    public function __construct(array $data)
    {
        $this->value = $data['value'];
    }

    public function getIdentifier(): string
    {
        // TODO: Implement getIdentifier() method.
    }

    public function getLabel(): string
    {
        // TODO: Implement getLabel() method.
    }

    public function getOptions(): Options
    {
        // TODO: Implement getOptions() method.
    }

    public function getValue()
    {
        return $this->value;
    }
}
