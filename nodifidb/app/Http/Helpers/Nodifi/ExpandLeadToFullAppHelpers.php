<?php

namespace App\Http\Helpers\Nodifi;

use App\Http\Helpers\Tests\CommonHelpers;
use App\Models\Application\Application;
use App\Models\Application\Lead;

class ExpandLeadToFullAppHelpers
{
    // templates path
    CONST TEMPLATE_PATH_WINDOWS = 'App\Http\Templates';
    CONST TEMPLATE_PATH_LINUX 	= 'app/Http/Templates';
    
    /**
     * Expands the lead to a corresponding full app type
     *
     * @param string $app_type possible values are on the list of lead application types in the apidocs
     * @param integer $lead_id
     * @return void
     */
    public function expandTo($app_type, $lead_id)
    {   
        $this->checkInputs($app_type, $lead_id);
        
        $lead = Lead::where('id', $lead_id)->first();
        
        $application = $this->getApplicationThroughLead($lead);
        
        $app_type = $this->sanitizeAppTypeInput($app_type);
        
        $this->makeTemplate($app_type, $application);
        
        $this->mapLeadDataToFam($lead, $application, $app_type);
    }
    
    private function mapLeadDataToFam($lead, $application, $app_type)
    {
        // TODO : As discussed, I've just added this according to the sheets we've filled
        $parent_part_kind_id = $lead->person_1_parent_part_kind_id ?? null;
        
        // loan record
        $loan = $application->loan()->first();
        $loan->finance_for_business_purposes = $lead->finance_for_business_purposes;
        $loan->save();
        
        // people record
        $people = $application->primaryApplicant(); 
        $people->first_name = $lead->person_1_first_name;
        $people->last_name = $lead->person_1_last_name;
        $people->email = $lead->person_1_email;
        $people->mobile_phone = $lead->person_1_mobile;
        $people->other_phone = $lead->person_1_other_phone;
        $people->save();
        
        // business record
        $business = $application->primaryBusiness();
        $business->abn_number = $lead->business_1_abn_number ?? null;
        $business->business_gst_registered = $lead->business_1_gst_registered ?? null;
        $business->save();
        
        // TODO : Complete after trigger logic is finalized
        switch ($app_type) {
            case 'consumer-individual' :
                break;
            case 'consumer-joint' :
                break;
            case 'commercial-company' :
                break;
            case 'commercial-partnership' :
                break;
            case 'commercial-payg-chattel-mortgage' :
                break;
            case 'commercial-sole-trader' :
                break;
            case 'commercial-trust-individual-trustee' :
                break;
            case 'commercial-trust-company-trustee' :
                break;
        }
    }
    
    // build the application template
    private function makeTemplate($template, $application)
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
    private function checkInputs($app_type, $lead_id)
    {
        // retrieve lead record
        $lead = Lead::where('id', $lead_id)->first();
        
        if (!$lead) {
            abort(400, "Lead record with lead id ".$lead_id." is not existing.");
        }
        
        $app_type_arr = config('values.application_types');
        if (!in_array($app_type, $app_type_arr)) {
            abort(400, "Application Type ".$app_type." is invalid.");
        }
    }
    
    /**
     * Retrieves the application record through the lead record
     *
     * @param Lead $lead
     * @return application
     */
    private function getApplicationThroughLead($lead)
    {   
        return $lead->application()->first() ?? abort(400, 'Application for lead id '.$lead->id.' is not existing.');
    }
    
    /**
     * @return string $app_type
     */
    private function sanitizeAppTypeInput($app_type)
    {
        $app_type = str_replace('-', '', strtolower($app_type));
        return str_replace(' ','',ucwords($app_type,' '));
    }
}