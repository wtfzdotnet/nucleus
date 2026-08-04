<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Tests;

use Wtfzdotnet\Nucleus\Collection\Records;
use Wtfzdotnet\Nucleus\Collection\Rules;
use Wtfzdotnet\Nucleus\Criteria\Criteria;
use Wtfzdotnet\Nucleus\Provider\ArrayProvider;
use Wtfzdotnet\Nucleus\Rule\Rule;
use Wtfzdotnet\Nucleus\Rule\RuleSet;

trait Provider
{
    protected function getFooBarProvider(): ArrayProvider
    {
        return new ArrayProvider(new Records([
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

    protected function getGatewayRoutingRuleProvider(): ArrayProvider
    {
        $ruleSet = new RuleSet(
            new Rules([
                new Rule(Criteria::expr()->gt('amount', 5000), 'gateway_b'),
            ]),
            'gateway_a',
        );

        return new ArrayProvider(new Records([
            ['scope' => 'default', 'setting' => 'payment.gateway_routing.ruleset', 'value' => $ruleSet],
        ]));
    }
}
