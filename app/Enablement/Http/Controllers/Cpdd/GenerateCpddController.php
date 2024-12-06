<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers\Cpdd;

use App\Documents\Actions\CreditProposalDisclosure as CreditProposalDisclosureDocument;
use App\Documents\Documents;
use App\Enablement\Actions\ValidateCreditProposalDisclosureDocument;
use App\Enablement\Http\Requests\Cpdd\UpdateCpddDetailsRequest;
use App\Models\Application\Application;
use App\Models\Application\CreditProposalDisclosure;
use Gate;

class GenerateCpddController
{
    public function __invoke(
        UpdateCpddDetailsRequest $request,
        Application $application,
        Documents $documents,
        CreditProposalDisclosureDocument $creditProposalDisclosureDocument,
        ValidateCreditProposalDisclosureDocument $validateCreditProposalDisclosureDocument,
    ) {
        Gate::allowIf(
            condition: $application->requiresCpdd(),
            message: 'Application does not require a credit proposal disclosure document.'
        );

        /** @var \App\Models\Application\CreditProposalDisclosure $creditProposalDisclosure */
        $creditProposalDisclosure = CreditProposalDisclosure::updateOrCreate(
            ['application_id' => $application->id],
            [
                'why_this_lender' => $request->input('recommendationReason'),
                'tmd_client_fit' => $request->boolean('meetsTargetMarketDetermination'),
                'tmd_client_recommendation_reason_other' => $request->validated('whyCustomerDoesNotMeetTargetMarket'),
                'referral_payment' => $request->boolean('payingReferralFees'),
                'referral_partner_name' => $request->validated('referralPartnerName'),
                'referral_fee_estimate' => $request->validated('referralFeeEstimate'),
                'referral_fee_method' => $request->validated('referralFeeMethod'),
            ]
        );

        $document = $creditProposalDisclosureDocument->__invoke($creditProposalDisclosure);

        $validateCreditProposalDisclosureDocument->__invoke($document);

        return $documents->generatePdf($document)->download();
    }
}
