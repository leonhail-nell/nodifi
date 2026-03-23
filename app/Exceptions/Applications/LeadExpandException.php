<?php

declare(strict_types=1);

namespace App\Exceptions\Applications;

final class LeadExpandException extends ApplicationException
{
    public static function insufficientData(string $missingFields): self
    {
        return new self(
            "Expansion failed. Lead data insufficient. (Missing required field: {$missingFields})",
            422,
        );
    }

    public static function noApplicationAssociated(int|string $leadId): self
    {
        return new self(
            "Application for lead `{$leadId}` does not exist.",
            422,
        );
    }
}
