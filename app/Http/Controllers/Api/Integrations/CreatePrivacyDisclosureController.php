<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Integrations;

use App\Documents\Documents;
use App\Documents\PrivacyDisclosure;
use App\Enums\RequestHeader;
use App\Http\Requests\Api\Integrations\CreatePrivacyDisclosureRequest;
use Dedoc\Scramble\Attributes\Group;
use Dedoc\Scramble\Attributes\HeaderParameter;

#[Group('Integration Partners')]
class CreatePrivacyDisclosureController
{
    /**
     * Create a Privacy Disclosure Statement for an applicant.
     *
     * Returns a PDF document of the Privacy Disclosure Statement for the specified applicant.
     *
     * If HTML is required, send the appropriate `Accept` header.
     */
    #[
        HeaderParameter(
            name: RequestHeader::NodifiGroupId->value,
            description: 'The Nodifi group that is the partner.',
            required: true,
            type: 'integer',
            example: 1032149329925259264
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
        CreatePrivacyDisclosureRequest $request,
        Documents $documents,
    ) {
        $document = PrivacyDisclosure::forExternalCollaborator(
            partner: $request->group(),
            applicantName: $request->applicantName(),
            dateSigned: $request->input('dateSigned'),
            signature: $request->input('signature'),
        );

        return match (true) {
            $request->header('Accept') === 'text/html' => $documents->generateHtml($document)->html(),
            default => $documents->generatePdf($document)->download()
        };
    }
}
