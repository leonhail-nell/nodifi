<?php
namespace App\Nodifi\Mapping\Salesforce;

use App\Nodifi\Mapping\Salesforce\ApplicationData;
use App\Http\Helpers\LeadRelatedDataHelpers as Helpers;
use App\Models\Application\Application;


class LeadToCaseData extends ApplicationData
{

    public function __construct($app_id)
    {
        parent::__construct($app_id);
    }

    protected function mapData()
    {
        $leads = self::$resources['leads'];
        $attributes = null;
        foreach ($leads as $key => $value) {
           if ($value['attributes']['form'] == 'Scenario') {
                $attributes = $value['attributes'];
                break;
           }
        }

        if (!is_array($attributes)) {
            abort(400, "Scenario data is empty.");
        }

        $finalJSONList = [

            "Finance_For_Business_Purposes__c" => $attributes['finance-for-business-purposes'],
            "Additional_Information__c"        => $attributes['notes'],
            "Subject"                          => "Scenario - ".$attributes['name'],
            "Description"                      => $attributes['description'],
            "Strengths__c"                     => $attributes['strengths'],
            "Concerns__c"                         => $attributes['concerns'],
            "ABN__c"                           => $attributes['business-1-abn-number'] ?? null,
            "GST_Registered__c"                => (strtolower($attributes['business-1-gst-registered']) == "yes" ? true : false)  ?? null,
            "Financials_Available__c"          => $attributes['financials-available'],
            "Partition__c"                     => self::$partition,
            "Channel__c"                       => self::$channel,
            "RecordTypeID"                     => config('app.env') == "production" ? "0128w0000004HV2AAM" : "0122O000000sSPO"

        ];

        //get introducer
        $application = Application::find(self::$application['id']);

        if (!empty($application)) {

            if (!empty($application->creator()->first())) {
                $intoducer_username = $application->creator()->first()->username;

                if ($intoducer_username != null) {
                    $introducer = Helpers::getIntroducer($intoducer_username, false, 'Case');

                    if (is_array($introducer)) {
                        $finalJSONList += $introducer;
                    }
                }
            }
        }

        return json_encode($finalJSONList);
    }



}
