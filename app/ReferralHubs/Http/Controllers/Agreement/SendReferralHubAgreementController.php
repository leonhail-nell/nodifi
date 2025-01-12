<?php

declare(strict_types=1);

namespace App\ReferralHubs\Http\Controllers\Agreement;

use App\Http\Controllers\Controller;
use App\Models\Application\ReferralHub;
use App\ReferralHubs\Actions\Agreement\SendReferralHubAgreement;
use Illuminate\Http\Request;
use Illuminate\Http\Response as HttpResponse;

class SendReferralHubAgreementController extends Controller
{
    public function __invoke(
        Request $request,
        ReferralHub $referralHub,
        SendReferralHubAgreement $sendReferralHubAgreement,
    ): HttpResponse {
        $sendReferralHubAgreement($request->user(), $referralHub);

        return response()->noContent();
    }
}
