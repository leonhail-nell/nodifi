<?php

namespace App\Data;

use App\User;
use Spatie\LaravelData\Data;

class UserData extends Data
{
    public function __construct(
        public string $id,
        public string $name,
        public string $username,
        public string $email,
    ) {
    }

    public static function fromUser(User $user): UserData
    {
        return new self(
            $user->id,
            $user->name,
            $user->username,
            $user->email
        );
    }
}
