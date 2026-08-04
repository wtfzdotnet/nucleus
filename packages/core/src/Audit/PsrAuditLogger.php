<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Audit;

use const DATE_ATOM;

use function gettype;
use function is_scalar;

use Psr\Log\LoggerInterface;

use function sprintf;

final class PsrAuditLogger implements AuditLoggerInterface
{
    private LoggerInterface $logger;
    private string $level;

    public function __construct(LoggerInterface $logger, string $level = 'info')
    {
        $this->logger = $logger;
        $this->level = $level;
    }

    public function log(AuditEntry $entry): void
    {
        $this->logger->log($this->level, sprintf(
            'Nucleus Audit [%s] scope=<%s> setting=<%s> value=<%s>',
            $entry->getAction(),
            $entry->getScope(),
            $entry->getSetting() ?? 'ALL',
            is_scalar($entry->getValue()) ? (string) $entry->getValue() : gettype($entry->getValue()),
        ), [
            'action' => $entry->getAction(),
            'scope' => $entry->getScope(),
            'setting' => $entry->getSetting(),
            'value' => $entry->getValue(),
            'timestamp' => $entry->getTimestamp()->format(DATE_ATOM),
        ]);
    }
}
