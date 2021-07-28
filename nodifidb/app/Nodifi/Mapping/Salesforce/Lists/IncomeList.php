<?php

namespace App\Nodifi\Mapping\Salesforce\Lists;

use App\Http\Helpers\LeadRelatedDataHelpers as Helpers;

use App\Nodifi\Mapping\Salesforce\ApplicationData;
use Illuminate\Support\Facades\Log;
use App\Models\Application\Application;

class IncomeList
{
    private $resource, $object, $levin, $count, $roleList, $calculations, $loans, $address_list, $fo_resource;
    
    public function getList($roleList)
    {
        $this->resource = "Income";
        $this->sf_object = "Income1__c";
        $this->levin = ApplicationData::$levin;
        $this->count = 0;
        $resources = ApplicationData::$resources;
        
        $this->roleList = $roleList;
        $this->calculations = $resources['calculations'];
        $this->loans = $resources['loans'];
        $this->address_list = ApplicationData::$address_list;

      
        $this->fo_resource = ['assets','expenses','liabilities'];
        $incomes = isset($resources['incomes']) ? $resources['incomes'] : null;

        
        if(is_array($incomes)){

            foreach ($incomes as $income) {
                
                    $address_id     = "";
                    $relationships  = $income['relationships'];
                    $attributes     = $income['attributes'];
                    $application = Application::find($relationships['application']['data']['id']);

                    if( !empty($relationships['businesses']['data']) || !empty($relationships['people']['data'])) {

                        // * Get the most recent flow of the application. Application can have more flows. This is a temporary solution.

                        $flowStatus = $application->getMostRecentFlowStatus();
                        $flow = $flowStatus->flow;
    
                        $accounts       = array($relationships['businesses']['data'], $relationships['people']['data']);

                        $type = !empty($relationships['businesses']['data']) ? 'businesses' : 'people';

                        if (!empty($relationships['address']['data'])) {
                            $address_id  = $relationships['address']['data']['id'];
                        }

                        // * If flow is marketing and Income is Previous, then don't map

                        if (strpos($flow->slug, 'flow-') !== false) {

                            if ($attributes['income-situation'] != 'Previous') {

                                $kind = $relationships['kind']['data']['id']; 
                                $list = $this->getIncomeMapping($attributes, $address_id, $relationships, $kind, $accounts, $type);

                                if ($list != null)
                                    $incomeList[$income['id']] = $list;

                                $this->count++;

                            }

                        }else{

                                $kind = $relationships['kind']['data']['id'];
                                $list = $this->getIncomeMapping($attributes, $address_id, $relationships, $kind, $accounts, $type);

                                if ($list != null)
                                    $incomeList[$income['id']] = $list;

                                $this->count++;

                        }

                    }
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

    private function getIncomeMapping($attributes, $address_id, $relationships, $kind, $accounts, $type)
    {
        
        $relatedRole = $this->getRelatedRole($accounts);
        $sf_address_id = Helpers::getRelatedAddress($address_id, $this->address_list);

        list($parent_kind, $child_kind) = Helpers::getParentChildKind('Income', $kind);
        $mostParent = Helpers::getMostParentKindName('Income', $kind);
        list($asset_type, $sub_asset_type) = Helpers::getAssetSubAssetType($parent_kind, $child_kind, $mostParent);
        
        if($relatedRole != null){
            $income_list = [
                "attributes" => [
                    "type" => "Income1__c"
                ],
                "relationships"                         =>      Helpers::getRelFoLinks($relationships,$this->fo_resource),
                "RecordTypeId"                          =>      Helpers::getRecordTypeId($this->sf_object, $mostParent),
                "Income_Type__c"                        =>      $asset_type,
                "Role__c"                               =>      $relatedRole,
                "Business_Account__c"                   =>      $type == 'businesses' ? Helpers::getRelatedExternalAccount($this->roleList, $relatedRole) : null,
                "Application1__c"                       =>      "levin-".$this->levin."-Application__c-0",    
                "Business_Address__c"                   =>      ($asset_type == 'Self-Employed') ? $sf_address_id : null,
                "Income_Situation__c"                   =>      $attributes['income-situation'] . ' Income',
                "Income_Period__c"                      =>      $attributes['income-period'],
                "Benefit_Amount__c"                     =>      $attributes['benefit-amount'],
                "Lead_Employment_Type__c"               =>      $this->getLeadEmploymentType($kind, $attributes['employment-job-status']),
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
                "Self_Employed_GST_Registered__c"       =>      ($attributes['self-employed-gst-registered'] == "Yes") ? true : false,
                "Start_Date__c"                         =>      $attributes['start-date'],
                "Work_Allowance_net_monthly__c"         =>      $attributes['work-allowance-net-monthly'],
                "Income_External_Id__c"                 =>      "levin-".$this->levin."-".$this->sf_object."-".$this->count,
                "h_Auto_Create_FO_Share__c"             =>      true,
                "Estimated_Term_in_Months"              =>      $attributes['estimated-term-in-months'],
                "Estimated_Gap_Before_Weeks"            =>      $attributes['estimated-gap-before-in-weeks'],
            ];
            
            $address = $this->getaddressMapping($asset_type, $sf_address_id);
            return $income_list += $address;
        } else {
            return null;
        }
        

        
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

    private function getLeadEmploymentType($incomeKindId, $employment_job_status)
    {
        $loanKindId = $this->loans['relationships']['kind']['data']['id'];
        $employment_type = "";

       if($loanKindId == "2-5"){ // Individual
            if($incomeKindId == "12-28" || $incomeKindId == "12-29") // PAYG Employment || Self-Employed
                $employment_type =  Helpers::getKindName($this->resource, $incomeKindId);
        } else {
            $employment_type = "Self-Employed";
        }
        
        if (empty($employment_type)) {

            switch ($employment_job_status) {
                case 'Full-Time':
                case 'Part-Time':
                case 'Casual':
                case 'Contract':
                    $employment_type = 'PAYG Employment';
                    break;
                case 'Self-Employed - Sole-Trader':
                case 'Self-Employed - Company':
                    $employment_type = 'Self-Employed';
                default:
                    $employment_type = 'Not Gainfully Employed';
                    break;
            }

        }

        Log::info("getLeadEmploymentType " . $employment_type);

        return $employment_type;
        
    }

}

?>