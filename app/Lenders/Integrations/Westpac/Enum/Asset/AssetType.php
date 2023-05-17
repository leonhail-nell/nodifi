<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum\Asset;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;

enum AssetType: string implements HasLabel
{
    use Labellable;

    case RealEstate = 'RealEstate';

    case RealEstateInvestment = 'RealEstateInvestment';

    case Vehicle = 'Vehicle';

    case Superannuation = 'Superannuation';

    case CashInvestments = 'CashInvestments';

    case PersonalEffects = 'PersonalEffects';

    case BusinessEquity = 'BusinessEquity';

    case PlantAndEquipment = 'PlantAndEquipment';

    case Other = 'Other';

    public function label(): string
    {
        return match ($this) {
            static::RealEstate => 'Real Estate - Residential',
            static::RealEstateInvestment => 'Real Estate - Investment',
            static::Vehicle => 'Vehicle',
            static::Superannuation => 'Superannuation',
            static::CashInvestments => 'Cash / Investments',
            static::PersonalEffects => 'Personal Effects',
            static::BusinessEquity => 'Business Equity',
            static::PlantAndEquipment => 'Plant and Equipment',
            static::Other => 'Other',
            default => $this->value
        };
    }
}
