<?php

namespace App\Nodifi\Mapping\Salesforce\Lists;

use App\Http\Helpers\LeadRelatedDataHelpers as Helpers;
use App\Nodifi\Mapping\Salesforce\ApplicationData;

class ReferenceList
{
    private $resource;
    private $sf_object;
    private $levin;
    private $addressList;

    public function getList()
    {
        $this->resource = 'Reference';
        $this->sf_object = 'Reference__c';
        $this->levin = ApplicationData::$levin;
        $this->addressList = ApplicationData::$address_list;
        $resources = ApplicationData::$resources;
        $references = $resources['references'] ?? null;

        if (is_array($references)) {
            return array_map(function ($reference) {
                $attributes = $reference['attributes'];
                $relationships = $reference['relationships'];

                if (isset($relationships['kind']['data']['id']) && !empty($relationships['kind']['data']['id'])) {
                    $kind = $relationships['kind']['data']['id'];
                    $address_id = ($relationships['address']['data']['id']) ?? null;

                    return $this->getReferenceMapping($attributes, $kind, $address_id);
                }
            }, $references);
        }
    }

    private function getReferenceMapping($attributes, $kind, $address_id)
    {
        $kindName = Helpers::getKindName($this->resource, $kind);
        $recordType = Helpers::getRecordTypeId($this->sf_object, $kindName);
        $sf_address_id = Helpers::getRelatedAddress($address_id, $this->addressList);

        return [
            'attributes' => [
                'type' => 'Reference__c',
            ],
            'Application__c'        =>      "levin-$this->levin-Application__c-0",
            'RecordTypeId'          =>      $recordType,
            'Reference_Type__c'     =>      $kindName,
            'Business_Name__c'      =>      $attributes['business-name'],
            'Email__c'              =>      $attributes['email'],
            'Address__c'            =>      $sf_address_id,
            'Reference_Name__c'     =>      $attributes['name'],
            'Is_Business__c'        =>      ($attributes['is-business'] == 'Yes') ? true : false,
            'Phone1__c'             =>      $attributes['phone'],
            'Reference_Date__c'     =>      $attributes['date'],
            'Relationship__c'       =>      $attributes['relationship'],
        ];
    }
}
