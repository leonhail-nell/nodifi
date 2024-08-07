<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self agedCareFacilities()
 * @method static self blockOfUnitsOrFlats()
 * @method static self educationBuildings()
 * @method static self entertainmentAndRecreationBuildings()
 * @method static self factory()
 * @method static self healthBuildings()
 * @method static self multipleDwellingDevelopment()
 * @method static self nonSpecialisedCommercial()
 * @method static self offices()
 * @method static self other()
 * @method static self professionalChambers()
 * @method static self residentialCommercial()
 * @method static self retail()
 * @method static self retirementVillage()
 * @method static self shortTermAccommodationBuildings()
 * @method static self transportBuildings()
 * @method static self vacantLand()
 * @method static self warehouse()
 * @method static bool isAgedCareFacilities(int|string $value = null)
 * @method static bool isBlockOfUnitsOrFlats(int|string $value = null)
 * @method static bool isEducationBuildings(int|string $value = null)
 * @method static bool isEntertainmentAndRecreationBuildings(int|string $value = null)
 * @method static bool isFactory(int|string $value = null)
 * @method static bool isHealthBuildings(int|string $value = null)
 * @method static bool isMultipleDwellingDevelopment(int|string $value = null)
 * @method static bool isNonSpecialisedCommercial(int|string $value = null)
 * @method static bool isOffices(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isProfessionalChambers(int|string $value = null)
 * @method static bool isResidentialCommercial(int|string $value = null)
 * @method static bool isRetail(int|string $value = null)
 * @method static bool isRetirementVillage(int|string $value = null)
 * @method static bool isShortTermAccommodationBuildings(int|string $value = null)
 * @method static bool isTransportBuildings(int|string $value = null)
 * @method static bool isVacantLand(int|string $value = null)
 * @method static bool isWarehouse(int|string $value = null)
 */
class CommercialType extends Enum
{
    protected static function values(): array
    {
        return [
            'agedCareFacilities' => 'Aged Care Facilities',
            'blockOfUnitsOrFlats' => 'Block of Units or Flats',
            'educationBuildings' => 'Education Buildings',
            'entertainmentAndRecreationBuildings' => 'Entertainment and Recreation Buildings',
            'factory' => 'Factory',
            'healthBuildings' => 'Health Buildings',
            'multipleDwellingDevelopment' => 'Multiple Dwelling Development',
            'nonSpecialisedCommercial' => 'Non Specialised Commercial',
            'offices' => 'Offices',
            'other' => 'Other',
            'professionalChambers' => 'Professional Chambers',
            'residentialCommercial' => 'Residential Commercial',
            'retail' => 'Retail',
            'retirementVillage' => 'Retirement Village',
            'shortTermAccommodationBuildings' => 'Short Term Accommodation Buildings',
            'transportBuildings' => 'Transport Buildings',
            'vacantLand' => 'Vacant Land',
            'warehouse' => 'Warehouse',
        ];
    }
}
