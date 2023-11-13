<?php

declare(strict_types=1);

namespace App\Documents\DataTransferObjects;

use App\Models\Salesforce\Partner;

readonly class IDR
{
    public function __construct(public string $address, public string $email, public string $phone)
    {
    }

    public static function fromPartner(Partner $partner)
    {
        return new static(
            address: $partner->IDR_Full_Address__c,
            phone: $partner->IDR_Contact_Phone__c,
            email: $partner->IDR_Contact_Email__c
        );
    }
}
