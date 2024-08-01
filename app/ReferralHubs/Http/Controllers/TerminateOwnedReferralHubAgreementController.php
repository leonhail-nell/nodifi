<?php

declare(strict_types=1);

namespace App\ReferralHubs\Http\Controllers;

use App\Enums\ApiGroup;
use App\Http\Controllers\Controller;
use App\Models\Application\ReferralHubAgreement;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;
use App\ReferralHubs\Actions\TerminateOwnedReferralHubAgreement;
use Illuminate\Http\Request;
use Illuminate\Http\Response as HttpResponse;

class TerminateOwnedReferralHubAgreementController extends Controller
{
    #[Operation('Terminate Referral Hub Agreement')]
    #[Tag(ApiGroup::ReferralHubAgreements->value)]
    #[Response(status: HttpResponse::HTTP_NO_CONTENT)]
    public function __invoke(
        Request $request,
        ReferralHubAgreement $referralHubAgreement,
        TerminateOwnedReferralHubAgreement $terminateReferralHubAgreement,
    ): HttpResponse {
        $terminateReferralHubAgreement($request->user(), $referralHubAgreement);

        return response()->noContent();
    }
}
