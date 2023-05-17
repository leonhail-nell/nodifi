<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum\OtherFinancedGood;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;

enum SubFinancedGoodType: string implements HasLabel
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
            static::ArtWorks => 'Art Works',
            static::HomeContents => 'Home Contents',
            static::IntellectualProperty => 'Intellectual Property',
            static::GoodWillOfBusiness => 'Good Will of Business',
            static::StockAndInventory => 'Stock and Inventory',
            static::OtherOther => 'Other',
            default => $this->value
        };
    }
}
