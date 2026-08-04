<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Model;

use function get_class;

use Wtfzdotnet\Nucleus\Resolver\Resolver;
use Wtfzdotnet\Nucleus\Rule\Rule;
use Wtfzdotnet\Nucleus\Scope\Scope;

/**
 * The full result of ConfigurationService::get(): the resolved value plus enough of an
 * audit trail (which resolver resolved it, which were tried and declined, which scope/rule
 * matched, what ancestor scopes had a fallback value) for a caller to build UI or logging
 * on top of it without re-deriving any of this.
 */
final class ResolvedSetting
{
    private const REDACTED = '***REDACTED***';

    /** @var mixed */
    private $value;
    private ?Resolver $resolvedBy;

    /** @var Resolver[] */
    private array $attemptedResolvers;
    private ?Scope $matchedScope;
    private ?Rule $matchedRule;

    /** @var array<int, array{scope: Scope, value: mixed}> */
    private array $inherited;
    private bool $sensitive;

    /**
     * $attemptedResolvers are the resolvers tried and declined, in order, before $resolvedBy matched.
     *
     * @param mixed $value
     * @param Resolver[] $attemptedResolvers
     * @param array<int, array{scope: Scope, value: mixed}> $inherited
     */
    public function __construct(
        $value,
        ?Resolver $resolvedBy,
        array $attemptedResolvers = [],
        ?Scope $matchedScope = null,
        ?Rule $matchedRule = null,
        array $inherited = [],
        bool $sensitive = false,
    ) {
        $this->value = $value;
        $this->resolvedBy = $resolvedBy;
        $this->attemptedResolvers = $attemptedResolvers;
        $this->matchedScope = $matchedScope;
        $this->matchedRule = $matchedRule;
        $this->inherited = $inherited;
        $this->sensitive = $sensitive;
    }

    /** @return mixed */
    public function getValue()
    {
        return $this->value;
    }

    public function getResolvedBy(): ?Resolver
    {
        return $this->resolvedBy;
    }

    /** @return Resolver[] */
    public function getAttemptedResolvers(): array
    {
        return $this->attemptedResolvers;
    }

    public function wasResolved(): bool
    {
        return $this->resolvedBy !== null;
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

    public function isSensitive(): bool
    {
        return $this->sensitive;
    }

    /**
     * A redaction-aware export intended for logging/debugging/audit consumption, so call
     * sites doing that kind of output don't have to remember to check isSensitive() themselves.
     *
     * @return array<string, mixed>
     */
    public function toAuditArray(): array
    {
        $inherited = [];
        foreach ($this->inherited as $entry) {
            $inherited[] = [
                'scope' => $entry['scope']->getIdentifier(),
                'value' => $this->sensitive ? self::REDACTED : $entry['value'],
            ];
        }

        return [
            'value' => $this->sensitive ? self::REDACTED : $this->value,
            'resolvedBy' => $this->resolvedBy !== null ? get_class($this->resolvedBy) : null,
            'matchedScope' => $this->matchedScope !== null ? $this->matchedScope->getIdentifier() : null,
            'inherited' => $inherited,
        ];
    }
}
