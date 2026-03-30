<?php

declare(strict_types=1);

namespace App\Rules;

use App\Crm\Dashboard\Enums\IntroducerFilterType;
use App\Models\Application\Group;
use App\User;
use Illuminate\Validation\Rule;

class Ruleset
{
    public static function accessibleUsers(UserAccessible $rule, string $prefix = ''): array
    {
        return [
            $prefix.'userIds' => [
                'sometimes',
                'array',
            ],
            $prefix.'userIds.*' => [
                'string',
                Rule::exists(User::class, 'id'),
                $rule,
            ],
        ];
    }

    public static function dateRange(string $prefix = ''): array
    {
        return [
            $prefix.'from' => [
                'required',
                'date',
            ],
            $prefix.'to' => [
                'required',
                'date',
                'after_or_equal:'.$prefix.'from',
            ],
        ];
    }

    public static function introducerGroups(string $prefix = ''): array
    {
        return [
            $prefix.'introducerType' => [
                'sometimes',
                Rule::enum(IntroducerFilterType::class),
            ],
            $prefix.'introducerGroupIds' => [
                'sometimes',
                'array',
            ],
            $prefix.'introducerGroupIds.*' => [
                'required',
                'string',
                Rule::exists(Group::class, 'id'),
            ],
        ];
    }
}
