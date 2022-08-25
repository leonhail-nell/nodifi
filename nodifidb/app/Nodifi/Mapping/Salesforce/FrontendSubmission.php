<?php

namespace App\Nodifi\Mapping\Salesforce;

use App\Models\Application\Application;
use App\Models\Application\AssisterSubmission;
use App\Models\Application\Lead;
use App\Models\Flex\Flow;
use Illuminate\Support\Facades\Date;

class FrontendSubmission
{
    public ?Application $application;
    public ?Flow $flow;
    public ?Lead $lead;
    public ?AssisterSubmission $assisterSub;
    public array $meta;

    public function __construct(
        ?Application $application,
        ?AssisterSubmission $assisterSub,
        ?Lead $lead = null,
        ?Flow $flow = null
    ) {
        $this->application = $application;
        $this->flow = $flow;
        $this->lead = $lead;
        $this->assisterSub = $assisterSub;
        $this->meta = $this->decodeMetaData();
    }

    public function mapData()
    {
        return  [
            'Channel__c'                =>      $this->application->getChannel(),
            'FE_Integration_Error__c'   =>      blank($this->assisterSub->external_reference),
            'GUID__c'                   =>      $this->application->guid,
            'FB_Utm_Campaign__c'        =>      data_get($this->meta, 'utm-campaign'),
            'FB_Utm_Content__c'         =>      data_get($this->meta, 'utm-content'),
            'FB_Utm_Medium__c'          =>      data_get($this->meta, 'utm-medium'),
            'FB_Utm_Source__c'          =>      data_get($this->meta, 'utm-source'),
            'FB_Utm_Term__c'            =>      data_get($this->meta, 'utm-term'),
            'FE_Cookie_User_Id__c'      =>      data_get($this->meta, 'cookie-user_id'),
            'FE_Form__c'                =>      data_get($this->meta, 'form'),
            'FE_Form_Location__c'       =>      data_get($this->meta, 'form-location'),
            'FE_GCLID__c'               =>      data_get($this->meta, 'gclid'),
            'IP_Address__c'             =>      data_get($this->meta, 'ip-address'),
            'Frontend_Record_ID__c'     =>      $this->application->id,
            'Frontend_Created_At__c'    =>      $this->getSalesforceDate($this->application->getCreatedAttribute()),
            'Frontend_Updated_At__c'    =>      $this->getSalesforceDate($this->application->getUpdatedAttribute()),
            'Lead__c'                   =>      data_get($this->assisterSub->external_data, 'sf-lead'),
            'Case__c'                   =>      data_get($this->assisterSub->external_data, 'sf-case'),
            'OwnerId'                   =>      config('salesforce.owner_id'),
            'RecordTypeId'              =>      config('salesforce.recordtypes.frontend_submission'),
            'Lead_Form_Name__c'         =>      $this->lead->form ?? null,
            'Lead_Form_Version__c'      =>      $this->lead->form_version ?? null,
            'NV2_User_ID__c'            =>      $this->application->owner->id ?? null,
            'NV2_Application_ID__c'     =>      $this->application->id,
            'NV2_Flow_ID__c'            =>      $this->flow->id ?? null,
            'NV2_Flow_Name__c'          =>      $this->getFlow(),
            'NV2_Flow_Description__c'   =>      $this->flow->description ?? null,
            'NV2_Sub_ID__c'             =>      $this->assisterSub->id ?? null,
            'NV2_Relationship_JSON__c'  =>      $this->application->loan()->exists() ? json_encode( ['loans' => $this->application->loan->id] ) : null
        ];
    }

    private function getFlow()
    {
        if (blank($this->flow)) {
            return;
        }

        if (! blank($this->flow->source_name)) {
            return $this->flow->slug.'-'.$this->flow->source_name;
        }

        return $this->flow->slug ?? null;
    }

    private function getSalesforceDate($date)
    {
        if (blank($date)) {
            return;
        }

        return Date::parse($date, 'Australia/Adelaide')->format('Y-m-d\TH:i:sP');
    }

    private function decodeMetaData()
    {
        if (blank($this->application->meta_data)) {
            return [];
        }

        $meta_data = json_decode($this->application->meta_data, true);

        return data_get(json_decode($meta_data, true), 'source') ?: [];
    }
}
