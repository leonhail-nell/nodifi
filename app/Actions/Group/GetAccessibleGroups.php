<?php

declare(strict_types=1);

namespace App\Actions\Group;

use App\Data\Groups\GroupListData;
use App\Models\Application\Group;
use App\User;

class GetAccessibleGroups
{
    /**
     * @return \Spatie\LaravelData\DataCollection<array-key, \App\Data\Groups\GroupListData>
     */
    public function __invoke(User $user, ?int $userFilter = null, ?string $nameFilter = null)
    {
        $query = Group::query()
            ->accessible($user)
            ->orderByDesc('updated_at')
            ->limit(20);

        if (filled($userFilter) && $forUser = User::find($userFilter)) {
            $query->accessible($forUser);
        }

        if (filled($nameFilter)) {
            $query->whereNameLike($nameFilter);
        }

        return GroupListData::collection($query->get());
    }
}
