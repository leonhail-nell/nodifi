<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Documents\Actions\CreditProposalDisclosure;
use App\Documents\Documents;
use App\Http\Requests\GenerateCreditProposalDisclosureRequest;
use App\Models\Application\Application;

class GenerateCreditProposalDisclosure
{
    public function __construct(
        private CreditProposalDisclosure $creditProposalDisclosure,
        private Documents $documents,
    ) {}

    public function __invoke(GenerateCreditProposalDisclosureRequest $request, Application $application)
    {
        $document = $this->creditProposalDisclosure->__invoke($application->creditProposalDisclosure);

        return $this->documents->generatePdf($document)->download();
    }
}
