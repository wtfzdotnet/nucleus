<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Tests\Unit\Audit;

use PHPUnit\Framework\TestCase;
use Psr\Log\LoggerInterface;
use Wtfzdotnet\Nucleus\Audit\AuditEntry;
use Wtfzdotnet\Nucleus\Audit\PsrAuditLogger;

/**
 * @internal
 *
 * @coversNothing
 */
final class PsrAuditLoggerTest extends TestCase
{
    public function testDelegatesLogToPsrLogger(): void
    {
        $mockLogger = $this->createMock(LoggerInterface::class);
        $mockLogger->expects(self::once())
            ->method('log')
            ->with(
                'info',
                self::stringContains('save'),
                self::callback(static function (array $context) {
                    return $context['action'] === 'save' && $context['setting'] === 'theme';
                }),
            )
        ;

        $auditLogger = new PsrAuditLogger($mockLogger);
        $entry = new AuditEntry('save', 'default', 'theme', 'dark');
        $auditLogger->log($entry);
    }
}
