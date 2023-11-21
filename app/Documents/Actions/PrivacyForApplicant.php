<?php

declare(strict_types=1);

namespace App\Documents\Actions;

use App\Documents\DataTransferObjects\ACL;
use App\Documents\DataTransferObjects\Applicant;
use App\Documents\DataTransferObjects\CreditRepresentitive;
use App\Documents\Exceptions\DocumentGenerationFailed;
use App\Documents\PrivacyDisclosure;
use App\Models\Application\Person;
use App\Models\Salesforce\Account;
use App\Models\Salesforce\Partner;
use App\Models\Salesforce\Relationship;

class PrivacyForApplicant
{
    public function __invoke(Person $person): PrivacyDisclosure
    {
        $relationship = Relationship::firstWhere('Nodifi_Username__c', $person->application->owner?->username);

        $partner = Partner::find($relationship?->Partner__c);
        throw_if(is_null($partner), DocumentGenerationFailed::noPartner($person->application));

        $licensee = Partner::find($partner->Licensee__c);
        throw_if(is_null($licensee), DocumentGenerationFailed::noLicensee($person->application));

        $account = Account::find($relationship->Associated_Account__c);
        throw_if(is_null($account), DocumentGenerationFailed::noAccount($person->application));

        $acl = ACL::fromPartner($licensee);

        $creditRep = match (true) {
            $relationship->isEmployee() => CreditRepresentitive::fromPartner($partner, $licensee),
            default => CreditRepresentitive::fromRelationship($relationship, $account),
        };

        return new PrivacyDisclosure($creditRep, $acl, Applicant::fromPerson($person));
    }
}
