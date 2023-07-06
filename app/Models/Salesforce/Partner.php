<?php

namespace App\Models\Salesforce;

use Lester\EloquentSalesForce\Model;

/**
 * @property string $Credit_Authority_Type__c
 * @property string $Credit_Authority_Number__c
 */
class Partner extends Model
{
    public $table = 'Partner__c';

    public $columns = [
        'Id',
        'Name',
        'Legal_Entity_Name__c',
        'Partner_ABN1__c',
        'Full_Address__c',
        'Partner_Phone__c',
        'Authorised_Officer_Email__c',
        'Registered_Business_Name__c',
        'Credit_Authority_Type__c',
        'Credit_Authority_Number__c',
    ];

    public function isCreditRepresentitive(): bool
    {
        return $this->Credit_Authority_Type__c == CreditAuthorityType::CreditRepresentitive;
    }

    public function isCreditLicensee(): bool
    {
        return $this->Credit_Authority_Type__c == CreditAuthorityType::CreditLicenseHolder;
    }

    public function crn(): ?string
    {
        return $this->isCreditRepresentitive() ? $this->Credit_Authority_Number__c : null;
    }

    public function acl(): ?string
    {
        return $this->isCreditLicensee() ? $this->Credit_Authority_Number__c : null;
    }
}
