<?php

namespace App\Models\Salesforce;

use Lester\EloquentSalesForce\Model;

class Relationship extends Model
{
    public $table = 'Relationship__c';

    public $columns = [
        'Id',
        'Partner__c',
        'Associated_Account__c',
        'Nodifi_Username__c',
        'Contact_Name__c',
        'Contact_Email__c',
        'Contact_Email1__c',
        'Contact_Mobile1__c',
        'ACR_Number__c',
        'Credit_Rep_or_Employee__c',
        'Contractor_ABN__c',
        'rel_creditrep_lender1__c',
        'rel_creditrep_lender2__c',
        'rel_creditrep_lender3__c',
        'rel_creditrep_lender4__c',
        'rel_creditrep_lender5__c',
        'rel_creditrep_lender6__c',
    ];

    public function isEmployee(): bool
    {
        return $this->attributes['Credit_Rep_or_Employee__c'] === CreditRepOrEmployee::Employee->value;
    }

    public function isCreditRepresentitive(): bool
    {
        return $this->attributes['Credit_Rep_or_Employee__c'] === CreditRepOrEmployee::CreditRepresentative->value;
    }
}
