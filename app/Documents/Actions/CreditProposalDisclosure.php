<?php

declare(strict_types=1);

namespace App\Documents\Actions;

use App\Documents\CreditProposalDisclosureDocument;
use App\Documents\DataTransferObjects\ACL;
use App\Documents\DataTransferObjects\Applicant;
use App\Documents\DataTransferObjects\CPDD;
use App\Documents\DataTransferObjects\CreditRepresentitive;
use App\Documents\DataTransferObjects\Lender;
use App\Documents\DataTransferObjects\Loan;
use App\Documents\DataTransferObjects\Referrer;
use App\Documents\Exceptions\DocumentGenerationFailed;
use App\Models\Application\CreditProposalDisclosure as CPD;
use App\Models\Application\Person;
use App\Models\Salesforce\Account;
use App\Models\Salesforce\Partner;
use App\Models\Salesforce\Relationship;

class CreditProposalDisclosure
{
    public function __invoke(CPD $cpd): CreditProposalDisclosureDocument
    {
        $relationship = Relationship::firstWhere('Nodifi_Username__c', $cpd->application->owner?->username);

        $partner = Partner::find($relationship?->Partner__c);
        throw_if(is_null($partner), DocumentGenerationFailed::noPartner($cpd->application));

        $licensee = Partner::find($partner?->Licensee__c);
        throw_if(is_null($licensee), DocumentGenerationFailed::noLicensee($cpd->application));

        $account = Account::find($relationship->Associated_Account__c);
        throw_if(is_null($account), DocumentGenerationFailed::noAccount($cpd->application));

        $applicants = $cpd->application->people->filter->isApplicant()->map(fn (Person $person) => Applicant::fromPerson($person))->all();

        $acl = ACL::fromPartner($licensee);

        $broker = match (true) {
            $relationship->isEmployee() => CreditRepresentitive::fromPartner($partner, $licensee),
            default => CreditRepresentitive::fromRelationship($relationship, $account),
        };

        return new CreditProposalDisclosureDocument(
            broker: $broker,
            acl: $acl,
            applicant: data_get($applicants, 0),
            coApplicant: data_get($applicants, 1),
            lender: new Lender($cpd->application->loan->actualLender->name),
            loan: Loan::fromLoan($cpd->application->loan),
            referrer: Referrer::fromCreditProposalDisclosure($cpd),
            cpdd: CPDD::fromCreditProposalDisclosure($cpd)
        );
    }
}
