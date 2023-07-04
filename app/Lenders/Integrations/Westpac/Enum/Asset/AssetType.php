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
            self::RealEstate => 'Real Estate - Residential',
            self::RealEstateInvestment => 'Real Estate - Investment',
            self::Vehicle => 'Vehicle',
            self::Superannuation => 'Superannuation',
            self::CashInvestments => 'Cash / Investments',
            self::PersonalEffects => 'Personal Effects',
            self::BusinessEquity => 'Business Equity',
            self::PlantAndEquipment => 'Plant and Equipment',
            self::Other => 'Other',
            default => $this->value
        };
    }
}
