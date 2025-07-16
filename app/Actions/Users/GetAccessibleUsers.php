<?php

declare(strict_types=1);

namespace App\Actions\Users;

use App\User;
use Illuminate\Database\Eloquent\Collection;

final readonly class GetAccessibleUsers
{
    /**
     * @return \Illuminate\Database\Eloquent\Collection<array-key, \App\User>
     */
    public function __invoke(User $user, bool $canOwnApplications = false, ?string $nameFilter = null, ?string $groupId = null): Collection
    {
        return User::query()
            ->with([
                'groups',
                'userSetting',
            ])
            ->active()
            ->accessible($user)
            ->when(filled($nameFilter),
                fn ($query) => $query->whereNameLike($nameFilter ?: '')
            )
            ->when(filled($groupId),
                fn ($query) => $query->forGroup($groupId ?: '')
            )
            ->when($canOwnApplications,
                fn ($query) => $query->canOwnApplications($user)
            )
            ->orderByDesc('updated_at')
            ->limit(20)
            ->get();
    }
}
