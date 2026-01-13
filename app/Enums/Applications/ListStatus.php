<?php

declare(strict_types=1);

namespace App\Enums\Applications;

use App\Nodifi\Enum\Values\ApplicationStatus;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum ListStatus: string
{
    case New = 'new';
    
    case Draft = 'draft';

    case Review = 'review';

    case Submitted = 'submitted';

    case Approved = 'approved';

    case Committed = 'committed';

    case ClosedLost = 'closed_lost';

    case ClosedWon = 'closed_won';

    public function toApplicationStatus(): ApplicationStatus
    {
        return match ($this) {
            self::New => ApplicationStatus::new(),
            self::Draft => ApplicationStatus::draft(),
            self::Review => ApplicationStatus::review(),
            self::Submitted => ApplicationStatus::submitted(),
            self::Approved => ApplicationStatus::approved(),
            self::Committed => ApplicationStatus::committed(),
            self::ClosedLost => ApplicationStatus::closedLost(),
            self::ClosedWon => ApplicationStatus::closedWon(),
        };
    }
}
