<?php

declare(strict_types=1);

namespace App\Exceptions;

use App\User;
use Exception;

final class UserException extends Exception
{
    public static function hasNoDefaultGroup(User $user): self
    {
        return new self("User `{$user->id}` has no default group.");
    }
}
