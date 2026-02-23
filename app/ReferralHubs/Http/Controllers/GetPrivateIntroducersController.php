<?php

declare(strict_types=1);

namespace App\ReferralHubs\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Application\Group;
use App\ReferralHubs\Data\Responses\ReferrerData;
use App\User;
use Illuminate\Database\Eloquent\Builder;
use Spatie\LaravelData\DataCollection;

class GetPrivateIntroducersController extends Controller
{
    /**
     * @return \Spatie\LaravelData\DataCollection<array-key, \App\ReferralHubs\Data\Responses\ReferrerData>
     */
    public function __invoke(
        Group $group,
    ): DataCollection {
        return ReferrerData::collection(
            User::whereHas(
                'defaultGroup',
                fn (Builder $query) => $query->where('destination_group_id', $group->id),
            )->get(),
        );
    }
}
