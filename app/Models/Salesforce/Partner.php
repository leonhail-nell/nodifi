<?php

namespace App\Models\Salesforce;

use Lester\EloquentSalesForce\Model;

class Partner extends Model
{
    public $table = 'Partner__c';

    public $columns = [
        'Id',
        'Name',
        'Legal_Entity_Name__c',
        'Legal_Entity_Name_Text__c',
        'Partner_ABN1__c',
        'Full_Address__c',
        'Partner_Phone__c',
        'Authorised_Officer_Email__c',
        'Registered_Business_Name__c',
        'Credit_Authority_Type__c',
        'Credit_Authority_Number__c',
        'IDR_Contact_Email__c',
        'IDR_Contact_Phone__c',
        'IDR_Full_Address__c',
        'Licensee__c',
        'Licensee_ACL__c',
        'CR_Licensee_Lender_1__c',
        'CR_Licensee_Lender_2__c',
        'CR_Licensee_Lender_3__c',
        'CR_Licensee_Lender_4__c',
        'CR_Licensee_Lender_5__c',
        'CR_Licensee_Lender_6__c',
        'Partner_Email__c',
    ];

    public function isCreditRepresentitive(): bool
    {
        return $this->attributes['Credit_Authority_Type__c'] == CreditAuthorityType::CreditRepresentitive;
    }

    public function isCreditLicensee(): bool
    {
        return $this->attributes['Credit_Authority_Type__c'] == CreditAuthorityType::CreditLicenseHolder;
    }

    public function crn(): ?string
    {
        return $this->isCreditRepresentitive() ? $this->attributes['Credit_Authority_Number__c'] : null;
    }

    public function acl(): ?string
    {
        return $this->isCreditLicensee() ? $this->attributes['Credit_Authority_Number__c'] : null;
    }
}
