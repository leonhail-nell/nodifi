<?php

namespace App\Nodifi\Mapping\Salesforce;

use App\Http\Helpers\LeadRelatedDataHelpers as Helpers;

class FrontendSubmission
{

    public function __construct($application, $leads = null, $flow = null)
    {
        $this->application = $application;
        $this->flow = $flow;
        $this->sub = $application->sub;
        $this->leads = $leads;

        $this->channel = Helpers::getChannel();
        $this->partition = Helpers::getPartition($this->channel);
    }

    public function mapData()
    {
        $meta_data = $this->application->meta_data != null ? json_decode($this->application->meta_data, TRUE) : null;
        $meta_decode = json_decode($meta_data, TRUE);
        $this->unbounce = $meta_decode['source'] ?? null;

        date_default_timezone_set('Australia/Adelaide');
        $created_at =  (!empty($this->application->getCreatedAttribute())) ? date('Y-m-d\TH:i:sP', strtotime($this->application->getCreatedAttribute())) : null;
        $updated_at =  (!empty($this->application->getUpdatedAttribute())) ? date('Y-m-d\TH:i:sP', strtotime($this->application->getUpdatedAttribute())) : null;
        
        $flow_name = $this->flow->slug ?? null;
        
        if(!empty($this->flow->source_name)){
            $flow_name = $flow_name.'-'.$this->flow->source_name;
        }
        
        $owner = $this->application->owner;

        return  [
            "Channel__c"                =>      $this->channel,
            "FE_Integration_Error__c"   =>      empty($this->sf_object_id) ? true : false,
            "GUID__c"                   =>      $this->application->guid,
            "FB_Utm_Campaign__c"        =>      $this->unbounce['utm-campaign'] ?? null,
            "FB_Utm_Content__c"         =>      $this->unbounce['utm-content'] ?? null,
            "FB_Utm_Medium__c"          =>      $this->unbounce['utm-medium'] ?? null,
            "FB_Utm_Source__c"          =>      $this->unbounce['utm-source'] ?? null,
            "FB_Utm_Term__c"            =>      $this->unbounce['utm-term'] ?? null,
            "FE_Cookie_User_Id__c"      =>      $this->unbounce['cookie-user_id'] ?? null,
            "FE_Form__c"                =>      $this->unbounce['form'] ?? null,
            "FE_Form_Location__c"       =>      $this->unbounce['form-location'] ?? null,
            "FE_GCLID__c"               =>      $this->unbounce['gclid'] ?? null,
            "IP_Address__c"             =>      $this->unbounce['ip-address'] ?? null,
            "Frontend_Record_ID__c"     =>      $this->application->id,
            "Frontend_Created_At__c"    =>      $created_at ?? null,
            "Frontend_Updated_At__c"    =>      $updated_at ?? null,
            "Lead__c"                   =>      $this->sub->sf_lead ?? null,
            "Case__c"                   =>      $this->sub->sf_scenario ?? null,
            "OwnerId"                   =>      "0056F000005zVKZQA2",
            "RecordTypeId"              =>      "0126F000000vOIVQA2",
            "Lead_Form_Name__c"         =>      $this->leads->form ?? null,
            "Lead_Form_Version__c"      =>      $this->leads->form_version ?? null,
            "NV2_User_ID__c"            =>      $owner->id ?? null,//(!empty(Auth::user())) ? Auth::user()->id : null,
            "NV2_Application_ID__c"     =>      $this->application->id,
            "NV2_Flow_ID__c"            =>      $this->flow->id ?? null,
            "NV2_Flow_Name__c"          =>      $flow_name,
            "NV2_Flow_Description__c"   =>      $this->flow->description ?? null,
            "NV2_Sub_ID__c"             =>      $this->sub->id ?? null
        ];
    }
}

?>