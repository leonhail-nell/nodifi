<?php

declare(strict_types=1);

namespace App\Enablement\Enums;

use App\Nodifi\Enum\Values\ApplicationStatus;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum CoPilotStatus: string
{
    case NotSubmitted = 'Not Submitted';

    case Submitted = 'Submitted';

    case Approved = 'Approved';

    case Committed = 'Committed';

    case ClosedLost = 'Closed Lost';

    case ClosedWon = 'Closed Won';

    public static function fromApplicationStatus(ApplicationStatus $status): self
    {
        return match ($status) {
            ApplicationStatus::approved() => self::Approved,
            ApplicationStatus::committed() => self::Committed,
            ApplicationStatus::closedLost() => self::ClosedLost,
            ApplicationStatus::closedWon() => self::ClosedWon,
            ApplicationStatus::draft() => self::NotSubmitted,
            ApplicationStatus::review() => self::Submitted,
            ApplicationStatus::submitted() => self::Submitted,
            default => self::NotSubmitted,
        };
    }
}
