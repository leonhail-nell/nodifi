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
        'Licensee_Full_Address__c',
        'CR_Licensee_Lender_1__c',
        'CR_Licensee_Lender_2__c',
        'CR_Licensee_Lender_3__c',
        'CR_Licensee_Lender_4__c',
        'CR_Licensee_Lender_5__c',
        'CR_Licensee_Lender_6__c',
        'CR_Licensee_IDR_Phone__c',
        'CR_Licensee_IDR_Email__c',
        'Partner_Email__c',
        'InvTo_Address_L1__c',
        'InvTo_Address_L2__c',
        'Top_6_Lender_1__c',
        'Top_6_Lender_2__c',
        'Top_6_Lender_3__c',
        'Top_6_Lender_4__c',
        'Top_6_Lender_5__c',
        'Top_6_Lender_6__c',
        'Licensee_Top_6_1__c',
        'Licensee_Top_6_2__c',
        'Licensee_Top_6_3__c',
        'Licensee_Top_6_4__c',
        'Licensee_Top_6_5__c',
        'Licensee_Top_6_6__c',
        'Licensee_Name__c',
        'Licensee_ABN__c',
    ];

    public function isCreditRepresentitive(): bool
    {
        return $this->attributes['Credit_Authority_Type__c'] === CreditAuthorityType::CreditRepresentitive->value;
    }

    public function isCreditLicensee(): bool
    {
        return $this->attributes['Credit_Authority_Type__c'] === CreditAuthorityType::CreditLicenseHolder->value;
    }

    public function crn(): ?string
    {
        return $this->isCreditRepresentitive() ? $this->attributes['Credit_Authority_Number__c'] : null;
    }

    public function acl(): ?string
    {
        return $this->isCreditLicensee() ? $this->attributes['Credit_Authority_Number__c'] : null;
    }

    public function idrPhone(): ?string
    {
        return $this->isCreditLicensee() ? $this->attributes['IDR_Contact_Phone__c'] : $this->attributes['CR_Licensee_IDR_Phone__c'];
    }

    public function idrEmail(): ?string
    {
        return $this->isCreditLicensee() ? $this->attributes['IDR_Contact_Email__c'] : $this->attributes['CR_Licensee_IDR_Email__c'];
    }

    public function licenseeName(): ?string
    {
        return $this->isCreditLicensee() ? $this->attributes['Legal_Entity_Name_Text__c'] : $this->attributes['Licensee_Name__c'];
    }

    public function licenseeAbn(): ?string
    {
        return $this->isCreditLicensee() ? $this->attributes['Partner_ABN1__c'] : $this->attributes['Licensee_ABN__c'];
    }

    public function licenseeAcl(): ?string
    {
        return $this->isCreditLicensee() ? $this->acl() : $this->attributes['Licensee_ACL__c'];
    }

    public function licenseeFullAddress(): ?string
    {
        return $this->isCreditLicensee() ? $this->attributes['Full_Address__c'] : $this->attributes['Licensee_Full_Address__c'];
    }

    public function licenseePhone(): ?string
    {
        return $this->isCreditLicensee() ? $this->attributes['Partner_Phone__c'] : $this->attributes['CR_Licensee_IDR_Phone__c'];
    }

    public function licenseeLender1(): ?string
    {
        return $this->isCreditLicensee() ? $this->attributes['Top_6_Lender_1__c'] : $this->attributes['Licensee_Top_6_1__c'];
    }

    public function licenseeLender2(): ?string
    {
        return $this->isCreditLicensee() ? $this->attributes['Top_6_Lender_2__c'] : $this->attributes['Licensee_Top_6_2__c'];
    }

    public function licenseeLender3(): ?string
    {
        return $this->isCreditLicensee() ? $this->attributes['Top_6_Lender_3__c'] : $this->attributes['Licensee_Top_6_3__c'];
    }

    public function licenseeLender4(): ?string
    {
        return $this->isCreditLicensee() ? $this->attributes['Top_6_Lender_4__c'] : $this->attributes['Licensee_Top_6_4__c'];
    }

    public function licenseeLender5(): ?string
    {
        return $this->isCreditLicensee() ? $this->attributes['Top_6_Lender_5__c'] : $this->attributes['Licensee_Top_6_5__c'];
    }

    public function licenseeLender6(): ?string
    {
        return $this->isCreditLicensee() ? $this->attributes['Top_6_Lender_6__c'] : $this->attributes['Licensee_Top_6_6__c'];
    }
}
