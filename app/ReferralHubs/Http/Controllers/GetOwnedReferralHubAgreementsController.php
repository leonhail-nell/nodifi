<?php

declare(strict_types=1);

namespace App\ReferralHubs\Http\Controllers;

use App\Enums\ApiGroup;
use App\Http\Controllers\Controller;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;
use App\ReferralHubs\Actions\GetOwnedReferralHubAgreements;
use App\ReferralHubs\Data\ReferralHubAgreementData;
use App\ReferralHubs\Http\Requests\GetOwnedReferralHubAgreementsRequest;
use Spatie\LaravelData\PaginatedDataCollection;

class GetOwnedReferralHubAgreementsController extends Controller
{
    #[Operation('Get Owned Referral Hub Agreements')]
    #[Tag(ApiGroup::ReferralHubsOwned->value)]
    #[Response(ReferralHubAgreementData::class, isCollection: true, isPaginated: true)]
    public function __invoke(
        GetOwnedReferralHubAgreementsRequest $request,
        GetOwnedReferralHubAgreements $getOwnedReferralHubAgreements,
    ): PaginatedDataCollection {
        return ReferralHubAgreementData::collection(
            $getOwnedReferralHubAgreements(
                user: $request->user(),
                perPage: $request->rowsPerPage(),
                page: $request->page(),
            )
        );
    }
}
