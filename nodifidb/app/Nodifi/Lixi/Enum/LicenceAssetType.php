<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self abaloneFishingLicence()
 * @method static self aquacultureLicence()
 * @method static self otherLicence()
 * @method static self rockLobsterLicence()
 * @method static self taxiLicence()
 *
 * @method static bool isAbaloneFishingLicence(int|string $value = null)
 * @method static bool isAquacultureLicence(int|string $value = null)
 * @method static bool isOtherLicence(int|string $value = null)
 * @method static bool isRockLobsterLicence(int|string $value = null)
 * @method static bool isTaxiLicence(int|string $value = null)
 */
class LicenceAssetType extends Enum
{
    protected static function values(): array
    {
        return [
            'abaloneFishingLicence' => 'Abalone Fishing Licence',
            'aquacultureLicence' => 'Aquaculture Licence',
            'otherLicence' => 'Other Licence',
            'rockLobsterLicence' => 'Rock Lobster Licence',
            'taxiLicence' => 'Taxi Licence',
        ];
    }
}
