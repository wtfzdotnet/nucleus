<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Resolver;

use Wtfzdotnet\Nucleus\Rule\Rule;
use Wtfzdotnet\Nucleus\Scope\Scope;

/**
 * The result of a single Resolver::resolve() call. Distinguishes "this resolver abstained"
 * from "this resolver resolved the value to null", and carries enough context (which scope
 * matched, which rule matched, what ancestor scopes had a value) to build an audit trail.
 */
final class Resolution
{
    /** @var mixed */
    private $value;
    private bool $resolved;
    private ?Scope $matchedScope;
    private ?Rule $matchedRule;

    /** @var array<int, array{scope: Scope, value: mixed}> */
    private array $inherited;

    /**
     * @param mixed $value
     * @param array<int, array{scope: Scope, value: mixed}> $inherited
     */
    private function __construct($value, bool $resolved, ?Scope $matchedScope, ?Rule $matchedRule, array $inherited)
    {
        $this->value = $value;
        $this->resolved = $resolved;
        $this->matchedScope = $matchedScope;
        $this->matchedRule = $matchedRule;
        $this->inherited = $inherited;
    }

    /**
     * @param mixed $value
     * @param array<int, array{scope: Scope, value: mixed}> $inherited
     */
    public static function resolved(
        $value,
        ?Scope $matchedScope = null,
        ?Rule $matchedRule = null,
        array $inherited = [],
    ): self {
        return new self($value, true, $matchedScope, $matchedRule, $inherited);
    }

    public static function abstain(): self
    {
        return new self(null, false, null, null, []);
    }

    public function isResolved(): bool
    {
        return $this->resolved;
    }

    /** @return mixed */
    public function getValue()
    {
        return $this->value;
    }

    public function getMatchedScope(): ?Scope
    {
        return $this->matchedScope;
    }

    public function getMatchedRule(): ?Rule
    {
        return $this->matchedRule;
    }

    /** @return array<int, array{scope: Scope, value: mixed}> */
    public function getInherited(): array
    {
        return $this->inherited;
    }
}
