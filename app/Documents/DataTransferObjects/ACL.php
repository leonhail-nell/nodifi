<?php

declare(strict_types=1);

namespace App\Documents\DataTransferObjects;

use App\Models\Salesforce\Partner;

readonly class ACL
{
    public function __construct(
        public string $number,
        public string $entityName,
        public string $address,
        public string $email,
        public string $abn,
        public string $phone,
        public Top6 $top6,
    ) {
    }

    public static function fromPartner(Partner $partner): self
    {
        return new static(
            number: $partner->Credit_Authority_Number__c,
            entityName: $partner->Legal_Entity_Name_Text__c,
            address: $partner->Full_Address__c,
            email: $partner->Partner_Email__c ?? 'N/A',
            phone: $partner->Partner_Phone__c ?? 'N/A',
            abn: $partner->Partner_ABN1__c,
            top6: new Top6(
                new Lender($partner->CR_Licensee_Lender_1__c),
                new Lender($partner->CR_Licensee_Lender_2__c),
                new Lender($partner->CR_Licensee_Lender_3__c),
                new Lender($partner->CR_Licensee_Lender_4__c),
                new Lender($partner->CR_Licensee_Lender_5__c),
                new Lender($partner->CR_Licensee_Lender_6__c),
            ),
        );
    }
}
