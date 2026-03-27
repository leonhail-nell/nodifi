<?php

declare(strict_types=1);

namespace App\Crm\Deals\Http\Controllers;

use App\Crm\Deals\Data\Responses\IntroducerGroupData;
use App\Models\Application\Group;
use Illuminate\Http\Request;

final readonly class GetIntroducerGroupsController
{
    public function __invoke(Request $request)
    {
        $brokerGroup = $request
            ->authenticatedUser()
            ->defaultGroupOrFail();

        return $brokerGroup
            ->afxGroups()
            ->map(fn (Group $group) => IntroducerGroupData::fromGroup($group, $brokerGroup)->afx())
            ->concat($brokerGroup->partnerGroups()->map(fn (Group $group) => IntroducerGroupData::fromGroup($group, $brokerGroup)))
            ->sortBy->name
            ->values();
    }
}
