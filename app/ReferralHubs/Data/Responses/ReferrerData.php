<?php

declare(strict_types=1);

namespace App\ReferralHubs\Data\Responses;

use App\Data\Data;
use App\User;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class ReferrerData extends Data
{
    public function __construct(
        public readonly string $id,
        public readonly string $name,
        public readonly string $email,
        public readonly ?string $phone,
    ) {}

    public static function fromUser(User $user): self
    {
        return new self(
            id: $user->id,
            name: (string) ($user->name ?: $user->username),
            email: $user->email,
            phone: $user->phone,
        );
    }
}
