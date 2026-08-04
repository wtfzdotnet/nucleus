<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Provider;

use Wtfzdotnet\Nucleus\Audit\AuditEntry;
use Wtfzdotnet\Nucleus\Audit\AuditLoggerInterface;
use Wtfzdotnet\Nucleus\Criteria\Criteria;
use Wtfzdotnet\Nucleus\Registry\SettingRegistry;

final class AuditingWriter implements Writer
{
    private Writer $inner;
    private AuditLoggerInterface $logger;
    private SettingRegistry $registry;

    public function __construct(Writer $inner, AuditLoggerInterface $logger, SettingRegistry $registry)
    {
        $this->inner = $inner;
        $this->logger = $logger;
        $this->registry = $registry;
    }

    public function save(array $record): void
    {
        $this->inner->save($record);

        if (isset($record['scope'], $record['setting'])) {
            $settingId = (string) $record['setting'];
            $def = $this->registry->get($settingId);
            $val = ($def !== null && $def->isSensitive()) ? '***REDACTED***' : ($record['value'] ?? null);

            $this->logger->log(new AuditEntry(
                'save',
                (string) $record['scope'],
                $settingId,
                $val,
            ));
        }
    }

    public function delete(Criteria $criteria): void
    {
        $this->inner->delete($criteria);

        $this->logger->log(new AuditEntry('delete', 'criteria_match'));
    }
}
