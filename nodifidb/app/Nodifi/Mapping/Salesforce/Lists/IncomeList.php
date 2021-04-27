<?php

namespace App\Nodifi\Mapping\Salesforce\Lists;

use App\Http\Helpers\LeadRelatedDataHelpers as Helpers;
use App\Nodifi\Mapping\Salesforce\ApplicationToRelatedData;

class IncomeList extends ApplicationToRelatedData
{
    private $resource, $object, $levin, $count, $roleList, $calculations, $loans, $address_list, $fo_resource;
    
    public function getList()
    {
        $this->resource = "Income";
        $this->sf_object = "Income1__c";
        $this->levin = time();
        $this->count = 0;
        
        $accountRoleList = new AccountRoleList();
        list($accountList,$roleList) = $accountRoleList->getList();
        
        $this->roleList = $roleList;
        $this->calculations = $this->resources['calculations'];
        $this->loans = $this->resources['loans'];
        $addresses = ($this->resources['addresses']) ?? null;
        $this->address_list = Helpers::getAddressList($addresses);
        $this->fo_resource = ['assets','expenses','liabilities'];
        $incomes = $this->resources['incomes'];
        
        if(is_array($incomes)){

            foreach ($incomes as $income) {
                
                    $address_id     = "";
                    $relationships  = $income['relationships'];
                    $attributes     = $income['attributes'];

                    $kind           = $relationships['kind']['data']['id'];
                    $accounts       = array($relationships['businesses']['data'], $relationships['people']['data']);

                    if (!empty($relationships['address']['data'])) {
                        $address_id  = $relationships['address']['data']['id'];
                    }

                    $incomeList[$income['id']] = $this->getIncomeMapping($attributes, $address_id, $relationships, $kind, $accounts);
                    
                    $this->count++;
            }

            return $incomeList;
            
        }
        
        
    }


    private function getaddressMapping($asset_type, $sf_address_id)
    {
        switch ($asset_type) {
            case 'PAYG Employment':
                return  ["Employer_Address__c" => $sf_address_id];
                break;
            case 'Rental Income':
                return  ["Investment_Property_Address__c" => $sf_address_id];
                break;
            default:
                return  ["Address__c" => $sf_address_id];
                break;
        }

    }

