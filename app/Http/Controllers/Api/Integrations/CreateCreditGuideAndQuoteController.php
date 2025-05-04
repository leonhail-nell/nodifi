<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Integrations;

use App\Documents\Documents;
use App\Documents\MyCRMCreditGuideAndQuote;
use App\Enums\RequestHeader;
use App\Http\Requests\Api\Integrations\CreateCreditGuideAndQuoteRequest;
use App\MyCRM\MyCrm;
use Dedoc\Scramble\Attributes\Group;
use Dedoc\Scramble\Attributes\HeaderParameter;

#[Group('Integration Partners')]
class CreateCreditGuideAndQuoteController
{
    /**
     * Create a Credit Guide and Quote for an applicant.
     *
     * Returns a PDF document of the Credit Guide and Quote for the specified applicant.
     *
     * If HTML is required, send the appropriate `Accept` header.
     */
    #[
        HeaderParameter(
            name: RequestHeader::NodifiGroupId->value,
            description: 'The Nodifi group that is the credit representative.',
            required: true,
            type: 'integer',
            example: 1032149329925259264
        ),
        HeaderParameter(
            name: RequestHeader::NodifiUserId->value,
            description: "The Nodifi user that is the credit representative's loan writer.",
            required: true,
            type: 'integer',
            example: 1032149333775630336
        ),
        HeaderParameter(
            name: RequestHeader::RequestId->value,
            description: 'String to uniquely identify this request. A UUID (v7) will be generated if not specified.',
            required: false,
            type: 'string',
            example: '0195f519-4dbb-70d7-add7-cf2f5eea604f'
        ),
        HeaderParameter(
            name: 'Accept',
            description: 'This endpoint will return a PDF by default. If HTML is required, send the accept header.',
            required: false,
            type: 'string',
            example: 'text/html'
        ),
    ]
    public function __invoke(
        CreateCreditGuideAndQuoteRequest $request,
        MyCrm $mycrm,
        Documents $documents,
    ) {
        $userId = (int) $request->loanWriter()->mycrm_id;

        $connector = $mycrm->onBehalfOfUser($userId);

        $document = new MyCRMCreditGuideAndQuote(
            applicantName: $request->applicantName(),
            creditRep: $request->group(),
            loanWriter: $request->loanWriter(),
            creditLicense: $connector->brokers()->license($userId),
            topLenders: $connector->brokers()->topLenders($userId),
            customerSignature: $request->input('signature'),
            dateSigned: $request->input('dateSigned'),
        );

        return match (true) {
            $request->header('Accept') === 'text/html' => $documents->generateHtml($document)->html(),
            default => $documents->generatePdf($document)->download()
        };
    }
}
