<?php

declare(strict_types=1);

namespace App\ReferralHubs\Http\Controllers\Agreement;

use App\Enums\ApiGroup;
use App\Http\Controllers\Controller;
use App\Models\Application\ReferralHub;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;
use App\ReferralHubs\Actions\Agreement\SendReferralHubAgreement;
use App\ReferralHubs\Data\ReferralHubAgreementMetaData;
use Illuminate\Http\Request;
use Illuminate\Http\Response as HttpResponse;

class SendReferralHubAgreementController extends Controller
{
    #[Operation('Send Referral Hub Agreement')]
    #[Tag(ApiGroup::ReferralHubAgreements->value)]
    #[Response(ReferralHubAgreementMetaData::class, status: HttpResponse::HTTP_NO_CONTENT)]
    public function __invoke(
        Request $request,
        ReferralHub $referralHub,
        SendReferralHubAgreement $sendReferralHubAgreement,
    ): HttpResponse {
        $sendReferralHubAgreement($request->user(), $referralHub);

        return response()->noContent();
    }
}
