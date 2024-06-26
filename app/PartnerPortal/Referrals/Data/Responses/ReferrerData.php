<?php

declare(strict_types=1);

namespace App\PartnerPortal\Referrals\Data\Responses;

use App\Data\Data;
use App\User;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class ReferrerData extends Data
{
    public function __construct(
        public string $id,
        public string $name,
        public string $email,
    ) {
    }

    public static function fromUser(User $user): self
    {
        return new static(
            id: $user->id,
            name: $user->name,
            email: $user->email,
        );
    }
}
