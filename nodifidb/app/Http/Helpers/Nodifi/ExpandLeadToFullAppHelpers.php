<?php

namespace App\Http\Helpers\Nodifi;

use App\Http\Helpers\Business\TemplateHelpers;
use App\Http\Helpers\JsonApi\Resources;
use App\Http\Helpers\Tests\CommonHelpers;
use App\Models\Application\Application;
use App\Models\Application\Lead;

class ExpandLeadToFullAppHelpers
{
    // templates path
    CONST TEMPLATE_PATH_WINDOWS = 'App\Http\Templates';
    CONST TEMPLATE_PATH_LINUX 	= 'app/Http/Templates';

    CONST TEMPLATE_APPLICATION_TYPES = [
        'consumer-individual',
        'consumer-joint',
        'commercial-company',
        'commercial-partnership',
        'commercial-sole-trader',
        'commercial-payg-chattel-mortgage',
        'commercial-trust-individual-trustee',
        'commercial-trust-company-trustee'
    ];

    CONST LEAD_REQUIRED_FIELDS = [
        'finance_for_business_purposes',
        'person_1_first_name',
        'person_1_last_name',
        'person_1_email',
        'person_1_mobile',
        'person_1_other_phone'
    ];

    CONST APP_TYPES_FOR_INDIVIDUAL_APPLICANTS = [
        'ConsumerIndividual',
        'ConsumerJoint',
        'CommercialPaygChattelMortgage',
        'CommercialSoleTrader'
    ];

    CONST APP_TYPES_FOR_BUSINESS_APPLICANTS = [
        'CommercialCompany',
        'CommercialPartnership',
        'CommercialTrustIndividualTrustee',
        'CommercialTrustCompanyTrustee'
    ];

    CONST APP_TYPES_FOR_COMPANY = [
        'CommercialCompany',
        'CommercialTrustCompanyTrustee'
    ];

    CONST CONSUMER_APP_TYPES = [
        'ConsumerIndividual',
        'ConsumerJoint'
    ];

    // loans resource kinds
    CONST COMPANY_LOANS_RESOURCE_KIND = '2-2';
    CONST PARTNERSHIP_LOANS_RESOURCE_KIND = '2-3';
    CONST TRUST_LOANS_RESOURCE_KIND = '2-4';
    CONST INDIVIDUAL_LOANS_RESOURCE_KIND = '2-5';
    CONST SOLE_TRADER_LOANS_RESOURCE_KIND = '2-6';

    // parts resource kinds
    CONST APPLICANT_PARTS_RESOURCE_KIND = '3-2';
    CONST PARTNER_PARTS_RESOURCE_KIND = '3-7';
    CONST TRUSTEE_PARTS_RESOURCE_KIND = '3-13';

    // people resource kinds
    CONST INDIVIDUAL_PEOPLE_RESOURCE_KIND = '4-2';

    // businesses resource kinds
    CONST COMPANY_BUSINESSES_RESOURCE_KIND = '5-2';
    CONST PARTNERSHIP_BUSINESSES_RESOURCE_KIND = '5-3';
    CONST TRUST_BUSINESSES_RESOURCE_KIND = '5-4';

    /**
     * Expands the lead to a corresponding full app type
     *
     * @param string $app_type possible values is on TEMPLATE_APPLICATION_TYPES (also in the list of templates in the apidocs)
     * @param integer $lead_id
     * @return void
     */
    public static function expandTo($app_type, $lead)
    {
        self::checkInputs($app_type, $lead);

        $application = self::getApplicationThroughLead($lead);

        $app_type = self::sanitizeAppType($app_type);

        self::makeTemplate($app_type, $application);

        self::mapLeadDataToFam($lead, $application, $app_type);
    }

