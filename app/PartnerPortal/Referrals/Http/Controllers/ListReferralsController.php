<?php

declare(strict_types=1);

namespace App\PartnerPortal\Referrals\Http\Controllers;

use App\Models\Application\ReferralHub;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\PartnerPortal\Referrals\Actions\ListReferrals;
use App\PartnerPortal\Referrals\Data\Responses\ReferralData;
use App\PartnerPortal\Referrals\Http\Requests\ListReferralsRequest;
use App\User;
use Spatie\LaravelData\PaginatedDataCollection;

readonly class ListReferralsController
{
    public function __invoke(
        ListReferralsRequest $request,
        ListReferrals $listReferrals,
    ): PaginatedDataCollection {
        return ReferralData::collect(
            $listReferrals(
                user: $request->user(),
                page: $request->page(),
                perPage: $request->rowsPerPage(),
                referralHub: ReferralHub::find($request->input('referralHub')),
                statuses: $request->collect('statuses')->map(fn ($status) => ApplicationStatus::tryFrom($status))->toArray(),
                dateFrom: $request->date('dateFrom'),
                dateTo: $request->date('dateTo'),
                name: $request->nameFilter(),
                userFilter: User::find($request->userFilter()),
            ),
            PaginatedDataCollection::class
        );
    }
}
