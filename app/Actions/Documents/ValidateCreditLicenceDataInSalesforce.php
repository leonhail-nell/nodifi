<?php

declare(strict_types=1);

namespace App\Actions\Documents;

use App\Models\Salesforce\CreditAuthorityType;
use App\Models\Salesforce\CreditRepOrEmployee;
use App\Models\Salesforce\Partner;
use App\Models\Salesforce\Relationship;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class ValidateCreditLicenceDataInSalesforce
{
    public function __invoke(Relationship $relationship, Partner $partner): void
    {
        Validator::validate($relationship->getAttributes(), [
            'Credit_Rep_or_Employee__c' => [
                'required',
                Rule::enum(CreditRepOrEmployee::class),
            ],
            'Contact_Name__c' => [
                $this->userIsCreditRep($relationship),
            ],
            'ACR_Number__c' => [
                $this->userIsCreditRep($relationship),
            ],
            'Contact_Mobile1__c' => [
                $this->userIsCreditRep($relationship),
            ],
            'Contact_Email1__c' => [
                $this->userIsCreditRep($relationship),
            ],
        ]);

        Validator::validate($partner->getAttributes(), [
            'Credit_Authority_Type__c' => [
                'required',
                Rule::enum(CreditAuthorityType::class),
            ],
            'IDR_Contact_Phone__c' => [
                $this->partnerIsLicensee($partner),
            ],
            'IDR_Contact_Email__c' => [
                $this->partnerIsLicensee($partner),
            ],
            'Legal_Entity_Name_Text__c' => [
                $this->partnerIsLicenseeOrCreditRepAndUserIsCreditRep($partner, $relationship),
            ],
            'Partner_ABN1__c' => [
                $this->partnerIsLicenseeOrCreditRepAndUserIsCreditRep($partner, $relationship),
            ],
            'Credit_Authority_Number__c' => [
                $this->partnerIsLicenseeOrCreditRepAndUserIsCreditRep($partner, $relationship),
            ],
            'CR_Licensee_IDR_Phone__c' => [
                $this->partnerIsCreditRep($partner),
            ],
            'CR_Licensee_IDR_Email__c' => [
                $this->partnerIsCreditRep($partner),
            ],
            'Licensee_Name__c' => [
                $this->partnerIsCreditRep($partner),
            ],
            'Licensee_ABN__c' => [
                $this->partnerIsCreditRep($partner),
            ],
            'Licensee_ACL__c' => [
                $this->partnerIsCreditRep($partner),
            ],
            'Licensee_Full_Address__c' => [
                $this->partnerIsCreditRep($partner),
            ],
            'Full_Address__c' => [
                $this->partnerIsLicensee($partner),
            ],
            'Top_6_Lender_1__c' => [
                $this->partnerIsLicenseeOrUserIsCreditRep($partner, $relationship),
            ],
            'Top_6_Lender_2__c' => [
                $this->partnerIsLicenseeOrUserIsCreditRep($partner, $relationship),
            ],
            'Top_6_Lender_3__c' => [
                $this->partnerIsLicenseeOrUserIsCreditRep($partner, $relationship),
            ],
            'Top_6_Lender_4__c' => [
                $this->partnerIsLicenseeOrUserIsCreditRep($partner, $relationship),
            ],
            'Top_6_Lender_5__c' => [
                $this->partnerIsLicenseeOrUserIsCreditRep($partner, $relationship),
            ],
            'Top_6_Lender_6__c' => [
                $this->partnerIsLicenseeOrUserIsCreditRep($partner, $relationship),
            ],
            'Licensee_Top_6_1__c' => [
                $this->partnerIsCreditRep($partner),
            ],
            'Licensee_Top_6_2__c' => [
                $this->partnerIsCreditRep($partner),
            ],
            'Licensee_Top_6_3__c' => [
                $this->partnerIsCreditRep($partner),
            ],
            'Licensee_Top_6_4__c' => [
                $this->partnerIsCreditRep($partner),
            ],
            'Licensee_Top_6_5__c' => [
                $this->partnerIsCreditRep($partner),
            ],
            'Licensee_Top_6_6__c' => [
                $this->partnerIsCreditRep($partner),
            ],
            'Partner_Phone__c' => [
                $this->partnerIsLicenseeOrCreditRepAndUserIsCreditRep($partner, $relationship),
            ],
            'InvTo_Address_L1__c' => [
                $this->partnerIsLicenseeOrCreditRepAndUserIsCreditRep($partner, $relationship),
            ],
            'InvTo_Address_L2__c' => [
                $this->partnerIsLicenseeOrCreditRepAndUserIsCreditRep($partner, $relationship),
            ],
        ]);
    }

    public function partnerIsLicensee(Partner $partner)
    {
        return Rule::requiredIf(fn () => $partner->isCreditLicensee());
    }

    public function partnerIsCreditRep(Partner $partner)
    {
        return Rule::requiredIf(fn () => $partner->isCreditRepresentitive());
    }

    private function partnerIsLicenseeOrCreditRepAndUserIsCreditRep(Partner $partner, Relationship $relationship)
    {
        return Rule::requiredIf(fn () => $partner->isCreditLicensee() || ($relationship->isCreditRepresentitive() && $partner->isCreditRepresentitive()));
    }

    private function partnerIsLicenseeOrUserIsCreditRep(Partner $partner, Relationship $relationship)
    {
        return Rule::requiredIf(fn () => $partner->isCreditLicensee() || $relationship->isCreditRepresentitive());
    }

    private function userIsCreditRep(Relationship $relationship)
    {
        return Rule::requiredIf(fn () => $relationship->isCreditRepresentitive());
    }
}
