<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum\OtherFinancedGood;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;
use App\Lenders\Integrations\Westpac\Contracts\SubFinancedGoodType as SubFinancedGoodTypeContract;
use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Kinds\Purchase;

enum SubFinancedGoodType: string implements Nodifiable, HasLabel, SubFinancedGoodTypeContract
{
    use Labellable;
    use MapsToLender;

    case ArtWorks = 'ArtWorks';

    case HomeContents = 'HomeContents';

    case IntellectualProperty = 'IntellectualProperty';

    case GoodWillOfBusiness = 'GoodWillOfBusiness';

    case StockAndInventory = 'StockAndInventory';

    case OtherOther = 'OtherOther';

    public static function map(): array
    {
        return [
            Purchase::otherNotListed()->value => self::OtherOther->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return Purchase::class;
    }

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
