<?php

declare(strict_types=1);

namespace App\Actions\Users;

use App\Data\UserListData;
use App\User;

class GetAccessibleUsers
{
    /**
     * @return \Spatie\LaravelData\DataCollection<array-key, \App\Data\UserListData>
     */
    public function __invoke(User $user, string $nameFilter = null)
    {
        $query = User::query()
            ->active()
            ->accessible($user)
            ->orderByDesc('updated_at')
            ->limit(20);

        if (filled($nameFilter)) {
            $query->whereNameLike($nameFilter);
        }

        return UserListData::collection($query->get());
    }
}
