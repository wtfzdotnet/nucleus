<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Audit;

use DateTimeImmutable;

final class AuditEntry
{
    private string $action;
    private string $scope;
    private ?string $setting;

    /** @var mixed */
    private $value;
    private DateTimeImmutable $timestamp;

    /**
     * @param mixed $value
     */
    public function __construct(string $action, string $scope, ?string $setting = null, $value = null, ?DateTimeImmutable $timestamp = null)
    {
        $this->action = $action;
        $this->scope = $scope;
        $this->setting = $setting;
        $this->value = $value;
        $this->timestamp = $timestamp ?? new DateTimeImmutable();
    }

    public function getAction(): string
    {
        return $this->action;
    }

    public function getScope(): string
    {
        return $this->scope;
    }

    public function getSetting(): ?string
    {
        return $this->setting;
    }

    /** @return mixed */
    public function getValue()
    {
        return $this->value;
    }

    public function getTimestamp(): DateTimeImmutable
    {
        return $this->timestamp;
    }
}
