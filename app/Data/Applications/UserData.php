<?php

declare(strict_types=1);

namespace App\Data\Applications;

use App\Data\Data;
use App\User;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class UserData extends Data
{
    public function __construct(
        public string $id,
        public string $email,
        public string $name,
    ) {}

    public static function fromUser(User $user): self
    {
        return new self(
            id: $user->id,
            email: $user->email,
            name: $user->name ?: '',
        );
    }
}
