<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Tests;

use Wtfzdotnet\Nucleus\Collection\Settings;
use Wtfzdotnet\Nucleus\Provider\ArrayProvider;

trait Provider
{
    protected function getFooBarProvider(): ArrayProvider
    {
        return new ArrayProvider(new Settings([
            ['scope' => 'default', 'setting' => 'foobaz', 'value' => 'barbar'],
            ['scope' => 'default', 'setting' => 'foo', 'value' => 'bar'],
            ['scope' => 'default', 'setting' => 'scope_specific_setting', 'value' => 0],
            ['scope' => 'website', 'setting' => 'foobaz', 'value' => 'bazbar'],
            ['scope' => 'website', 'setting' => 'foo', 'value' => 'baz'],
            ['scope' => 'website', 'setting' => 'scope_specific_setting', 'value' => 1],
            ['scope' => 'view', 'setting' => 'foo', 'value' => 'bazbaz'],
            ['scope' => 'view', 'setting' => 'foobaz', 'value' => 'bazbar'],
        ]));
    }
}
