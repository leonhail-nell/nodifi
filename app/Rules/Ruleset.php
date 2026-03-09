<?php

declare(strict_types=1);

namespace App\Rules;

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
}
