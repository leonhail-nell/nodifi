<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self blockOfUnitsOrFlats()
 * @method static self factory()
 * @method static self multipleDwellingDevelopment()
 * @method static self nonSpecialisedCommercial()
 * @method static self offices()
 * @method static self other()
 * @method static self professionalChambers()
 * @method static self residentialCommercial()
 * @method static self retail()
 * @method static self retirementVillage()
 * @method static self vacantLand()
 * @method static self warehouse()
 *
 * @method static bool isBlockOfUnitsOrFlats(int|string $value = null)
 * @method static bool isFactory(int|string $value = null)
 * @method static bool isMultipleDwellingDevelopment(int|string $value = null)
 * @method static bool isNonSpecialisedCommercial(int|string $value = null)
 * @method static bool isOffices(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isProfessionalChambers(int|string $value = null)
 * @method static bool isResidentialCommercial(int|string $value = null)
 * @method static bool isRetail(int|string $value = null)
 * @method static bool isRetirementVillage(int|string $value = null)
 * @method static bool isVacantLand(int|string $value = null)
 * @method static bool isWarehouse(int|string $value = null)
 */
class CommercialType extends Enum
{
    protected static function values(): array
    {
        return [
            'blockOfUnitsOrFlats' => 'Block of Units or Flats',
            'factory' => 'Factory',
            'multipleDwellingDevelopment' => 'Multiple Dwelling Development',
            'nonSpecialisedCommercial' => 'Non Specialised Commercial',
            'offices' => 'Offices',
            'other' => 'Other',
            'professionalChambers' => 'Professional Chambers',
            'residentialCommercial' => 'Residential Commercial',
            'retail' => 'Retail',
            'retirementVillage' => 'Retirement Village',
            'vacantLand' => 'Vacant Land',
            'warehouse' => 'Warehouse',
        ];
    }
}
