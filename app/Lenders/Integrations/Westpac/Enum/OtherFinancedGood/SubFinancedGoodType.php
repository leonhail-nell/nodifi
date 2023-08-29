<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum\OtherFinancedGood;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;
use App\Lenders\Integrations\Westpac\Contracts\SubFinancedGoodType as SubFinancedGoodTypeContract;

enum SubFinancedGoodType: string implements HasLabel, SubFinancedGoodTypeContract
{
    use Labellable;

    case ArtWorks = 'ArtWorks';

    case HomeContents = 'HomeContents';

    case IntellectualProperty = 'IntellectualProperty';

    case GoodWillOfBusiness = 'GoodWillOfBusiness';

    case StockAndInventory = 'StockAndInventory';

    case OtherOther = 'OtherOther';

    public function label(): string
    {
        return match ($this) {
            self::ArtWorks => 'Art Works',
            self::HomeContents => 'Home Contents',
            self::IntellectualProperty => 'Intellectual Property',
            self::GoodWillOfBusiness => 'Good Will of Business',
            self::StockAndInventory => 'Stock and Inventory',
            self::OtherOther => 'Other',
            default => $this->value
        };
    }
}
