<?php

declare(strict_types=1);

namespace App\Actions\Fortify\TwoFactorHandlers;

use App\User;

interface TwoFactorHandler
{
    public function prepare(User $user): void;

    public function verify(User $user, ?string $code): bool;
}
