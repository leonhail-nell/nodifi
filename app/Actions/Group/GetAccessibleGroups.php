<?php

declare(strict_types=1);

namespace App\Actions\Group;

use App\Data\Groups\GroupListData;
use App\Models\Application\Group;
use App\User;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Spatie\LaravelData\DataCollection;

class GetAccessibleGroups
{
    /**
     * @return \Spatie\LaravelData\DataCollection<array-key, \App\Data\Groups\GroupListData>
     */
    public function __invoke(User $user, ?int $userFilter = null, ?string $nameFilter = null)
    {
        $forUser = filled($userFilter)
            ? User::accessible($user)->with('roles')->firstWhere('id', $userFilter)
            : null;

        $query = Group::query()
            ->accessible($user)
            ->orderByDesc('updated_at')
            ->limit(20)
            ->when(! is_null($forUser), fn (Builder $query) => $query->accessible($forUser))
            ->when(filled($nameFilter), fn (Builder $query) => $query->whereNameLike((string) $nameFilter));

        return GroupListData::collect($query->get(), DataCollection::class);
    }
}
