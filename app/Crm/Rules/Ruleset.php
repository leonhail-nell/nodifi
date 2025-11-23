<?php

declare(strict_types=1);

namespace App\Crm\Rules;

use App\Nodifi\Enum\Values\State;
use App\Rules\AcceptedEnum;

final readonly class Ruleset
{
    public static function address(string $prefix = ''): array
    {
        $prefix = filled($prefix) ? "{$prefix}." : '';

        return [
            "{$prefix}*" => [
                'required',
            ],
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
}
