<?php

declare(strict_types=1);

namespace App\Actions\Users;

use App\User;
use Illuminate\Pagination\LengthAwarePaginator;

final readonly class GetAccessibleUsers
{
    /**
     * @return \Illuminate\Pagination\LengthAwarePaginator<array-key, \App\User>
     */
    public function __invoke(
        User $user,
        bool $canOwnApplications = false,
        ?string $nameFilter = null,
        ?string $groupId = null,
        int $page = 1,
        int $perPage = 20,
    ): LengthAwarePaginator {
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
            ->orderBy('name')
            ->paginate(
                perPage: $perPage,
                page: $page
            );
    }
}
