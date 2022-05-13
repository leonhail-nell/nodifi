<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self blockofUnitsorFlats()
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
 * @method static self isBlockofUnitsorFlats(int|string $value = null)
 * @method static self isFactory(int|string $value = null)
 * @method static self isMultipleDwellingDevelopment(int|string $value = null)
 * @method static self isNonSpecialisedCommercial(int|string $value = null)
 * @method static self isOffices(int|string $value = null)
 * @method static self isOther(int|string $value = null)
 * @method static self isProfessionalChambers(int|string $value = null)
 * @method static self isResidentialCommercial(int|string $value = null)
 * @method static self isRetail(int|string $value = null)
 * @method static self isRetirementVillage(int|string $value = null)
 * @method static self isVacantLand(int|string $value = null)
 * @method static self isWarehouse(int|string $value = null)
 */
class CommercialType extends Enum
{
    protected static function values(): array
    {
        return [
            'blockofUnitsorFlats' => 'Block of Units or Flats',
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
