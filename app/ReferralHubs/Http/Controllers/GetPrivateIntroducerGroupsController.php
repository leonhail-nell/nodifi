<?php

declare(strict_types=1);

namespace App\ReferralHubs\Http\Controllers;

use App\Data\Groups\GroupListData;
use App\Http\Controllers\Controller;
use App\ReferralHubs\Actions\GetPrivateIntroducerGroups;
use Illuminate\Http\Request;
use Spatie\LaravelData\DataCollection;

class GetPrivateIntroducerGroupsController extends Controller
{
    /**
     * @return \Spatie\LaravelData\DataCollection<array-key, \App\Data\Groups\GroupListData>
     */
    public function __invoke(
        Request $request,
        GetPrivateIntroducerGroups $action,
    ): DataCollection {
        return GroupListData::collect(
            $action($request->authenticatedUser()),
            DataCollection::class
        );
    }
}
