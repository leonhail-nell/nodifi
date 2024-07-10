<?php

declare(strict_types=1);

namespace App\PartnerPortal\Referrals\Http\Controllers;

use App\Enums\ApiGroup;
use App\Models\Application\ReferralHub;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;
use App\PartnerPortal\Referrals\Actions\ListReferrals;
use App\PartnerPortal\Referrals\Data\Responses\ReferralData;
use App\PartnerPortal\Referrals\Http\Requests\ListReferralsRequest;
use App\User;

readonly class ListReferralsController
{
    #[Operation('List of Referrals')]
    #[Tag(ApiGroup::PartnerPortalReferrals->value)]
    #[Request(ListReferralsRequest::class)]
    #[Response(ReferralData::class, isCollection: true, isPaginated: true)]
    public function __invoke(
        ListReferrals $listReferrals,
        ListReferralsRequest $request,
    ) {
        return $listReferrals(
            user: $request->user(),
            referralHub: ReferralHub::find($request->input('referralHub')),
            status: ApplicationStatus::tryFrom($request->input('status')),
            dateFrom: $request->date('dateFrom'),
            dateTo: $request->date('dateTo'),
            name: $request->nameFilter(),
            userFilter: User::find($request->userFilter()),
        );
    }
}
