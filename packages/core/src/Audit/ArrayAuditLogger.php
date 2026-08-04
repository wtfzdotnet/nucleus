<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Audit;

final class ArrayAuditLogger implements AuditLoggerInterface
{
    /** @var AuditEntry[] */
    private array $entries = [];

    public function log(AuditEntry $entry): void
    {
        $this->entries[] = $entry;
    }

    /** @return AuditEntry[] */
    public function getEntries(): array
    {
        return $this->entries;
    }
}
