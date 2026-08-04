<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Setting;

use Wtfzdotnet\Nucleus\Option\OptionProvider;

final class SelectSetting implements Setting
{
    private OptionProvider $optionProvider;
    private bool $multiple;

    public function __construct(OptionProvider $optionProvider, bool $multiple = false)
    {
        $this->optionProvider = $optionProvider;
        $this->multiple = $multiple;
    }

    public function getType(): string
    {
        return $this->multiple ? 'select_multiple' : 'select';
    }

    public function getOptionProvider(): OptionProvider
    {
        return $this->optionProvider;
    }
}
