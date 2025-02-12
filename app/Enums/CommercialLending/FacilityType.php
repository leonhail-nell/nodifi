<?php

declare(strict_types=1);

namespace App\Enums\CommercialLending;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum FacilityType: string
{
    case New = 'New';

    case Existing = 'Existing';

    case ExistingToBeUpdated = 'Existing to be Updated';

    case ExistingToBePaidOut = 'Existing to be Paid Out';

    public function hasExistingFinancials(): bool
    {
        return in_array($this, [
            FacilityType::Existing,
            FacilityType::ExistingToBeUpdated,
            FacilityType::ExistingToBePaidOut,
        ]);
    }

    public function hasProposedFinancials(): bool
    {
        return in_array($this, [
            FacilityType::Existing,
            FacilityType::New,
            FacilityType::ExistingToBeUpdated,
        ]);
    }

    public function toLabel(): string
    {
        return match ($this) {
            FacilityType::New => 'New facility',
            FacilityType::Existing => 'Existing facility',
            FacilityType::ExistingToBeUpdated => 'Existing facility to be updated',
            FacilityType::ExistingToBePaidOut => 'Existing facility to be paid out',
        };
    }
}
