<?php

declare(strict_types=1);

namespace App\Actions\Users;

use App\Enums\Platform;
use App\Nodifi\Enum\RoleName;
use App\User;
use Illuminate\Support\Collection;

final readonly class GetImpersonatableUsers
{
    /**
     * @return \Illuminate\Support\Collection<int, User>
     */
    public function __invoke(?string $nameFilter = null, ?Platform $platform = null): Collection
    {
        return User::query()
            ->with('defaultGroup')
            ->active()
            ->whereHas('userSetting', fn ($q) => $q->where('b2b', 1))
            ->whereDoesntHave('roles', fn ($q) => $q->where('name', RoleName::Admin->value)->where('active', 1))
            ->when(
                $platform instanceof Platform,
                fn ($query) => $query->where('platform', $platform?->value)
            )
            ->when(
                filled($nameFilter),
                fn ($query) => $query->whereNameLike($nameFilter ?: '')
            )
            ->orderBy('name')
            ->get();
    }
}
