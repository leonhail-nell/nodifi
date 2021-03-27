<?php

namespace App\Http\Helpers\Nodifi;

use App\Http\Helpers\Business\TemplateHelpers;
use App\Http\Helpers\Tests\CommonHelpers;
use App\Models\Application\Application;
use App\Models\Application\Lead;
use App\Models\Application\Part;
use App\Models\Application\Person;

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
    
    CONST APPLICANT_KIND_ID = '3-2'; 
    
    /**
     * Expands the lead to a corresponding full app type
     *
     * @param string $app_type possible values is on TEMPLATE_APPLICATION_TYPES (also in list of templates in the apidocs)
     * @param integer $lead_id
     * @return void
     */
    public static function expandTo($app_type, $lead_id)
    {   
        self::checkInputs($app_type, $lead_id);
        
        $lead = Lead::where('id', $lead_id)->first();
        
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
                break;
            case 'ConsumerJoint' :
                break;
            case 'CommercialPaygChattelMortgage' :
                break;
            case 'CommercialSoleTrader' :
                foreach (self::LEAD_REQUIRED_FIELDS as $required_field) {
                    if (!isset($lead->$required_field)) {
                        abort(400, 'Expansion failed. Lead data insufficient.');
                    }
                }
                break;
            case 'CommercialCompany' :
                
                TemplateHelpers::attachLoan($application, '2-2', [
                    'finance_for_business_purposes' => $lead->finance_for_business_purposes
                ]);
                
                $company_business = TemplateHelpers::attachBusiness($application, '5-2', [
                    'abn_number' => $lead->business_1_abn_number,
                    'gst_registered' => $lead->business_1_gst_registered
                ]);
                
                $individual_person = TemplateHelpers::attachPerson($application, '4-2', [
                    'first_name' => $lead->person_1_first_name, 
                    'last_name' => $lead->person_1_last_name,
                    'email' => $lead->person_1_email,
                    'mobile_phone' => $lead->person_1_mobile,
                    'other_phone' => $lead->person_1_other_phone
                ]);
                
                TemplateHelpers::relateParts($application, $lead->person_1_parent_part_kind_id, $company_business, $individual_person);
                
                $lead->expanded = 1;
                $lead->save();
                
                break;
            case 'CommercialPartnership' :
                break;
            case 'CommercialTrustIndividualTrustee' :
                break;
            case 'CommercialTrustCompanyTrustee' :
                break;
        }
        
        // if (in_array($app_type, self::APP_TYPES_FOR_INDIVIDUAL_APPLICANTS)) {
            
        //     // person record
        //     $person = $application->primaryApplicant();
        //     $person->first_name = $lead->person_1_first_name;
        //     $person->last_name = $lead->person_1_last_name;
        //     $person->email = $lead->person_1_email;
        //     $person->mobile_phone = $lead->person_1_mobile;
        //     $person->other_phone = $lead->person_1_other_phone;
        //     $person->save(); 
            
        // } else if (in_array($app_type, self::APP_TYPES_FOR_BUSINESS_APPLICANTS)) {
            
        //     // business record
        //     $business = $application->primaryBusiness();
        //     $business->abn_number = $lead->business_1_abn_number ?? null;
        //     $business->gst_registered = $lead->business_1_gst_registered ?? null;
        //     $business->save();
            
        //     if  (in_array($app_type, self::APP_TYPES_FOR_COMPANY)) {
                
        //         $parent_part_kind_id = $lead->person_1_parent_part_kind_id ?? abort(400, 'Expansion failed. Lead data insufficient.');
                
        //         // part record
        //         self::attachAndRelateParts($application, $parent_part_kind_id);

        //     }
            
        //     // person record
        //     $person = new Person(); 
        //     $person->application_id = $application->id;
        //     $person->first_name = $lead->person_1_first_name;
        //     $person->last_name = $lead->person_1_last_name;
        //     $person->email = $lead->person_1_email;
        //     $person->mobile_phone = $lead->person_1_mobile;
        //     $person->other_phone = $lead->person_1_other_phone;
        //     $person->save();
            
        // }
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
                    array_push($commercial_business_required_fields,'person_1_parent_part_kind_id');
                }
                foreach ($commercial_business_required_fields as $required_field) {
                    if (!isset($lead->$required_field)) {
                        abort(400, 'Expansion failed. Lead data insufficient.');
                    }
                }
                break;
        }
    }
    
    // private static function attachAndRelateParts($application, $parent_part_kind_id)
    // {
    //     $company_business = TemplateHelpers::attachBusiness($application, '5-2');
    //     $individual_person =  TemplateHelpers::attachPerson($application, '4-2');
        
    //     TemplateHelpers::relateParts($application, $parent_part_kind_id, $company_business, $individual_person);
    // }
    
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
     * @param string $template
     * @param integer $lead_id
     * @return void
     */
    private static function checkInputs($app_type, $lead_id)
    {
        // retrieve lead record
        $lead = Lead::where('id', $lead_id)->first();
        
        if (!$lead) {
            abort(400, "Lead record with lead id ".$lead_id." is not existing.");
        }
        
        if (!in_array($app_type, self::TEMPLATE_APPLICATION_TYPES)) {
            abort(400, "Application Type ".$app_type." is invalid.");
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