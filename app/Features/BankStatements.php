<?php

declare(strict_types=1);

namespace App\Features;

use App\User;

class BankStatements
{
    public function before(User $user): ?bool
    {
        return config('features.bank_statements.enabled');
    }

    public function resolve(User $user): bool
    {
        return config('features.bank_statements.enabled') ?: false;
    }
}
