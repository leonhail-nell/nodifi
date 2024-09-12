<?php

declare(strict_types=1);

namespace App\ReferralHubs\Http\Controllers;

use App\Enums\ApiGroup;
use App\Enums\AuState;
use App\Enums\ReferralHubs\ReferralHubLoanType;
use App\Http\Controllers\Controller;
use App\Models\Application\ReferralHub;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;
use App\ReferralHubs\Actions\GetReferralHubs;
use App\ReferralHubs\Data\ReferralHubData;
use App\ReferralHubs\Http\Requests\GetReferralHubsRequest;
use Spatie\LaravelData\PaginatedDataCollection;

class GetReferralHubsController extends Controller
{
    #[Operation('Get Referral Hubs')]
    #[Tag(ApiGroup::ReferralHubs->value)]
    #[Request(GetReferralHubsRequest::class)]
    #[Response(ReferralHubData::class, isCollection: true, isPaginated: true)]
    public function __invoke(
        GetReferralHubsRequest $request,
        GetReferralHubs $getReferralHubs,
    ): PaginatedDataCollection {
        return ReferralHubData::collection(
            $getReferralHubs(
                user: $request->user(),
                loanType: $request->enum('loan_type', ReferralHubLoanType::class),
                state: $request->enum('state', AuState::class),
                hasAgreement: $request->boolean('has_agreement'),
                loanTypes: $request->input('loan_types'),
                name: $request->input('name'),
                supportsCoPilot: $request->filled('supports_co_pilot') ? $request->boolean('supports_co_pilot') : null,
            )->through(fn (ReferralHub $hub) => ReferralHubData::fromReferralHub(
                referralHub: $hub,
                user: $request->user(),
            ))
        );
    }
}
