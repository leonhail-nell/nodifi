<?php

namespace App\Nodifi\Services;

use App\Events\Lead\Expand;
use App\Http\Helpers\Business\TemplateHelpers;
use App\Nodifi\Service;
use App\Http\Helpers\JsonApi\Resources;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;

class LeadExpandService extends Service
{
    protected $name = 'expand';

    // templates path
    const TEMPLATE_PATH_WINDOWS = 'App\Http\Templates';
    const TEMPLATE_PATH_LINUX = 'app/Http/Templates';

    const LEAD_REQUIRED_FIELDS = [
        'application_type',
        'loan_type',
        'person_1_first_name',
        'person_1_last_name',
    ];

    const APP_TYPES_FOR_BUSINESS_APPLICANTS = [
        'CommercialCompany',
        'CommercialPartnership',
        'CommercialTrustIndividualTrustee',
        'CommercialTrustCompanyTrustee',
    ];

    const CONSUMER_APP_TYPES = [
        'ConsumerIndividual',
        'ConsumerIndividualNonBorrowingSpouse',
        'ConsumerJoint',
    ];

    const LEAD_ADDRESS_FIELDS = [
        'person_1_address_1_street_number' => 'street_number',
        'person_1_address_1_street_name'   => 'street_name',
        'person_1_address_1_street_type'   => 'street_type',
        'person_1_address_1_suburb'        => 'suburb',
        'person_1_address_1_state'         => 'state',
        'person_1_address_1_postcode'      => 'postcode',
        'person_1_address_1_country'       => 'country',
    ];
    
    const LEAD_PURCHASE_FIELDS = [
        'purchase_1_purchase_price'         => 'purchase_price',
        'purchase_1_nvic'                   => 'nvic',
        'purchase_1_year_of_manufacture'    => 'year_of_manufacture',
        'purchase_1_make'                   => 'make',
        'purchase_1_model'                  => 'model',
        'purchase_1_variant'                => 'variant'
    ];

    // loans resource kinds
    const COMPANY_LOANS_RESOURCE_KIND = '2-2';
    const PARTNERSHIP_LOANS_RESOURCE_KIND = '2-3';
    const TRUST_LOANS_RESOURCE_KIND = '2-4';
    const INDIVIDUAL_LOANS_RESOURCE_KIND = '2-5';
    const SOLE_TRADER_LOANS_RESOURCE_KIND = '2-6';

    // parts resource kinds
    const APPLICANT_PARTS_RESOURCE_KIND = '3-2';
    const NON_BORROWING_SPOUSE_PARTS_RESOURCE_KIND = '3-6';
    const PARTNER_PARTS_RESOURCE_KIND = '3-7';
    const TRUSTEE_PARTS_RESOURCE_KIND = '3-13';

    // people resource kinds
    const INDIVIDUAL_PEOPLE_RESOURCE_KIND = '4-2';
    
    // purchase resource kinds
    const MOTOR_VEHICLE_PURCHASE_RESOURCE_KIND = '9-2';

    // businesses resource kinds
    const COMPANY_BUSINESSES_RESOURCE_KIND = '5-2';
    const PARTNERSHIP_BUSINESSES_RESOURCE_KIND = '5-3';
    const TRUST_BUSINESSES_RESOURCE_KIND = '5-4';

    protected function runService()
    {
        $data = $this->data();
        $resource = $data['resource'];
        $leadRecord = $data['record'];

        if ($resource != 'leads') {
            return;
        }

        $this->expandTo($leadRecord);
    }

    /**
     * Expands the lead to a corresponding full app type.
     *
     * @param int $lead_id
     * @return void
     */
    private function expandTo($lead)
    {
        $appType = $this->getAppType($lead);

        $this->isLeadFieldsSufficient($appType, $lead);

        $application = $this->getApplicationThroughLead($lead);

        AppTemplateService::makeTemplate($application, $appType);

        $this->mapLeadDataToFam($lead, $application, $appType);
    }

    private function getAppType($record)
    {
        return $this->sanitizeAppType($record->application_type);
    }

