<?php

namespace App\Nodifi\Services;

use App\Http\Helpers\Business\TemplateHelpers;
use App\Http\Helpers\JsonApi\Resources;
use App\Http\Helpers\Tests\CommonHelpers;
use App\Nodifi\Service;

class LeadExpandService extends Service
{
    protected $name = 'expand';

    // templates path
    const TEMPLATE_PATH_WINDOWS = 'App\Http\Templates';
    const TEMPLATE_PATH_LINUX     = 'app/Http/Templates';

    const LEAD_REQUIRED_FIELDS = [
        'finance_for_business_purposes',
        'person_1_first_name',
        'person_1_last_name',
        'person_1_email',
        'person_1_mobile',
        'person_1_other_phone'
    ];

    const APP_TYPES_FOR_INDIVIDUAL_APPLICANTS = [
        'ConsumerIndividual',
        'ConsumerJoint',
        'CommercialPaygChattelMortgage',
        'CommercialSoleTrader'
    ];

    const APP_TYPES_FOR_BUSINESS_APPLICANTS = [
        'CommercialCompany',
        'CommercialPartnership',
        'CommercialTrustIndividualTrustee',
        'CommercialTrustCompanyTrustee'
    ];

    const APP_TYPES_FOR_COMPANY = [
        'CommercialCompany',
        'CommercialTrustCompanyTrustee'
    ];

    const CONSUMER_APP_TYPES = [
        'ConsumerIndividual',
        'ConsumerIndividualNonBorrowingSpouse',
        'ConsumerJoint'
    ];

    // loans resource kinds
    const COMPANY_LOANS_RESOURCE_KIND = '2-2';
    const PARTNERSHIP_LOANS_RESOURCE_KIND = '2-3';
    const TRUST_LOANS_RESOURCE_KIND = '2-4';
    const INDIVIDUAL_LOANS_RESOURCE_KIND = '2-5';
    const SOLE_TRADER_LOANS_RESOURCE_KIND = '2-6';

    // parts resource kinds
    const APPLICANT_PARTS_RESOURCE_KIND = '3-2';
    const PARTNER_PARTS_RESOURCE_KIND = '3-7';
    const TRUSTEE_PARTS_RESOURCE_KIND = '3-13';

    // people resource kinds
    const INDIVIDUAL_PEOPLE_RESOURCE_KIND = '4-2';

    // businesses resource kinds
    const COMPANY_BUSINESSES_RESOURCE_KIND = '5-2';
    const PARTNERSHIP_BUSINESSES_RESOURCE_KIND = '5-3';
    const TRUST_BUSINESSES_RESOURCE_KIND = '5-4';

    protected function runService() {

        $data = $this->data();
        $resource   = $data['resource'];
        $leadRecord = $data['record'];

        if ($resource != 'leads') return;

        $this->expandTo($leadRecord);
    }

    /**
     * Expands the lead to a corresponding full app type
     *
     * @param integer $lead_id
     * @return void
     */
    private function expandTo($lead) {

        $appType = $this->getAppType($lead);

        $this->checkInputs($appType, $lead);

        $application = $this->getApplicationThroughLead($lead);

        AppTemplateService::makeTemplate($application, $appType);

        $this->mapLeadDataToFam($lead, $application, $appType);
    }

    private function getAppType($record) {
        return $this->sanitizeAppType($record->application_type);
    }

    private function mapLeadDataToFam($lead, $application, $appType) {

        $this->isLeadFieldsSufficient($appType, $lead);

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
            'first_name' => $lead->person_1_first_name,
            'last_name' => $lead->person_1_last_name,
            'email' => $lead->person_1_email,
            'mobile_phone' => $lead->person_1_mobile,
            'other_phone' => $lead->person_1_other_phone
        ]);

        // * Update Business --------------------------------------------------------------------------------

        if (in_array($appType, self::APP_TYPES_FOR_BUSINESS_APPLICANTS))
        {
            $business = $application->businesses()->first();

            if ($appType == 'CommercialTrustCompanyTrustee') {
                $business = $application->businesses()->where('kind_id', self::TRUST_BUSINESSES_RESOURCE_KIND)->first();
                $businessCompany = $application->businesses()->where('kind_id', self::COMPANY_BUSINESSES_RESOURCE_KIND)->first();
            }

            $this->updateApplicationResource($business, [
                'abn_number' => $lead->business_1_abn_number,
                'gst_registered' => $lead->business_1_gst_registered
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

        $lead->expanded = 1;
        $lead->save();
    }

    /**
     * Checks if the required lead fields (based on application type) are met to expand to a full app
     *
     * @param string $appType
     * @return void
     */
    private function isLeadFieldsSufficient($appType, $lead) {

        switch ($appType) {
            case 'ConsumerIndividual' :
            case 'ConsumerJoint' :
            case 'CommercialPaygChattelMortgage' :
            case 'CommercialSoleTrader' :
                foreach (self::LEAD_REQUIRED_FIELDS as $required_field) {
                    if (!isset($lead->$required_field)) {
                        abort(400, "Expansion failed. Lead data insufficient. (Missing: $required_field)");
                    }
                }
                break;
            case 'CommercialCompany' :
            case 'CommercialPartnership' :
            case 'CommercialTrustIndividualTrustee' :
            case 'CommercialTrustCompanyTrustee' :
                $commercial_business_required_fields = self::LEAD_REQUIRED_FIELDS;
                array_push($commercial_business_required_fields,'business_1_abn_number','business_1_gst_registered');
                if ($appType == 'CommercialCompany') {
                    array_push($commercial_business_required_fields,'person_1_part');
                }
                foreach ($commercial_business_required_fields as $required_field) {
                    if (!isset($lead->$required_field)) {
                        abort(400, "Expansion failed. Lead data insufficient. (Missing: $required_field)");
                    }
                }
                break;
        }
    }

    /**
     * Verifies inputs if they are valid
     *
     * @param string $appType
     * @param Lead $lead
     * @return void
     */
    private function checkInputs($appType, $lead) {

        // check if provided app type is different from the lead app type
        if (in_array($appType, self::CONSUMER_APP_TYPES)) {
            if ($lead->finance_for_business_purposes === 'Yes') {
                abort(400, "Expansion Failed. Conflict found. Can not expand a commercial lead ( finance-for-business-purposes = ‘Yes’ ) into a consumer application.");
            }
        } else if (!in_array($appType, self::CONSUMER_APP_TYPES)) {
            if ($lead->finance_for_business_purposes === 'No') {
                abort(400, "Expansion Failed. Conflict found. Can not expand a consumer lead ( finance-for-business-purposes = ‘No’ ) into a commercial application.");
            }
        }
    }

    private function updateApplicationResource($resource, $attributes) {

        foreach($attributes as $field => $value) {
            $resource->$field = $value;
        }

        $resource->save();
    }

    /**
     * Retrieves the application record through the lead record
     *
     * @param Lead $lead
     * @return application
     */
    private function getApplicationThroughLead($lead) {
        return $lead->application()->first() ?? abort(400, 'Application for lead id '.$lead->id.' is not existing.');
    }

    private function sanitizeAppType($appType) {

        $appType = str_replace(' - ', '', $appType);
        $appType = str_replace(' ', '', $appType);

        if ($appType == 'CommercialPAYGChattelMortgage') {
            $appType = 'CommercialPaygChattelMortgage';
        }

        return $appType;
    }
}
