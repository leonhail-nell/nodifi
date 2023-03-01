<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\DataTransferObjects\Applicant;

use App\Models\Application\Asset;
use App\Models\Application\Liability;
use App\Models\Application\Person;
use Spatie\DataTransferObject\DataTransferObject;

final class InvestmentProperty extends DataTransferObject
{
    public bool $investmentPropertyMortgaged;

    public bool $ownsInvestmentProperty;

    public static function fromModel(Person $person): self
    {
        return new static([
            'investmentPropertyMortgaged' => $person->liabilities
                ->filter(fn (Liability $liability) => $liability->liability_kind->isMortgageInvestment())
                ->isNotEmpty(),
            'ownsInvestmentProperty' => $person->assets
                ->filter(fn (Asset $asset) => $asset->asset_kind->isInvestmentProperty())
                ->isNotEmpty(),
        ]);
    }
}
