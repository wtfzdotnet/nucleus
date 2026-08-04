<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Cache;

use Doctrine\Common\Collections\Expr\Comparison;
use Doctrine\Common\Collections\Expr\CompositeExpression;
use Doctrine\Common\Collections\Expr\Expression;
use Doctrine\Common\Collections\Expr\Value;

use function hash;
use function implode;
use function is_array;
use function is_object;
use function is_scalar;
use function ksort;
use function sort;
use function spl_object_hash;
use function var_export;

use Wtfzdotnet\Nucleus\Criteria\Criteria;

final class CacheKeyGenerator
{
    private const PREFIX = 'nckey_';

    public function generate(Criteria $criteria): string
    {
        $serializedExpr = $this->serializeExpression($criteria->getWhereExpression());
        $serializedOrderings = $this->serializeValue($criteria->getOrderings());
        $firstResult = $criteria->getFirstResult() !== null ? (string) $criteria->getFirstResult() : 'null';
        $maxResults = $criteria->getMaxResults() !== null ? (string) $criteria->getMaxResults() : 'null';

        $raw = "expr:{$serializedExpr};order:{$serializedOrderings};offset:{$firstResult};limit:{$maxResults}";

        return self::PREFIX . hash('sha256', $raw);
    }

    private function serializeExpression(?Expression $expr): string
    {
        if ($expr === null) {
            return 'null';
        }

        if ($expr instanceof Comparison) {
            $field = $expr->getField();
            $op = $expr->getOperator();
            $val = $expr->getValue();
            if ($val instanceof Value) {
                $val = $val->getValue();
            }

            return "cmp({$field},{$op}," . $this->serializeValue($val) . ')';
        }

        if ($expr instanceof CompositeExpression) {
            $type = $expr->getType();
            $parts = [];
            foreach ($expr->getExpressionList() as $child) {
                $parts[] = $this->serializeExpression($child);
            }

            return "{$type}(" . implode(',', $parts) . ')';
        }

        return 'expr:' . (is_object($expr) ? spl_object_hash($expr) : var_export($expr, true));
    }

    /**
     * @param mixed $val
     */
    private function serializeValue($val): string
    {
        if ($val === null) {
            return 'null';
        }

        if (is_scalar($val)) {
            return var_export($val, true);
        }

        if (is_array($val)) {
            $isAssoc = false;
            $i = 0;
            foreach ($val as $k => $v) {
                if ($k !== $i) {
                    $isAssoc = true;

                    break;
                }
                ++$i;
            }

            if ($isAssoc) {
                ksort($val);
                $serialized = [];
                foreach ($val as $k => $v) {
                    $serialized[] = $this->serializeValue($k) . '=>' . $this->serializeValue($v);
                }

                return '[' . implode(',', $serialized) . ']';
            }

            $serialized = [];
            foreach ($val as $v) {
                $serialized[] = $this->serializeValue($v);
            }
            sort($serialized);

            return '[' . implode(',', $serialized) . ']';
        }

        if (is_object($val)) {
            return 'obj:' . spl_object_hash($val);
        }

        return var_export($val, true);
    }
}
