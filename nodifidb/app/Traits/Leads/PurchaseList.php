<?php

namespace App\Traits\Leads;

use App\Http\Helpers\Nodifi\Api\RelatedDataJSONHelpers;

trait PurchaseList
{
    private $purchases, $kinds;

    private function getPurchaseList($purchases, $kinds)
    {
        $this->purchases = $purchases;
        $this->kinds = $kinds;
        
        return RelatedDataJSONHelpers::getKindName($kinds,'Purchase','9-27');
        
    }

    // private function getAccountPeopleMapping($attributes, $relationships, $count)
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