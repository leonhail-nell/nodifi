<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Enums\Purchases\VendorType;
use App\Nodifi\Lixi\Enum;

/**
 * @method static self licensedDealer()
 * @method static self manufacturer()
 * @method static self other()
 * @method static self privateSale()
 * @method static self recognisedSupplier()
 * @method static bool isLicensedDealer(int|string $value = null)
 * @method static bool isManufacturer(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isPrivateSale(int|string $value = null)
 * @method static bool isRecognisedSupplier(int|string $value = null)
 */
class SupplierType extends Enum
{
    protected static function values(): array
    {
        return [
            'licensedDealer' => 'Licensed Dealer',
            'manufacturer' => 'Manufacturer',
            'other' => 'Other',
            'privateSale' => 'Private Sale',
            'recognisedSupplier' => 'Recognised Supplier',
        ];
    }

    public function toNodifi(): ?string
    {
        return (match (true) {
            $this->isLicensedDealer() => VendorType::Dealer,
            $this->isManufacturer() => VendorType::Dealer,
            $this->isOther() => VendorType::Private,
            $this->isPrivateSale() => VendorType::Private,
            $this->isRecognisedSupplier() => VendorType::Dealer,
            default => null,
        })?->value;
    }
}
