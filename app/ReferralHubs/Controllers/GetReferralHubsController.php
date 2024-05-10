<?php

declare(strict_types=1);

namespace App\ReferralHubs\Controllers;

use App\ApplicationForms\Enums\ApiGroup;
use App\Enums\ReferralHubs\ReferralHubLoanType;
use App\Http\Controllers\Controller;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;
use App\ReferralHubs\Actions\GetReferralHubs;
use App\ReferralHubs\Data\ReferralHubData;
use App\ReferralHubs\Requests\GetReferralHubsRequest;
use Spatie\LaravelData\PaginatedDataCollection;

class GetReferralHubsController extends Controller
{
    #[Operation('Get Referral Hubs')]
    #[Tag(ApiGroup::ReferralHubs->value)]
    #[Request(GetReferralHubsRequest::class)]
    #[Response(ReferralHubData::class, isPaginated: true)]
    public function __invoke(
        GetReferralHubsRequest $request,
        GetReferralHubs $getReferralHubs,
    ): PaginatedDataCollection {
        return ReferralHubData::collection($getReferralHubs(
            loanType: $request->enum('loan_type', ReferralHubLoanType::class),
            hasAgreement: $request->boolean('has_agreement')
        ));
    }
}
