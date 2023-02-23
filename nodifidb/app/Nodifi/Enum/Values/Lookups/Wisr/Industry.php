<?php

namespace App\Nodifi\Enum\Values\Lookups\Wisr;

use Spatie\Enum\Enum;

/**
 * @method static self education()
 * @method static self agricultureFishingForestry()
 * @method static self financeInsurance()
 * @method static self healthServices()
 * @method static self supermarketsFastFoodPetrol()
 * @method static self other()
 * @method static self hospitality()
 * @method static self technology()
 * @method static self constructionManufacturing()
 * @method static self nonProfitReligious()
 * @method static self tourism()
 * @method static self professionalServices()
 * @method static self vet()
 * @method static self events()
 * @method static self government()
 * @method static self transportLogistics()
 * @method static self arts()
 * @method static self miningEnergy()
 * @method static self homeDuties()
 * @method static self realEstate()
 * @method static self retail()
 * @method static self childcare()
 * @method static self sport()
 * @method static self services()
 * @method static bool isEducation(int|string $value = null)
 * @method static bool isAgricultureFishingForestry(int|string $value = null)
 * @method static bool isFinanceInsurance(int|string $value = null)
 * @method static bool isHealthServices(int|string $value = null)
 * @method static bool isSupermarketsFastFoodPetrol(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isHospitality(int|string $value = null)
 * @method static bool isTechnology(int|string $value = null)
 * @method static bool isConstructionManufacturing(int|string $value = null)
 * @method static bool isNonProfitReligious(int|string $value = null)
 * @method static bool isTourism(int|string $value = null)
 * @method static bool isProfessionalServices(int|string $value = null)
 * @method static bool isVet(int|string $value = null)
 * @method static bool isEvents(int|string $value = null)
 * @method static bool isGovernment(int|string $value = null)
 * @method static bool isTransportLogistics(int|string $value = null)
 * @method static bool isArts(int|string $value = null)
 * @method static bool isMiningEnergy(int|string $value = null)
 * @method static bool isHomeDuties(int|string $value = null)
 * @method static bool isRealEstate(int|string $value = null)
 * @method static bool isRetail(int|string $value = null)
 * @method static bool isChildcare(int|string $value = null)
 * @method static bool isSport(int|string $value = null)
 * @method static bool isServices(int|string $value = null)
 */
class Industry extends Enum
{
    protected static function values(): array
    {
        return [
            'agricultureFishingForestry' => 'agriculture-fishing-forestry',
            'financeInsurance' => 'finance-insurance',
            'healthServices' => 'health-services',
            'supermarketsFastFoodPetrol' => 'supermarkets-fast-food-petrol',
            'constructionManufacturing' => 'construction-manufacturing',
            'nonProfitReligious' => 'non-profit-religious',
            'professionalServices' => 'professional-services',
            'transportLogistics' => 'transport-logistics',
            'miningEnergy' => 'mining-energy',
            'homeDuties' => 'home-duties',
            'realEstate' => 'real-estate',
        ];
    }
}
