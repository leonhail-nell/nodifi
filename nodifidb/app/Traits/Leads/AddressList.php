<?php

namespace App\Traits\Leads;

use App\Http\Helpers\LeadRelatedDataHelpers as Helpers;
use App\Http\Controllers\SalesforceDataController;
use Illuminate\Support\Facades\Log;

trait AddressList
{

    public function getAdressList($addresses)
    {

        // get the address data
        foreach($addresses as $key => $value){

            $attributes = $value['attributes'];
            $relationships = $value['relationships'];

            foreach($attributes as $k => $at){

                $ky = str_replace("-", "_", $k);
                $addresses_arr[$ky] = $at;
                
            }

            $salesforce = new SalesforceDataController();
            $sf_address_id = $salesforce::fetchAddress($addresses_arr);
            
            if (empty($sf_address_id)){

                Log::info('Create Address in Salesforce for Application : ' . $relationships['application']['data']['id']);
                Log::info('Address ID : ' . $value['id']);

                //create a new address
                $sf_address_id = $salesforce::insertAddress($addresses_arr);
            }else{
                $sf_address_id = $sf_address_id[0]->Id;
            }

            // print_r($sf_address_id) ; echo "<br>";
            // dd($sf_address_id[0]->Id);
            $address_list[] = [ 'id'            =>   $value['id'] , 
                                'sf_address_id' =>   ($sf_address_id != null) ? $sf_address_id : null,
                                'location'      =>   Helpers::getLocation($value['attributes'])
                                // 'occupancies'   =>  $this->flatOccupancies($relationships['occupancies']['data']) 
            ];

        }

        return $address_list;

    }

    private function flatOccupancies($occupancies)
    {
        if ($occupancies) {
            $array = array_map(function ($arr) {
                return $arr['id'];
            }, $occupancies);

            return $array;
        }
      
        return null;
        
    }

}