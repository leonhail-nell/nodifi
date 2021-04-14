<?php

namespace App\Traits\Leads;

use App\Http\Helpers\RelatedDataJSONHelpers;

trait PurchaseList
{
    private $purchases, $kinds;

    private function getPurchaseList($purchases)
    {
        $this->purchases = $purchases;
        
        return RelatedDataJSONHelpers::getKindName('Purchase','9-27');
        
    }

    // private function getPurchaseMapping($attributes, $relationships, $count)
    // {
    //     return [
    //         "Account_External_Id__c" => "levin-$this->levin-Account-$count",
    //         "Name" => $attributes['first-name'] . ' ' . $attributes['last-name'],
    //         "RecordTypeId" => $relationships['kind']['data']['id'],
    //         "Gender1__pc" => $attributes['gender'],
    //         "Partition__c" => $this->partition, // hardcoded for the mean time
    //         "FirstName" => $attributes['first-name'],
    //         "MiddleName" => $attributes['middle-name'],
    //         "LastName" => $attributes['last-name'],
    //         "PersonBirthdate" => $attributes['date-of-birth'],
    //         "Age_of_Dependants__c" => $attributes['age-of-dependants'],
    //         "PersonEmail" =>  $attributes['email'],
    //     ];
    // }

}

?>