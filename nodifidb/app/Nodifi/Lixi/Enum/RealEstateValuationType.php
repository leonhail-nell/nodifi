<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self AVM()
 * @method static self contractOfSale()
 * @method static self costing()
 * @method static self desktop()
 * @method static self fullRegistered()
 * @method static self kerbSide()
 * @method static self none()
 * @method static self progressInspection()
 * @method static self ratesNotice()
 *
 * @method static bool isAVM(int|string $value = null)
 * @method static bool isContractOfSale(int|string $value = null)
 * @method static bool isCosting(int|string $value = null)
 * @method static bool isDesktop(int|string $value = null)
 * @method static bool isFullRegistered(int|string $value = null)
 * @method static bool isKerbSide(int|string $value = null)
 * @method static bool isNone(int|string $value = null)
 * @method static bool isProgressInspection(int|string $value = null)
 * @method static bool isRatesNotice(int|string $value = null)
 */
class RealEstateValuationType extends Enum
{
    protected static function values(): array
    {
        return [
            'contractOfSale' => 'Contract of Sale',
            'costing' => 'Costing',
            'desktop' => 'Desktop',
            'fullRegistered' => 'Full Registered',
            'kerbSide' => 'Kerb Side',
            'none' => 'None',
            'progressInspection' => 'Progress Inspection',
            'ratesNotice' => 'Rates Notice',
        ];
    }
}
