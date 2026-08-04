<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Audit;

interface AuditLoggerInterface
{
    public function log(AuditEntry $entry): void;
}
