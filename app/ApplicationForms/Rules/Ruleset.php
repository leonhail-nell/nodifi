<?php

declare(strict_types=1);

namespace App\ApplicationForms\Rules;

use App\Calculators\Enums\CalculatorType;
use App\Enums\ApplicableEntityType;
use App\Enums\CommercialLending\AnzsicDescription;
use App\Enums\CommercialLending\DebtServicingMethod;
use App\Enums\Kind;
use App\Enums\TrustType;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Calculator;
use App\Models\Application\Liability;
use App\Models\Application\Person;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\FinancialInstitution;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\OccupancySituation;
use App\Nodifi\Enum\Values\ResidentialSituation;
use App\Nodifi\Enum\Values\State;
use App\Rules\AcceptedEnum;
use App\Rules\AustralianPhone;
use App\User;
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
                'max:40',
            ],
            "{$prefix}streetName" => [
                'nullable',
                'string',
                'max:255',
            ],
            "{$prefix}streetType" => [
                'nullable',
                'string',
                'max:50',
            ],
            "{$prefix}suburb" => [
                'nullable',
                'string',
                'max:80',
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

    public static function person(string $prefix = '', bool $requireNames = false)
    {
        return [
            "{$prefix}firstName" => [
                $requireNames ? 'required' : 'nullable',
                'string',
                'max:255',
            ],
            "{$prefix}lastName" => [
                $requireNames ? 'required' : 'nullable',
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
                new AustralianPhone(),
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
                    new AustralianPhone(),
                ],
                "{$prefix}isSoleTrader" => [
                    'nullable',
                    'boolean',
                ],
            ];
    }

    public static function entityStructurePerson(Application $application, User $authenticatedUser, ?string $applicableEntityType): array
    {
        $brokerGroup = $application->groupOrFail();

        return [
            'firstName' => [
                Rule::when(
                    ! $authenticatedUser->isCustomerPortalUser()
                        && $brokerGroup->can_access_new_crm,
                    ['required_without:entityId'],
                    ['nullable'],
                ),
                'string',
                'max:255',
            ],
            'lastName' => [
                Rule::when(
                    ! $authenticatedUser->isCustomerPortalUser()
                        && $brokerGroup->can_access_new_crm,
                    ['required_without:entityId'],
                    ['nullable'],
                ),
                'string',
                'max:255',
            ],
            'email' => [
                'nullable',
                'email',
            ],
            'phone' => [
                'nullable',
                'string',
            ],
            'applicableEntityType' => [
                'nullable',
                Rule::in(
                    ApplicableEntityType::Individual->value,
                    ApplicableEntityType::Person->value
                ),
                Rule::when(
                    $authenticatedUser->isCustomerPortalUser()
                        || ! $brokerGroup->can_access_new_crm,
                    [
                        Rule::notIn([
                            ApplicableEntityType::Individual->value,
                        ]),
                    ],
                ),
            ],
            'entityId' => [
                'nullable',
                'required_with:applicableEntityType',
                Rule::when(
                    $applicableEntityType === ApplicableEntityType::Person->value,
                    [
                        Rule::exists(Person::class, 'id')
                            ->where('application_id', $application->id),
                    ],
                ),
                Rule::when(
                    $applicableEntityType === ApplicableEntityType::Individual->value,
                    [
                        Rule::exists(Individual::class, 'id')
                            ->where('owning_broker_group_id', $brokerGroup->id),
                    ],
                ),
            ],
        ];
    }

    public static function entityStructureBusiness(Application $application, User $authenticatedUser, ?string $organisationType): array
    {
        $brokerGroup = $application->groupOrFail();

        return [
            'entityName' => [
                Rule::when(
                    $authenticatedUser->isNodifiUser() && $brokerGroup->can_access_new_crm,
                    rules: [
                        'required_without:entityId',
                    ],
                    defaultRules: [
                        'nullable',
                    ]
                ),
                'string',
                'max:255',
            ],
            'abn' => [
                'nullable',
                'string',
                'size:11',
                Rule::when(
                    ! $authenticatedUser->isCustomerPortalUser()
                        && $brokerGroup->can_access_new_crm,
                    [
                        Rule::unique(Organisation::class, 'abn')
                            ->where('owning_broker_group_id', $brokerGroup->id),
                    ],
                ),
            ],
            'acn' => [
                'nullable',
                'string',
                'size:9',
                Rule::when(
                    ! $authenticatedUser->isCustomerPortalUser()
                        && $brokerGroup->can_access_new_crm,
                    [
                        Rule::unique(Organisation::class, 'acn')
                            ->where('owning_broker_group_id', $brokerGroup->id),
                    ],
                ),
            ],
            'entityType' => [
                'required_without:entityId',
                new AcceptedEnum(Kinds\Business::class),
            ],
            'trustType' => [
                'required_if:entityType,'.Kinds\Business::trust()->value,
                'nullable',
                Rule::enum(TrustType::class),
            ],
            'organisationType' => [
                'nullable',
                Rule::in(
                    ApplicableEntityType::Organisation->value,
                    ApplicableEntityType::Business->value
                ),
                Rule::when(
                    $authenticatedUser->isCustomerPortalUser()
                        || ! $brokerGroup->can_access_new_crm,
                    [
                        Rule::notIn([
                            ApplicableEntityType::Organisation->value,
                        ]),
                    ],
                ),
            ],
            'entityId' => [
                'nullable',
                'required_with:organisationType',
                Rule::when(
                    $organisationType === ApplicableEntityType::Business->value,
                    [
                        Rule::exists(Business::class, 'id')
                            ->where('application_id', $application->id),
                    ],
                ),
                Rule::when(
                    $organisationType === ApplicableEntityType::Organisation->value,
                    [
                        Rule::exists(Organisation::class, 'id')
                            ->where('owning_broker_group_id', $brokerGroup->id),
                    ],
                ),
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
            "{$prefix}trustType" => [
                'nullable',
                new Enum(TrustType::class),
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
                'before_or_equal:'.$today->format('Y-m-d'),
            ],
            "{$prefix}gstRegistrationDate" => [
                'nullable',
                'date',
                'before_or_equal:'.$today->format('Y-m-d'),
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
            "{$prefix}sharedOwnership" => [
                'nullable',
                'boolean',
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
            "{$prefix}debtServicingScorecards" => [
                'nullable',
                'array',
            ],
            "{$prefix}debtServicingScorecards.*" => [
                'string',
                Rule::exists(Calculator::class, 'id')
                    ->where('application_id', $application?->id)
                    ->where('type', CalculatorType::FinancialScorecard),
            ],
        ];
    }

    public static function asset(string $prefix = ''): array
    {
        return [
            "{$prefix}kind" => [
                $prefix ? 'required_with:'.trim($prefix, '.') : 'required',
                new AcceptedEnum(Kinds\Asset::class),
            ],
            "{$prefix}value" => [
                'nullable',
                'numeric',
                'min:0',
            ],
            "{$prefix}financialInstitution" => [
                'nullable',
                new AcceptedEnum(FinancialInstitution::class),
            ],
            "{$prefix}otherInstitution" => [
                'nullable',
                'string',
                'max:255',
            ],
            "{$prefix}description" => [
                'nullable',
                'string',
                'max:255',
            ],
            "{$prefix}year" => [
                'nullable',
                'string',
                'max:4',
            ],
            "{$prefix}make" => [
                'nullable',
                'string',
                'max:255',
            ],
            "{$prefix}model" => [
                'nullable',
                'string',
                'max:100',
            ],
        ];
    }

    public static function liability(string $prefix = '', ?Application $application = null): array
    {
        return [
            "{$prefix}id" => [
                'string',
                'sometimes',
                Rule::exists(Liability::class, 'id')->where('application_id', $application?->id),
            ],
            "{$prefix}description" => [
                'nullable',
                'string',
                'max:255',
            ],
            "{$prefix}amountOwing" => [
                'min:0',
                'nullable',
                'numeric',
            ],
            "{$prefix}amountFinanced" => [
                'min:0',
                'nullable',
                'numeric',
            ],
            "{$prefix}creditLimit" => [
                'min:0',
                'nullable',
                'numeric',
            ],
            "{$prefix}financialInstitution" => [
                'nullable',
                new AcceptedEnum(FinancialInstitution::class),
            ],
            "{$prefix}otherInstitution" => [
                'nullable',
                'string',
                'max:255',
            ],
            "{$prefix}toBePaidOut" => [
                'nullable',
                'boolean',
            ],
            "{$prefix}paymentAmount" => [
                'min:0',
                'nullable',
                'numeric',
            ],
            "{$prefix}paymentFrequency" => [
                'nullable',
                Rule::in([
                    Frequency::weekly(),
                    Frequency::fortnightly(),
                    Frequency::monthly(),
                    Frequency::annual(),
                ]),
            ],
        ];
    }

    public static function assignedTo(?Application $application, ?string $kind, ?string $prefix = ''): array
    {
        $defaultRules = [
            "{$prefix}assignedTo" => [
                'required',
                'array',
                'min:1',
                'max:2',
            ],
            "{$prefix}assignedToKind" => [
                'required',
                Rule::in([
                    Kind::Person,
                    Kind::Business,
                ]),
            ],
        ];

        return match ($kind) {
            Kind::Business->value => [
                ...$defaultRules,
                "{$prefix}assignedTo.*" => [
                    'string',
                    Rule::exists(Business::class, 'id')->where('application_id', $application?->id),
                ],
            ],
            default => [
                ...$defaultRules,
                "{$prefix}assignedTo.*" => [
                    'string',
                    Rule::exists(Person::class, 'id')->where('application_id', $application?->id),
                ],
            ],
        };
    }
}
