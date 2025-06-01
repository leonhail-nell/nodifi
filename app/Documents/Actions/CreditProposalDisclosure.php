<?php

declare(strict_types=1);

namespace App\Documents\Actions;

use App\Documents\CreditProposalDisclosureDocument;
use App\Documents\MyCRMCreditProposalDisclosureDocument;
use App\Models\Application\CreditProposalDisclosure as CPD;
use App\MyCRM\MyCrm;
use RuntimeException;

class CreditProposalDisclosure
{
    public function __construct(protected MyCrm $mycrm) {}

    public function __invoke(CPD $cpd): CreditProposalDisclosureDocument
    {
        $owner = $cpd->application?->loan_writer;

        throw_if(
            is_null($owner->mycrm_id),
            new RuntimeException("Unable to generate a CPDD without a `mycrm_id`, missing on user {$owner->id}"),
        );

        $creditLicense = $this->mycrm
            ->onBehalfOfUser((int) $owner->mycrm_id)
            ->brokers()
            ->license((int) $owner->mycrm_id);

        return new MyCRMCreditProposalDisclosureDocument(
            applicant: $cpd->application->primaryApplicant(),
            application: $cpd->application,
            creditLicense: $creditLicense,
        );
    }
}
