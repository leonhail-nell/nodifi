<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;
use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Values\SaleType;

enum SupplierType: string implements HasLabel, Nodifiable
{
    use Labellable;
    use MapsToLender;

    case LicensedDealer = 'LicensedDealer';

    case RecognisedSupplier = 'RecognisedSupplier';

    case Manufacturer = 'Manufacturer';

    case PrivateSale = 'PrivateSale';

    case SaleHireLeaseBack = 'SaleHireLeaseBack';

    case Refinance = 'Refinance';

    case Rollover = 'Rollover';

    case OtherUnknown = 'OtherUnknown';

    public static function map(): array
    {
        return [
            SaleType::dealer()->value => static::LicensedDealer->value,
            SaleType::privateSale()->value => static::PrivateSale->value,
            SaleType::refinance()->value => static::Refinance->value,
            SaleType::saleBuyback()->value => static::SaleHireLeaseBack->value,
            SaleType::preApproval()->value => static::OtherUnknown->value,
            SaleType::purchase()->value => static::OtherUnknown->value,
            SaleType::topup()->value => static::OtherUnknown->value,
            SaleType::variation()->value => static::OtherUnknown->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return SaleType::class;
    }

    public function label(): string
    {
        return match ($this) {
            static::LicensedDealer => 'Licensed Dealer',
            static::RecognisedSupplier => 'Recognised Supplier',
            static::Manufacturer => 'Manufacturer',
            static::PrivateSale => 'Private Sale',
            static::SaleHireLeaseBack => 'Sale & Hire/Lease Back',
            static::Refinance => 'Refinance',
            static::Rollover => 'Rollover',
            static::OtherUnknown => 'Other/Unknown',
            default => $this->value
        };
    }
}
