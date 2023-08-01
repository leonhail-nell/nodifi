<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Money3\DataTransferObjects\Applicant\Address;

use App\Lenders\Integrations\Money3\DataTransferObjects\DataTransferObject;
use App\Models\Application\Occupancy;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\ResidentialSituation;

final class MortgageContact extends DataTransferObject
{
    public string $financier;

    public static function fromModel(Person $person): self
    {
        return new self([
            'financier' => $person->liabilities->first->isProperty()?->financial_institution,
        ]);
    }

    public static function fromResidentialSituation(Occupancy $occupancy): ?self
    {
        if ($occupancy->isPrevious()) {
            return null;
        }

        return ResidentialSituation::tryFrom($occupancy->residential_situation)?->equals(ResidentialSituation::mortgageOwnerOccupied())
            ? self::fromModel($occupancy->person)
            : null;
    }
}
