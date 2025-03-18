<?php

declare(strict_types=1);

namespace App\Documents\Actions;

use App\Documents\CreditProposalDisclosureDocument;
use App\Documents\Exceptions\DocumentGenerationFailed;
use App\Documents\MyCRMCreditProposalDisclosureDocument;
use App\Documents\SalesforceCreditProposalDisclosureDocument;
use App\Features\DocumentDataViaMyCRM;
use App\Models\Application\CreditProposalDisclosure as CPD;
use App\Models\Salesforce\Partner;
use App\Models\Salesforce\Relationship;
use App\MyCRM\MyCrm;
use Feature;
use RuntimeException;

class CreditProposalDisclosure
{
    public function __construct(protected MyCrm $mycrm) {}

    public function __invoke(CPD $cpd): CreditProposalDisclosureDocument
    {
        return Feature::for($cpd->application?->loan_writer)->active(DocumentDataViaMyCRM::class)
            ? $this->createWithDataFromMyCRM($cpd)
            : $this->createWithDataFromSalesforce($cpd);
    }

    protected function createWithDataFromSalesforce(CPD $cpd): CreditProposalDisclosureDocument
    {
        $relationship = Relationship::forApplication($cpd->application);

        $partner = Partner::find($relationship?->Partner__c);
        throw_if(is_null($partner), DocumentGenerationFailed::noPartner($cpd->application));

        return new SalesforceCreditProposalDisclosureDocument(
            applicant: $cpd->application->primaryApplicant(),
            application: $cpd->application,
            relationship: $relationship,
            partner: $partner,
        );
    }

    protected function createWithDataFromMyCRM(CPD $cpd): CreditProposalDisclosureDocument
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
