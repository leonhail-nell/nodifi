<?php

declare(strict_types=1);

namespace App\BankStatements\Rules;

use App\BankStatements\Enums\RequestType;
use App\BankStatements\Enums\StatementPeriod;
use App\Models\Application\Business;
use App\Models\Application\Person;
use Illuminate\Validation\Rule;

class Ruleset
{
    public static function type(): array
    {
        return [
            'requestType' => [
                'required',
                Rule::enum(RequestType::class),
            ],
        ];
    }

    public static function period(): array
    {
        return [
            'statementPeriod' => [
                'required',
                Rule::enum(StatementPeriod::class),
            ],
        ];
    }

    public static function business($application): array
    {
        return [
            'business' => [
                'required_if:requestType,'.RequestType::BusinessEntity->value,
                'nullable',
                Rule::exists(Business::class, 'id')->where('application_id', $application?->id),
            ],
        ];
    }

    public static function individuals($application): array
    {
        return [
            'individuals' => [
                'required_if:requestType,'.RequestType::Individual->value,
                'array',
            ],
            'individuals.*' => [
                'integer',
                'min:1',
                Rule::exists(Person::class, 'id')->where('application_id', $application->id),
            ],
        ];
    }
}
