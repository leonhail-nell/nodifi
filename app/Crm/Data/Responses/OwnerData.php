<?php

declare(strict_types=1);

namespace App\Crm\Data\Responses;

use App\Data\Data;
use App\User;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class OwnerData extends Data
{
    public function __construct(
        public readonly string $id,
        public readonly ?string $name,
        public readonly ?string $firstName,
        public readonly ?string $lastName,
    ) {}

    public static function tryFromUser(?User $user): ?self
    {
        return filled($user)
            ? new self(
                id: $user->id,
                name: $user->name,
                firstName: $user->first_name,
                lastName: $user->last_name,
            )
            : null;
    }
}
