<?php

namespace App\Data;

use App\User;
use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class UserListData extends Data
{
    public function __construct(
        public string $id,
        public string $name,
        public string $username,
        public string $email,
    ) {}

    public static function fromUser(User $user): UserListData
    {
        return new self(
            $user->id,
            (string) $user->name,
            (string) $user->username,
            $user->email,
        );
    }
}
