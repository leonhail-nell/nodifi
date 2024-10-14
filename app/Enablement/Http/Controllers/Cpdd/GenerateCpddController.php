<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers\Cpdd;

use App\Documents\Actions\CreditProposalDisclosure as CreditProposalDisclosureDocument;
use App\Documents\Documents;
use App\Enablement\Http\Requests\Cpdd\UpdateCpddDetailsRequest;
use App\Models\Application\Application;
use App\Models\Application\CreditProposalDisclosure;
use Illuminate\Http\Response;

class GenerateCpddController
{
    public function __invoke(
        UpdateCpddDetailsRequest $request,
        Application $application,
        Documents $documents,
        CreditProposalDisclosureDocument $creditProposalDisclosureDocument,
    ) {
        abort_unless(
            $application->requiresCpdd(),
            Response::HTTP_FORBIDDEN,
            'Application does not require a credit proposal disclosure document.'
        );

        /** @var \App\Models\Application\CreditProposalDisclosure $creditProposalDisclosure */
        $creditProposalDisclosure = CreditProposalDisclosure::updateOrCreate(
            ['application_id' => $application->id],
            [
                'tmd_client_recommendation_reason' => $request->input('recommendationReason'),
            ]
        );

        $document = $creditProposalDisclosureDocument->__invoke($creditProposalDisclosure);

        return $documents->generatePdf($document)->download();
    }
}
