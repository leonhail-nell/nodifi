<?php

declare(strict_types=1);

namespace App\Actions\Users;

use App\Data\UserData;
use App\User;

class GetAccessibleUsers
{
    /**
     * @return \Spatie\LaravelData\DataCollection<array-key, \App\Data\UserData>
     */
    public function __invoke(User $user)
    {
        return UserData::collection(User::with('groups', 'userSetting')
            ->active()
            ->whereHas('userSetting')
            ->accessible($user)
            ->orderBy('username')
            ->get()
        );
    }
}
