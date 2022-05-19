<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self applicant()
 * @method static self builder()
 * @method static self propertyAgent()
 * @method static self tenant()
 * @method static self vendor()
 *
 * @method static bool isApplicant(int|string $value = null)
 * @method static bool isBuilder(int|string $value = null)
 * @method static bool isPropertyAgent(int|string $value = null)
 * @method static bool isTenant(int|string $value = null)
 * @method static bool isVendor(int|string $value = null)
 */
class VisitContactType extends Enum
{
    protected static function values(): array
    {
        return [
            'applicant' => 'Applicant',
            'builder' => 'Builder',
            'propertyAgent' => 'Property Agent',
            'tenant' => 'Tenant',
            'vendor' => 'Vendor',
        ];
    }
}
