<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Context;

/**
 * Carries the runtime data a RuleResolver's rule conditions are evaluated against
 * (e.g. transaction amount, or another setting's already-resolved value).
 */
final class SubjectContext implements Context
{
    /** @var array<string,mixed>|object */
    private $subject;

    /** @param array<string,mixed>|object $subject */
    public function __construct($subject)
    {
        $this->subject = $subject;
    }

    /** @return array<string,mixed>|object */
    public function getSubject()
    {
        return $this->subject;
    }
}
