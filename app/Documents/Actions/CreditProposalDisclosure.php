<?php

declare(strict_types=1);

namespace App\Documents\Actions;

use App\Documents\CreditProposalDisclosureDocument;
use App\Documents\Exceptions\DocumentGenerationFailed;
use App\Models\Application\CreditProposalDisclosure as CPD;
use App\Models\Salesforce\Partner;
use App\Models\Salesforce\Relationship;

class CreditProposalDisclosure
{
    public function __invoke(CPD $cpd): CreditProposalDisclosureDocument
    {
        $relationship = Relationship::firstWhere('Nodifi_Username__c', $cpd->application->owner?->username);

        $partner = Partner::find($relationship?->Partner__c);
        throw_if(is_null($partner), DocumentGenerationFailed::noPartner($cpd->application));

        return new CreditProposalDisclosureDocument(
            applicant: $cpd->application->primaryApplicant(),
            application: $cpd->application,
            relationship: $relationship,
            partner: $partner,
        );
    }
}
