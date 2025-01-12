<?php

declare(strict_types=1);

namespace App\ReferralHubs\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Application\ReferralHubAgreement;
use App\ReferralHubs\Actions\TerminateOwnedReferralHubAgreement;
use Illuminate\Http\Request;
use Illuminate\Http\Response as HttpResponse;

class TerminateOwnedReferralHubAgreementController extends Controller
{
    public function __invoke(
        Request $request,
        ReferralHubAgreement $referralHubAgreement,
        TerminateOwnedReferralHubAgreement $terminateReferralHubAgreement,
    ): HttpResponse {
        $terminateReferralHubAgreement($request->user(), $referralHubAgreement);

        return response()->noContent();
    }
}
