<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;

enum SupplierType: string implements HasLabel
{
    use Labellable;

    case LicensedDealer = 'LicensedDealer';

    case RecognisedSupplier = 'RecognisedSupplier';

    case Manufacturer = 'Manufacturer';

    case PrivateSale = 'PrivateSale';

    case SaleHireLeaseBack = 'SaleHireLeaseBack';

    case Refinance = 'Refinance';

    case Rollover = 'Rollover';

    case OtherUnknown = 'OtherUnknown';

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
