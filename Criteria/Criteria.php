<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Criteria;

use Doctrine\Common\Collections\Criteria as BaseCriteria;

class Criteria extends BaseCriteria
{
    private static ?ExpressionBuilder $expressionBuilder = null;

    public static function create(): Criteria
    {
        return new static();
    }

    /**
     * Returns the expression builder.
     */
    public static function expr(): ExpressionBuilder
    {
        if (self::$expressionBuilder === null) {
            self::$expressionBuilder = new ExpressionBuilder();
        }

        return self::$expressionBuilder;
    }
}
