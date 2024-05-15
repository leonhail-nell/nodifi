<?php

declare(strict_types=1);

namespace App\ApplicationForms\Rules;

use App\Enums\CommercialLending\AnzsicDescription;
use App\Enums\CommercialLending\DebtServicingMethod;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Nodifi\Enum\Values\OccupancySituation;
use App\Nodifi\Enum\Values\ResidentialSituation;
use App\Nodifi\Enum\Values\State;
use App\Rules\AcceptedEnum;
use App\Rules\AustralianPhone;
use App\Rules\BelongsToApplication;
use Illuminate\Support\Facades\Date;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class Ruleset
{
    public static function address(string $prefix = '')
    {
        return [
            "{$prefix}streetNumber" => [
                'nullable',
                'string',
                'max:255',
            ],
            "{$prefix}streetName" => [
                'nullable',
                'string',
                'max:255',
            ],
            "{$prefix}streetType" => [
                'nullable',
                'string',
                'max:255',
            ],
            "{$prefix}suburb" => [
                'nullable',
                'string',
                'max:255',
            ],
            "{$prefix}postcode" => [
                'nullable',
                'string',
                'size:4',
            ],
            "{$prefix}state" => [
                'nullable',
                new AcceptedEnum(State::class),
            ],
        ];
    }

    public static function person($prefix = '')
    {
        return [
            "{$prefix}firstName" => [
                'nullable',
                'string',
                'max:255',
            ],
            "{$prefix}lastName" => [
                'nullable',
                'string',
                'max:255',
            ],
            "{$prefix}middleName" => [
                'nullable',
                'string',
                'max:255',
            ],
            "{$prefix}email" => [
                'nullable',
                'email',
                'max:255',
            ],
            "{$prefix}phone" => [
                'nullable',
                new AustralianPhone,
            ],
        ];
    }

    public static function personWithAddress($prefix = '')
    {
        return
            static::address("{$prefix}address.")
            + [
                "{$prefix}firstName" => [
                    'nullable',
                    'string',
                    'max:255',
                ],
                "{$prefix}lastName" => [
                    'nullable',
                    'string',
                    'max:255',
                ],
                "{$prefix}middleName" => [
                    'nullable',
                    'string',
                    'max:255',
                ],
                "{$prefix}email" => [
                    'nullable',
                    'email',
                    'max:255',
                ],
                "{$prefix}phone" => [
                    'nullable',
                    new AustralianPhone,
                ],
            ];
    }

    public static function business($prefix = '')
    {
        $today = Date::today();

        return [
            ...Ruleset::address("{$prefix}address."),
            "{$prefix}abn" => [
                'nullable',
                'string',
                'size:11',
            ],
            "{$prefix}acn" => [
                'nullable',
                'string',
                'size:9',
            ],
            "{$prefix}legalEntityName" => [
                'nullable',
                'string',
                'max:255',
            ],
            "{$prefix}businessName" => [
                'nullable',
                'string',
                'max:255',
            ],
            "{$prefix}website" => [
                'nullable',
                'string',
                'max:255',
            ],
            "{$prefix}industry" => [
                'nullable',
                new Enum(AnzsicDescription::class),
            ],
            "{$prefix}abnRegistrationDate" => [
                'nullable',
                'date',
                'before:'.$today->format('Y-m-d'),
            ],
            "{$prefix}gstRegistrationDate" => [
                'nullable',
                'date',
                'before:'.$today->format('Y-m-d'),
            ],
            "{$prefix}businessNotes" => [
                'nullable',
                'string',
            ],
        ];
    }

    public static function occupancy(string $prefix = '')
    {
        return [
            "{$prefix}type" => [
                'nullable',
                new AcceptedEnum(OccupancySituation::class),
            ],
            "{$prefix}situation" => [
                'nullable',
                new AcceptedEnum(ResidentialSituation::class),
            ],
            "{$prefix}startDate" => [
                'nullable',
                'date',
            ],
            "{$prefix}endDate" => [
                'nullable',
                'date',
            ],
        ];
    }

    public static function debtServicing(string $prefix, ?Application $application)
    {
        return [
            "{$prefix}debtServicingMethod" => [
                'nullable',
                new Enum(DebtServicingMethod::class),
            ],
            "{$prefix}debtServicingBusinesses" => [
                'nullable',
                'array',
            ],
            "{$prefix}debtServicingBusinesses.*" => [
                'string',
                Rule::exists(Business::class, 'id'),
                new BelongsToApplication(
                    Business::class,
                    $application
                ),
            ],
        ];
    }
}
