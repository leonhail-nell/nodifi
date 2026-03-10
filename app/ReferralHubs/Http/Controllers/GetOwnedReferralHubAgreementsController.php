<?php

declare(strict_types=1);

namespace App\ReferralHubs\Http\Controllers;

use App\Http\Controllers\Controller;
use App\ReferralHubs\Actions\GetOwnedReferralHubAgreements;
use App\ReferralHubs\Data\ReferralHubAgreementData;
use App\ReferralHubs\Http\Requests\GetOwnedReferralHubAgreementsRequest;
use Spatie\LaravelData\PaginatedDataCollection;

class GetOwnedReferralHubAgreementsController extends Controller
{
    public function __invoke(
        GetOwnedReferralHubAgreementsRequest $request,
        GetOwnedReferralHubAgreements $getOwnedReferralHubAgreements,
    ) {
        return ReferralHubAgreementData::collect(
            $getOwnedReferralHubAgreements(
                user: $request->user(),
                perPage: $request->rowsPerPage(),
                page: $request->page(),
                filter: $request->input('filter'),
            ),
            PaginatedDataCollection::class
        );
    }
}
