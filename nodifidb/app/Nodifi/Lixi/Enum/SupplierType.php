<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self licensedDealer()
 * @method static self manufacturer()
 * @method static self other()
 * @method static self privateSale()
 * @method static self recognisedSupplie()
 *
 * @method static self isLicensedDealer(int|string $value = null)
 * @method static self isManufacturer(int|string $value = null)
 * @method static self isOther(int|string $value = null)
 * @method static self isPrivateSale(int|string $value = null)
 * @method static self isRecognisedSupplie(int|string $value = null)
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
}