    private function getIncomeMapping($attributes, $address_id, $relationships, $kind, $accounts)
    {

        $relatedRole = $this->getRelatedRole($accounts);
        $sf_address_id = Helpers::getRelatedAddress($address_id, $this->address_list);


        list($parent_kind, $child_kind) = Helpers::getParentChildKind('Income', $kind);
        $mostParent = Helpers::getMostParentKindName('Income', $kind);
        list($asset_type, $sub_asset_type) = Helpers::getAssetSubAssetType($parent_kind, $child_kind, $mostParent);

        $income_list = [
            "attributes" => [
                "type" => "Income1__c"
            ],
            "relationships"                         =>      Helpers::getRelFoLinks($relationships,$this->fo_resource),
            "RecordTypeId"                          =>      Helpers::getRecordTypeId($this->sf_object, $mostParent),
            "Income_Type__c"                        =>      $asset_type,
            "Role__c"                               =>      $relatedRole,
            "Application1__c"                       =>      "levin-".$this->levin."-Application__c-0",    
            //"Address__c"                            =>      $sf_address_id,
            "Income_Situation__c"                   =>      $attributes['income-situation'] . ' Income',
            "Income_Period__c"                      =>      $attributes['income-period'],
            "Benefit_Amount__c"                     =>      $attributes['benefit-amount'],
            "Lead_Employment_Type__c"               =>      $this->getLeadEmploymentType($kind),
            "ABN_manual__c"                         =>      $attributes['abn'],
            "Additional_Notes__c"                   =>      $attributes['additional-notes'],
            "Bonus_monthly_net__c"                  =>      $attributes['bonus-monthly-net'],
            "Business_Name__c"                      =>      $attributes['business-name'],
            "Commission_monthly_net__c"             =>      $attributes['commission-monthly-net'],
            "Contact_Person_Direct_Mobile_Phone__c" =>      $attributes['contact-person-direct-mobile'],
            "Depreciation__c"                       =>      $attributes['depreciation'],
            "Employer_Name__c"                      =>      $attributes['employer-name'],
            "Employment_Contact_Person__c"          =>      $attributes['employment-contact-person'],
            "Employment_Job_Status__c"              =>      $attributes['employment-job-status'],
            "Employment_On_Probation__c"            =>      $attributes['employment-on-probation'],
            "End_Date__c"                           =>      $attributes['end-date'],
            "Gross_Annual_Income__c"                =>      $attributes['gross-annual-income'],
            "Income_Additional_Comments__c"         =>      $attributes['income-additional-comments'],
            "Income_Verification_Method__c"         =>      $attributes['income-verification-method'],
            "Investment_Income__c"                  =>      $attributes['investment-income'],
            "Job_Title__c"                          =>      $attributes['job-title'],
            "Lead_Employment_Situation__c"          =>      $attributes['income-situation'],
            "Nature_of_Business__c"                 =>      $attributes['nature-of-business'],
            "Net_Income__c"                         =>      $attributes['net-income'],
            "Net_Monthly_Amount__c"                 =>      $attributes['net-monthly-amount'],
            "Net_Standard_Pay__c"                   =>      $attributes['net-standard-pay'],
            "No_Income_Reason__c"                   =>      $attributes['no-income-reason'],
            "Other_Benefit_Description__c"          =>      $attributes['other-benefit-description'],
            "Overtime_Pay_monthly_net__c"           =>      $attributes['overtime-pay-monthly-net'],
            "Profit_Before_Tax_Annual__c"           =>      $attributes['profit-before-tax-annual'],
            "Reporting_Period__c"                   =>      $attributes['reporting-period'],
            "Revenue__c"                            =>      $attributes['revenue'],
            "Same_Industry__c"                      =>      $attributes['same-industry'],
            "Self_Employed_Date_Registered_ABN__c"  =>      $attributes['self-employed-date-registered-abn'],
            "Self_Employed_Date_Registered_GST__c"  =>      $attributes['self-employed-date-registered-gst'],
            "Self_Employed_GST_Registered__c"       =>      $attributes['self-employed-gst-registered'],
            "Start_Date__c"                         =>      $attributes['start-date'],
            "Work_Allowance_net_monthly__c"         =>      $attributes['work-allowance-net-monthly'],
            "Income_External_Id__c"                 =>      "levin-".$this->levin."-".$this->sf_object."-".$this->count,
            "h_Auto_Create_FO_Share__c"             =>      true,
            "Estimated_Term_in_Months"              =>      $attributes['estimated-term-in-months'],
            "Estimated_Gap_Before_Weeks"            =>      $attributes['estimated-gap-before-in-weeks'],
        ];

        $address = $this->getaddressMapping($asset_type, $sf_address_id);
        return $income_list += $address;
    }
    
    private function getRelatedRole($accounts)
    {
        $relatedRole = Helpers::getRoleBelongsToFO($accounts, $this->roleList);
        $countRelatedRole = count(explode('; ',$relatedRole));
        
        if($countRelatedRole > 1){
        
            $primary_role = Helpers::getPrimaryRole($this->calculations, $this->roleList);
            return $primary_role['Role_External_Id__c'];
        
        } else {
        
            return $relatedRole;
        
        }
        
    }

    private function getLeadEmploymentType($incomeKindId)
    {
        $loanKindId = $this->loans['relationships']['kind']['data']['id'];

        if($loanKindId == "2-5"){
            if($incomeKindId == "12-28" || $incomeKindId == "12-29")
                return Helpers::getKindName($this->resource, $incomeKindId);
            else
                return "Not Gainfully Employed";
        } else {
            return "Self-Employed";
        }
        
    }

}

?>