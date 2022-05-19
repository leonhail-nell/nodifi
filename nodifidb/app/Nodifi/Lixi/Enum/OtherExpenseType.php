<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self additionalCar(s)Maintenance()
 * @method static self additionalCar(s)Petrol()
 * @method static self additionalCar(s)Registration()
 * @method static self board()
 * @method static self bodyCorporateLevies()
 * @method static self buildingOrContentsInsurance()
 * @method static self childCare()
 * @method static self childMaintenance()
 * @method static self education()
 * @method static self gymMembership()
 * @method static self maintenanceFee()
 * @method static self medical()
 * @method static self mobilePhone(s)()
 * @method static self nonGovernmentEducation()
 * @method static self other()
 * @method static self privateHealthMedical()
 * @method static self rent()
 * @method static self subscriptions()
 *
 * @method static bool isAdditionalCar(s)Maintenance(int|string $value = null)
 * @method static bool isAdditionalCar(s)Petrol(int|string $value = null)
 * @method static bool isAdditionalCar(s)Registration(int|string $value = null)
 * @method static bool isBoard(int|string $value = null)
 * @method static bool isBodyCorporateLevies(int|string $value = null)
 * @method static bool isBuildingOrContentsInsurance(int|string $value = null)
 * @method static bool isChildCare(int|string $value = null)
 * @method static bool isChildMaintenance(int|string $value = null)
 * @method static bool isEducation(int|string $value = null)
 * @method static bool isGymMembership(int|string $value = null)
 * @method static bool isMaintenanceFee(int|string $value = null)
 * @method static bool isMedical(int|string $value = null)
 * @method static bool isMobilePhone(s)(int|string $value = null)
 * @method static bool isNonGovernmentEducation(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isPrivateHealthMedical(int|string $value = null)
 * @method static bool isRent(int|string $value = null)
 * @method static bool isSubscriptions(int|string $value = null)
 */
class OtherExpenseType extends Enum
{
    protected static function values(): array
    {
        return [
            'additionalCar(s)Maintenance' => 'Additional Car(s) Maintenance',
            'additionalCar(s)Petrol' => 'Additional Car(s) Petrol',
            'additionalCar(s)Registration' => 'Additional Car(s) Registration',
            'board' => 'Board',
            'bodyCorporateLevies' => 'Body Corporate Levies',
            'buildingOrContentsInsurance' => 'Building or Contents Insurance',
            'childCare' => 'Child Care',
            'childMaintenance' => 'Child Maintenance',
            'education' => 'Education',
            'gymMembership' => 'Gym Membership',
            'maintenanceFee' => 'Maintenance Fee',
            'medical' => 'Medical',
            'mobilePhone(s)' => 'Mobile Phone(s)',
            'nonGovernmentEducation' => 'Non Government Education',
            'other' => 'Other',
            'privateHealthMedical' => 'Private Health / Medical',
            'rent' => 'Rent',
            'subscriptions' => 'Subscriptions',
        ];
    }
}