    private function mapLeadDataToFam($lead, $application, $appType)
    {
       // * Update Application Status and Stage if Scenario --------------------------------------------------------
        if($lead->form == 'Scenario'){
            $application->update([
                'status' => ApplicationStatus::draft(),
                'stage' => ApplicationStage::active(),
            ]);
        }
       
        // * Update Loan --------------------------------------------------------------------------------

        $loan = $application->loan()->first();
        $this->updateApplicationResource($loan, [
            'loan_type' => $lead->loan_type,
            'finance_for_business_purposes' => $lead->finance_for_business_purposes,
        ]);

        // * Update Person --------------------------------------------------------------------------------

        $person = $application->people()->first();

        if (is_null($person)) {
            $person = $application->people()->create([
                'kind_id' => self::INDIVIDUAL_PEOPLE_RESOURCE_KIND,
            ]);
        }

        $this->updateApplicationResource($person, [
            'first_name'   => $lead->person_1_first_name,
            'last_name'    => $lead->person_1_last_name,
            'email'        => $lead->person_1_email,
            'mobile_phone' => $lead->person_1_mobile,
            'other_phone'  => $lead->person_1_other_phone,
        ]);

        // * Update Business --------------------------------------------------------------------------------

        if (in_array($appType, self::APP_TYPES_FOR_BUSINESS_APPLICANTS)) {
            $business = $application->businesses()->first();

            if ($appType == 'CommercialTrustCompanyTrustee') {
                $business = $application->businesses()->where('kind_id', self::TRUST_BUSINESSES_RESOURCE_KIND)->first();
                $businessCompany = $application->businesses()->where('kind_id', self::COMPANY_BUSINESSES_RESOURCE_KIND)->first();
            }

            $this->updateApplicationResource($business, [
                'abn_number' => $lead->business_1_abn_number,
                'gst_registered' => $lead->business_1_gst_registered,
            ]);

            switch ($appType) {

                case 'CommercialCompany':
                    TemplateHelpers::relateParts($application, $lead->person_1_part, $business, $person);
                break;
                case 'CommercialPartnership':
                    TemplateHelpers::relateParts($application, self::PARTNER_PARTS_RESOURCE_KIND, $business, $person);
                break;
                case 'CommercialTrustIndividualTrustee':
                    TemplateHelpers::relateParts($application, self::TRUSTEE_PARTS_RESOURCE_KIND, $business, $person);
                break;
                case 'CommercialTrustCompanyTrustee':
                    TemplateHelpers::relateParts($application, $lead->person_1_part, $businessCompany, $person);
                break;
            }
        }

        // * Conditionally Create Occupancy/Address ------------------------------------------------------------

        if ($this->hasLeadAddressFields($lead)) {
            $address = $application->addresses()->make();
            foreach (self::LEAD_ADDRESS_FIELDS as $leadField => $field) {
                $address->$field = $lead->$leadField;
            }

            $address->save();

            $occupancy = $application->occupancies()->create([
                'occupancy_situation' => 'Current',
            ]);

            $person->occupancies()->save($occupancy);
            $address->occupancies()->save($occupancy);
        }
        
        // * Conditionally Create Purchase ------------------------------------------------------------
        $kind = Resources::getClass('kinds')::firstWhere([
            'id' => $lead->purchase_1_kind,
            'resource' => "purchases",
        ]);
        
        if ($this->hasLeadPurchaseFields($lead, $kind)) {
            $purchase = $application->purchases()->make();
            foreach (self::LEAD_PURCHASE_FIELDS as $leadField => $field) {
                $purchase->$field = $lead->$leadField;
            }
            
            $purchase->kind()->associate($kind);
            $purchase->save();
        }
        
        $lead->expanded = 1;
        $lead->save();

        event(new Expand($lead));
    }

    /**
     * Checks if the required lead fields (based on application type) are met to expand to a full app.
     *
     * @param string $appType
     * @return void
     */
    private function isLeadFieldsSufficient($appType, $lead)
    {
        $requiredFields = self::LEAD_REQUIRED_FIELDS;

        if (in_array($appType, ['CommercialCompany', 'CommercialTrustCompanyTrustee'])) {
            $requiredFields[] = 'person_1_part';
        }

        foreach ($requiredFields as $field) {
            if (! isset($lead->$field)) {
                $field = str_replace('_', '-', $field);

                abort(400, "Expansion failed. Lead data insufficient. (Missing required field: $field)");
            }
        }
    }

    private function updateApplicationResource($resource, $attributes)
    {
        foreach ($attributes as $field => $value) {
            $resource->$field = $value;
        }

        $resource->save();
    }
    
    private function hasLeadAddressFields($lead)
    {   
        return $this->checkAvailableFields(self::LEAD_PURCHASE_FIELDS, $lead) == count(self::LEAD_ADDRESS_FIELDS);
    }
    
    private function hasLeadPurchaseFields($lead, $kind)
    {
        return $this->checkAvailableFields(self::LEAD_PURCHASE_FIELDS, $lead) > 0 && !empty($kind);
    }
    
    private function checkAvailableFields($attributes, $lead)
    {
        return count(array_filter(array_keys($attributes), function ($field) use ($lead) {
            return ! is_null($lead->$field);
        }));
    }

    /**
     * Retrieves the application record through the lead record.
     *
     * @param Lead $lead
     * @return application
     */
    private function getApplicationThroughLead($lead)
    {
        return $lead->application()->first() ?? abort(400, 'Application for lead id '.$lead->id.' is not existing.');
    }

    private function sanitizeAppType($appType)
    {
        $appType = str_replace(' - ', '', $appType);
        $appType = str_replace(' ', '', $appType);

        if ($appType == 'CommercialPAYGChattelMortgage') {
            $appType = 'CommercialPaygChattelMortgage';
        }

        return $appType;
    }
}
