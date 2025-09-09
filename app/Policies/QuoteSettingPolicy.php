<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Application\QuoteSetting;
use App\Nodifi\Enum\RoleName;
use App\User;

class QuoteSettingPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        if ($user->hasRole([RoleName::Admin, RoleName::TenantAppManager])) {
            return true;
        }

        if ($user->userSetting?->can_select_quote === 0) {
            return false;
        }

        return null;
    }

    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, QuoteSetting $quoteSetting): bool
    {
        return $quoteSetting->accessible($user)->exists();
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, QuoteSetting $quoteSetting): bool
    {
        return $quoteSetting->accessible($user)->exists();
    }

    public function delete(User $user, QuoteSetting $quoteSetting): bool
    {
        return $quoteSetting->accessible($user)->exists();
    }
}
