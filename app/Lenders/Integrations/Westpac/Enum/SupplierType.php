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
            SaleType::dealer()->value => self::LicensedDealer->value,
            SaleType::privateSale()->value => self::PrivateSale->value,
            SaleType::refinance()->value => self::Refinance->value,
            SaleType::saleBuyback()->value => self::SaleHireLeaseBack->value,
            SaleType::preApproval()->value => self::OtherUnknown->value,
            SaleType::purchase()->value => self::OtherUnknown->value,
            SaleType::topup()->value => self::OtherUnknown->value,
            SaleType::variation()->value => self::OtherUnknown->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return SaleType::class;
    }

    public function label(): string
    {
        return match ($this) {
            self::LicensedDealer => 'Licensed Dealer',
            self::RecognisedSupplier => 'Recognised Supplier',
            self::Manufacturer => 'Manufacturer',
            self::PrivateSale => 'Private Sale',
            self::SaleHireLeaseBack => 'Sale & Hire/Lease Back',
            self::Refinance => 'Refinance',
            self::Rollover => 'Rollover',
            self::OtherUnknown => 'Other/Unknown',
            default => $this->value
        };
    }
}
