<?php

declare(strict_types=1);

namespace App\Data\Users;

use App\User;
use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class ImpersonatableUserData extends Data
{
    public function __construct(
        public string $id,
        public string $name,
        public string $email,
    ) {}

    public static function fromUser(User $user): self
    {
        return new self(
            $user->id,
            $user->name ?: '',
            $user->email,
        );
    }
}