    private static function mapLeadDataToFam($lead, $application, $app_type)
    {
        self::isLeadFieldsSufficient($app_type, $lead);

        switch ($app_type) {
            case 'ConsumerIndividual' :
            case 'ConsumerJoint' :
            case 'CommercialPaygChattelMortgage' :

                self::attachLoan($application, self::INDIVIDUAL_LOANS_RESOURCE_KIND, [
                    'loan_type' => $lead->loan_type,
                    'finance_for_business_purposes' => $lead->finance_for_business_purposes,
                ]);

                $individual_person = self::attachPerson($application, self::INDIVIDUAL_PEOPLE_RESOURCE_KIND, [
                    'first_name' => $lead->person_1_first_name,
                    'last_name' => $lead->person_1_last_name,
                    'email' => $lead->person_1_email,
                    'mobile_phone' => $lead->person_1_mobile,
                    'other_phone' => $lead->person_1_other_phone
                ]);

                break;
            case 'CommercialSoleTrader' :

                self::attachLoan($application, self::SOLE_TRADER_LOANS_RESOURCE_KIND, [
                    'loan_type' => $lead->loan_type,
                    'finance_for_business_purposes' => $lead->finance_for_business_purposes,
                ]);

                $individual_person = self::attachPerson($application, self::INDIVIDUAL_PEOPLE_RESOURCE_KIND, [
                    'first_name' => $lead->person_1_first_name,
                    'last_name' => $lead->person_1_last_name,
                    'email' => $lead->person_1_email,
                    'mobile_phone' => $lead->person_1_mobile,
                    'other_phone' => $lead->person_1_other_phone
                ]);

                break;
            case 'CommercialCompany' :

                self::attachLoan($application, self::COMPANY_LOANS_RESOURCE_KIND, [
                    'loan_type' => $lead->loan_type,
                    'finance_for_business_purposes' => $lead->finance_for_business_purposes,
                ]);

                $company_business = self::attachBusiness($application, self::COMPANY_BUSINESSES_RESOURCE_KIND, [
                    'abn_number' => $lead->business_1_abn_number,
                    'gst_registered' => $lead->business_1_gst_registered
                ]);

                $individual_person = self::attachPerson($application, self::INDIVIDUAL_PEOPLE_RESOURCE_KIND, [
                    'first_name' => $lead->person_1_first_name,
                    'last_name' => $lead->person_1_last_name,
                    'email' => $lead->person_1_email,
                    'mobile_phone' => $lead->person_1_mobile,
                    'other_phone' => $lead->person_1_other_phone
                ]);

                TemplateHelpers::relateParts($application, $lead->person_1_part, $company_business, $individual_person);

                break;
            case 'CommercialPartnership' :

                self::attachLoan($application, self::PARTNERSHIP_LOANS_RESOURCE_KIND, [
                    'loan_type' => $lead->loan_type,
                    'finance_for_business_purposes' => $lead->finance_for_business_purposes,
                ]);

                $partnership_business = self::attachBusiness($application, self::PARTNERSHIP_BUSINESSES_RESOURCE_KIND, [
                    'abn_number' => $lead->business_1_abn_number,
                    'gst_registered' => $lead->business_1_gst_registered
                ]);

                $individual_person = self::attachPerson($application, self::INDIVIDUAL_PEOPLE_RESOURCE_KIND, [
                    'first_name' => $lead->person_1_first_name,
                    'last_name' => $lead->person_1_last_name,
                    'email' => $lead->person_1_email,
                    'mobile_phone' => $lead->person_1_mobile,
                    'other_phone' => $lead->person_1_other_phone
                ]);

                TemplateHelpers::relateParts($application, self::PARTNER_PARTS_RESOURCE_KIND, $partnership_business, $individual_person);

                break;
            case 'CommercialTrustIndividualTrustee' :

                self::attachLoan($application, self::TRUST_LOANS_RESOURCE_KIND, [
                    'loan_type' => $lead->loan_type,
                    'finance_for_business_purposes' => $lead->finance_for_business_purposes,
                ]);

                $trust_business = self::attachBusiness($application, self::TRUST_BUSINESSES_RESOURCE_KIND, [
                    'abn_number' => $lead->business_1_abn_number,
                    'gst_registered' => $lead->business_1_gst_registered
                ]);

                $individual_person = self::attachPerson($application, self::INDIVIDUAL_PEOPLE_RESOURCE_KIND, [
                    'first_name' => $lead->person_1_first_name,
                    'last_name' => $lead->person_1_last_name,
                    'email' => $lead->person_1_email,
                    'mobile_phone' => $lead->person_1_mobile,
                    'other_phone' => $lead->person_1_other_phone
                ]);

                TemplateHelpers::relateParts($application, self::TRUSTEE_PARTS_RESOURCE_KIND, $trust_business, $individual_person);

                break;
            case 'CommercialTrustCompanyTrustee' :

                self::attachLoan($application, self::TRUST_LOANS_RESOURCE_KIND, [
                    'loan_type' => $lead->loan_type,
                    'finance_for_business_purposes' => $lead->finance_for_business_purposes,
                ]);

                $trust_business = self::attachBusiness($application, self::TRUST_BUSINESSES_RESOURCE_KIND, [
                    'abn_number' => $lead->business_1_abn_number,
                    'gst_registered' => $lead->business_1_gst_registered
                ]);

                $company_business = self::attachBusiness($application, self::COMPANY_BUSINESSES_RESOURCE_KIND);

                $individual_person = self::attachPerson($application, self::INDIVIDUAL_PEOPLE_RESOURCE_KIND, [
                    'first_name' => $lead->person_1_first_name,
                    'last_name' => $lead->person_1_last_name,
                    'email' => $lead->person_1_email,
                    'mobile_phone' => $lead->person_1_mobile,
                    'other_phone' => $lead->person_1_other_phone
                ]);

                TemplateHelpers::relateParts($application, $lead->person_1_part, $company_business, $individual_person);

                break;
        }

        $lead->expanded = 1;
        $lead->save();
    }

