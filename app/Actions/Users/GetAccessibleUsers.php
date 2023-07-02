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
    public function __invoke(User $user)
    {
        return UserListData::collection(User::query()
            ->active()
            ->accessible($user)
            ->orderBy('username')
            ->get()
        );
    }
}
