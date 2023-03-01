<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\SocietyOne\Enum;

use App\Models\Application\Person;
use Illuminate\Support\Str;
use Spatie\Enum\Enum;

/**
 * @method static self australianCitizen()
 * @method static self newZealandCitizen(),
 * @method static self studentVisa()
 * @method static self workingVisa()
 * @method static self permanentResident()
 * @method static self other()
 * @method static bool isAustralianCitizen(int|string $value = null)
 * @method static bool isNewZealandCitizen(int|string $value = null),
 * @method static bool isStudentVisa(int|string $value = null)
 * @method static bool isWorkingVisa(int|string $value = null)
 * @method static bool isPermanentResident(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 */
class VisaStatus extends Enum
{
    protected static function values(): array
    {
        return [
            'australianCitizen' => 'Australian Citizen',
            'newZealandCitizen' => 'New Zealand Citizen',
            'permanentResident' => 'Permanent Resident',
            'studentVisa' => 'Student Visa',
            'workingVisa' => 'Working Visa',
            'other' => 'Other',
        ];
    }

    public static function fromPerson(Person $person): VisaStatus
    {
        if (! empty($person->lender_society_one_visa_status)) {
            return static::tryFrom(Str::studly($person->lender_society_one_visa_status))
                ?? static::other();
        }

        if ($person->primary_country_of_citizenship === 'Australia'
            || $person->secondary_country_of_citizenship === 'Australia'
        ) {
            return static::australianCitizen();
        }

        return static::permanentResident();
    }
}
