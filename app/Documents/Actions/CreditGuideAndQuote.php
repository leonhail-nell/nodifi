<?php

declare(strict_types=1);

namespace App\Documents\Actions;

use App\Documents\CreditGuideAndQuote as DocumentsCreditGuideAndQuote;
use App\Documents\DataTransferObjects\ACL;
use App\Documents\DataTransferObjects\Applicant;
use App\Documents\DataTransferObjects\CreditRepresentitive;
use App\Documents\DataTransferObjects\IDR;
use App\Documents\Exceptions\DocumentGenerationFailed;
use App\Models\Application\Person;
use App\Models\Salesforce\Account;
use App\Models\Salesforce\Partner;
use App\Models\Salesforce\Relationship;

class CreditGuideAndQuote
{
    public function __invoke(Person $person): DocumentsCreditGuideAndQuote
    {
        $relationship = Relationship::firstWhere('Nodifi_Username__c', $person->application->owner?->username);

        $partner = Partner::find($relationship?->Partner__c);
        throw_if(is_null($partner), DocumentGenerationFailed::noPartner($person->application));

        $licensee = Partner::find($partner->Licensee__c);
        throw_if(is_null($licensee), DocumentGenerationFailed::noLicensee($person->application));

        $account = Account::find($relationship->Associated_Account__c);
        throw_if(is_null($account), DocumentGenerationFailed::noAccount($person->application));

        $acl = ACL::fromPartner($licensee);
        $idr = IDR::fromPartner($partner);

        $broker = match (true) {
            $relationship->isEmployee() => CreditRepresentitive::fromPartner($partner, $licensee),
            default => CreditRepresentitive::fromRelationship($relationship, $account),
        };

        return new DocumentsCreditGuideAndQuote($broker, $acl, Applicant::fromPerson($person), $idr);
    }
}
