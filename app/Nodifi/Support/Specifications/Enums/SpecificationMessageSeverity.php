<?php

declare(strict_types=1);

namespace App\Nodifi\Support\Specifications\Enums;

enum SpecificationMessageSeverity
{
    case Info;

    case Warning;

    public function isFailure(): bool
    {
        return in_array($this, [
            self::Warning,
        ]);
    }
}
