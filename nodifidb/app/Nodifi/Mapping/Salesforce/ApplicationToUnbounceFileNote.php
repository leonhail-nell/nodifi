<?php

namespace App\Nodifi\Mapping\Salesforce;

use App\Http\Controllers\SalesforceDataController;
use Illuminate\Http\Request;
use GuzzleHttp\Client;

use App\Http\Helpers\DataHelpers;
use App\Models\Application\Application;

use Str;

class ApplicationToUnbounceFileNote extends ApplicationData
{   

    private $flow;
    
    public function __construct($app_id)
    {
        parent::__construct($app_id);
        $app = Application::find($app_id);
        $this->flow = $app->flowStatuses()->first()->flow()->first()->slug;
    }

    protected function mapData()
    {
        
        $arrayFormat = array_map(function ($arr) {
                                $arr = array();
                                return $arr;
                        }, $this->getMapString());
                        
        foreach(self::$resources as $key => $val){

            if($key == 'incomes' || $key == 'occupancies' || $key == 'people'){

                $attr = $this->flatAttributes($val);
                
                if($key == 'incomes'){
                    $sortVal = array_column($attr,'estimated-gap-before-in-weeks');
                    array_multisort($sortVal, SORT_ASC, $attr);
                }
                
                if($key == 'occupancies'){
                    $sortVal = array_column($attr,'estimated-term-in-months');
                    array_multisort($sortVal, SORT_ASC, $attr);
                }

                    foreach ($attr as $k => $inc) {

                        unset($inc['created-at']);
                        unset($inc['updated-at']);

                        $label = $key;
                        if ($key == 'people') {

                            $label = 'PERSONAL DETAILS';
                            
                            if(isset($arrayFormat[strtoupper($label)])){
                                $arrayFormat[strtoupper($label)]['comprehensive-credit-score'] = $inc['comprehensive-credit-score'];
                                $arrayFormat[strtoupper($label)]['number-of-dependants'] = $inc['number-of-dependants'];
                            }
                            
                        }else{
                            
                            $arrayFormat[strtoupper($label)][] = $inc;

                        }
                        
                    }

            }


            if ($key == 'loans') {

                unset($val['attributes']['created-at']);
                unset($val['attributes']['updated-at']);
                $arrayFormat['QUOTED LENDER INFORMATION'][] = $val['attributes'];
            
            }

        }

        $string = $this->tranformToString($arrayFormat, $this->getMapString());

        // echo $string;

        return $string;
        
    }

    private function flatAttributes($data)
    {
        if ($data) {
            $array = array_map(function ($arr) {
                return $arr['attributes'];
            }, $data);

            return $array;
        }

        return null;
    }

    private function tranformToString($arr, $map_string)
    {

        $str = "";
        $prev = "";


        foreach ($arr as $fo => $foData) {
            
            $break = ($fo == "INCOMES") ? "" : "<br>";
            
            $title = ($fo == "OCCUPANCIES") ? "RESIDENCE" : $fo;
            
            $str .= "$break<b>" . $title . "</b><br>";

            foreach ($foData as $key => $data) {

                if ($fo === "PERSONAL DETAILS") {
                    $data = $data ?? "NULL";
                    $str .= $map_string[$fo][$key] . ": " . $data . "<br>";
                } else {

                    $resource = Str::singular(strtolower($fo));

                    if (in_array($resource, ['income', 'occupancy'])) {
                        if ($data[$resource . "-situation"] == "Previous") {
                            $prev = "Previous";
                        } else {
                            $prev = "";
                        }
                    }

                    foreach ($data as $field => $value) {
                        
                        if(isset($map_string[$fo][$field])){
                            $label = ($field == "estimated-term-in-months") ? $prev . " " . $map_string[$fo][$field] : $map_string[$fo][$field];
                            $str .= $label . ": " . $value . "<br>";
                        }
                        
                    }
                }
            }
        }

        return $str;

    }
    
    /**
     * e.g flow-8-2 (OL Short Flow) 
     */
    private function checkShortFlowFields($fileNoteFormat)
    {
        
        $fileNoteFormat = array_map(function ($arr) {
            
            if($this->flow == "flow-8-2"){
                unset($arr['estimated-term-in-months']);
                unset($arr['estimated-gap-before-in-weeks']);
                unset($arr['comprehensive-credit-score']);
                unset($arr['number-of-dependants']);
            }
            
            return $arr;
            
        }, $fileNoteFormat);
        
        if(empty($fileNoteFormat['PERSONAL DETAILS']))
            unset($fileNoteFormat['PERSONAL DETAILS']);
        
        return $fileNoteFormat;
    }

    private function getMapString()
    {
        $fileNoteFormat = [
            "INCOMES" => [
                "income-situation"              => "Income Situation",
                "employment-job-status"         => "Income Status",
                "estimated-term-in-months"      => "Income Term Mths",
                "estimated-gap-before-in-weeks" => "Gap Between Jobs Wks",
            ],
            
            "OCCUPANCIES" => [
                "occupancy-situation"           => "Occupancy Situation",
                "residential-situation"         => "Residential Situation",
                "estimated-term-in-months"      => "Residence Term Mths",
            ],

            "QUOTED LENDER INFORMATION" => [
                "quoted-lender-selected"        => "Lender Selected",
                "quoted-term-months"            => "Term",
                "quoted-monthly-payments"       => "Monthly Payments",
                "quoted-payment-terms"          => "Payment Terms",
                "quoted-naf"                    => "NAF",
                "quoted-balloon"                => "Balloon",
                "quoted-base-rate"              => "Base Rate",
                "quoted-customer-rate"          => "Customer Rate",
                "quoted-broker-commission-inc-gst" => "Brokerage",
                "quoted-bank-fees" => "Bank Fees",
                "quoted-broker-fee" => "Origination Fees",
                "quoted-account-fee" => "Monthly AKF",
                "sale-type" => "Vendor Type"
            ],

            "PERSONAL DETAILS" => [
                "comprehensive-credit-score" => "Comp Credit Score",
                "number-of-dependants" => "Number of Dependants"
            ]
        ];
        
        
        return $this->checkShortFlowFields($fileNoteFormat);

    }

}
