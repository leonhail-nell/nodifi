<?php

declare(strict_types=1);

namespace App\Documents\DataTransferObjects;

use App\Models\Salesforce\Account;
use App\Models\Salesforce\Partner;
use App\Models\Salesforce\Relationship;

//TODO rename to Broker
readonly class CreditRepresentitive
{
    public function __construct(
        public string $name,
        public string $entityName,
        public string $address,
        public string $phone,
        public string $abn,
        public Top6 $top6,
        public ?string $number = null
    ) {
    }

    public static function fromPartner(Partner $partner, Partner $licensee)
    {

        return new static(
            name: $partner->Legal_Entity_Name_Text__c,
            entityName: $partner->Legal_Entity_Name_Text__c,
            address: $partner->Full_Address__c,
            phone: '',
            abn: $partner->Partner_ABN1__c,
            top6: new Top6(
                new Lender($licensee->CR_Licensee_Lender_1__c),
                new Lender($licensee->CR_Licensee_Lender_2__c),
                new Lender($licensee->CR_Licensee_Lender_3__c),
                new Lender($licensee->CR_Licensee_Lender_4__c),
                new Lender($licensee->CR_Licensee_Lender_5__c),
                new Lender($licensee->CR_Licensee_Lender_6__c),
            ),
            number: $partner->Credit_Authority_Number__c,

        );
    }

    public static function fromRelationship(Relationship $relationship, Account $account)
    {
        return new static(
            name: $relationship->Contact_Name__c,
            entityName: 'N/A',
            address: $account->Full_Address__c,
            phone: $account->Rel_Mobile_Phone__c,
            abn: $relationship->Contractor_ABN__c,
            top6: new Top6(
                new Lender($relationship->rel_creditrep_lender1__c),
                new Lender($relationship->rel_creditrep_lender2__c),
                new Lender($relationship->rel_creditrep_lender3__c),
                new Lender($relationship->rel_creditrep_lender4__c),
                new Lender($relationship->rel_creditrep_lender5__c),
                new Lender($relationship->rel_creditrep_lender6__c),
            ),
            number: $relationship->ACR_Number__c,

        );
    }
}