    private static function attachApplicationResourceToResource($app, $appResource, $appResourceType, $kindId, $attributes)
    {
        $kind = Resources::getClass('kinds')::find($kindId);

        $resource = $appResource->exists() ? $appResource->first() : Resources::getModel($appResourceType);

        $resource->kind()->associate($kind);

        $resource->application()->associate($app);

        if ($attributes) {
            foreach($attributes as $field => $value) {
                $resource->$field = $value;
            }
        }

        $resource->save();

        return $resource;
    }

    private static function attachPerson($app, $kindId, $attributes = [])
    {
        $people = $app->people();
        $person = $people->where('kind_id', $kindId);
        return self::attachApplicationResourceToResource($app, $person, 'people', $kindId, $attributes);
    }

    private static function attachLoan($app, $kindId, $attributes = [])
    {
        $loan = $app->loan();

        return self::attachAttributes($app, $loan, 'loans', $kindId, $attributes);

    }

    private static function attachBusiness($app, $kindId, $attributes = [])
    {
        $businesses = $app->businesses();
        $business = $businesses->where('kind_id', $kindId);
        return self::attachAttributes($app, $business, 'businesses', $kindId, $attributes);
    }

    private static function attachAttributes($app, $appResource, $appResourceType, $kindId, $attributes)
    {
        $kind = Resources::getClass('kinds')::find($kindId);

        return self::attachApplicationResource($app, $appResource, $appResourceType, $kind, $attributes);
    }

    private static function attachApplicationResource($app, $appResource, $appResourceType, $kind, $attributes)
    {
        $resource = $appResource->first();

        $resource->kind()->associate($kind);

        $resource->application()->associate($app);

        if ($attributes) {
            foreach($attributes as $field => $value) {
                $resource->$field = $value;
            }
        }

        $resource->save();

        return $resource;
    }

    /**
     * Checks if the required lead fields (based on application type) are met to expand to a full app
     *
     * @param string $app_type
     * @return void
     */
    private static function isLeadFieldsSufficient($app_type, $lead)
    {
        switch ($app_type) {
            case 'ConsumerIndividual' :
            case 'ConsumerJoint' :
            case 'CommercialPaygChattelMortgage' :
            case 'CommercialSoleTrader' :
                foreach (self::LEAD_REQUIRED_FIELDS as $required_field) {
                    if (!isset($lead->$required_field)) {
                        abort(400, 'Expansion failed. Lead data insufficient.');
                    }
                }
                break;
            case 'CommercialCompany' :
            case 'CommercialPartnership' :
            case 'CommercialTrustIndividualTrustee' :
            case 'CommercialTrustCompanyTrustee' :
                $commercial_business_required_fields = self::LEAD_REQUIRED_FIELDS;
                array_push($commercial_business_required_fields,'business_1_abn_number','business_1_gst_registered');
                if ($app_type == 'CommercialCompany') {
                    array_push($commercial_business_required_fields,'person_1_part');
                }
                foreach ($commercial_business_required_fields as $required_field) {
                    if (!isset($lead->$required_field)) {
                        abort(400, 'Expansion failed. Lead data insufficient.');
                    }
                }
                break;
        }
    }

    // build the application template
    private static function makeTemplate($template, $application)
    {
        $path = CommonHelpers::isWindows() ? SELF::TEMPLATE_PATH_WINDOWS : SELF::TEMPLATE_PATH_LINUX;
        $delimiter = CommonHelpers::isWindows() ? '\\' : '/';

        // absolute path is important so we can run this from processes initated from the browser
        $filename = base_path(). $delimiter . $path . $delimiter . "$template.php";

        $build = require $filename;

        $build($application);
    }


    /**
     * Verifies inputs if they are valid
     *
     * @param string $app_type
     * @param Lead $lead
     * @return void
     */
    private static function checkInputs($app_type, $lead)
    {
        // check if provided app type is valid
        if (!in_array($app_type, self::TEMPLATE_APPLICATION_TYPES)) {
            abort(400, "Application Type ".$app_type." is invalid.");
        }

        // check if provided app type is different from the lead app type
        if (in_array(self::sanitizeAppType($app_type), self::CONSUMER_APP_TYPES)) {
            if ($lead->finance_for_business_purposes === 'Yes') {
                abort(400, "Expansion Failed. Conflict found. Can not expand a commercial lead ( finance-for-business-purposes = ‘Yes’ ) into a consumer application.");
            }
        } else if (!in_array(self::sanitizeAppType($app_type), self::CONSUMER_APP_TYPES)) {
            if ($lead->finance_for_business_purposes === 'No') {
                abort(400, "Expansion Failed. Conflict found. Can not expand a consumer lead ( finance-for-business-purposes = ‘No’ ) into a commercial application.");
            }
        }
    }

    /**
     * Retrieves the application record through the lead record
     *
     * @param Lead $lead
     * @return application
     */
    private static function getApplicationThroughLead($lead)
    {
        return $lead->application()->first() ?? abort(400, 'Application for lead id '.$lead->id.' is not existing.');
    }

    private static function sanitizeAppType($app_type)
    {
        return str_replace('-', '', ucwords($app_type, '-'));
    }
}