<?php

declare(strict_types=1);

namespace App\Exceptions;

use App\User;
use RuntimeException;

final class UserException extends RuntimeException
{
    public static function hasNoDefaultGroup(User $user): self
    {
        return new self("User `{$user->id}` has no default group.");
    }

    public static function hasNoEnterpriseId(User $user): self
    {
        return new self("User `{$user->id}` has no linked enterprise.");
    }
}
