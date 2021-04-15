<?php

namespace App\Traits\Leads;

use App\Http\Helpers\LeadRelatedDataHelpers as Helpers;
use App\Http\Controllers\SalesforceDataController;


trait AddressList
{


    public function getAdressList($addresses, $role_list, $partition, $levin)
    {

        // dd($addresses);

        // get the address data
        foreach($addresses as $key => $value){

           

            $attributes = $value['attributes'];
            $relationships = $value['relationships'];

            $addresses_arr = ['street_number' => $attributes['street-number'],
                'street_name' => $attributes['street-name'],
                'street_type' => $attributes['street-type'],
                'suburb' => $attributes['suburb'],
                'state' => $attributes['state'],
                'country' => $attributes['country'],
                'postcode' => $attributes['postcode'],
            ];

            $salesforce = new SalesforceDataController();
            $address = $salesforce::fetchAddress($addresses_arr);
            
            dd($address);

            if (empty($address)) {
                
                // assign the address

                // get the related FO except for people and business
                foreach ($relationships as $k => $rel) {
                    
                    if (!empty($rel['data'])) {
                        
                        

                        print_r($rel); echo "<br />";
                    }

                }



            }else{

                //create a new address
                // $sf_address = $salesforce::insertAddress($addresses_arr);


            }

           

        }

    }





}