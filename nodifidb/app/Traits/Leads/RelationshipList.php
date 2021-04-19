<?php

namespace App\Traits\Leads;
use App\Http\Helpers\LeadRelatedDataHelpers as Helpers;


trait RelationshipList
{

    private $accounts, $parts, $partition, $levin, $account_list, $role_list, $people;

    public function getRelationshipList($accounts, $people, $calculations, $parts, $partition, $levin, $role_list)
    {

        $this->accounts = $accounts;
        $this->people = $people;
        $this->parts = $parts;
        $this->partition = $partition;
        $this->levin = $levin;
        $this->role_list = $role_list;

        $rel_count = 0;
        $relationship_list = [];

        foreach ($this->accounts as $key => $value) {

            $attributes = $value['attributes'];
            $relationships = $value['relationships'];

            $y = 1;
            $part_key = 0;

            if (array_key_exists('child-parts', $relationships)) {
        
                while ($y <= count($relationships['child-parts']['data'])) {

                    $child_parts = $relationships['child-parts']['data'][$part_key]['id'];

                    // get related kind
                    $related_kind = $this->getRoleType($child_parts);

                    //Master_Account__c

                    //get the related parent
                    $related_parent = Helpers::getRelatedRelationshipId($child_parts, 'parent', $this->parts);
                    //get the account of related child
                    $related_parent_account = $this->getAccountAssigned($related_parent);


                    //Associated_Account__c

                    //get the related child
                    $related_child = Helpers::getRelatedRelationshipId($child_parts, 'child', $this->parts);                    

                    //get the account of related child
                    $related_child_account = $this->getAccountAssigned($related_child);

                    // ======================================================

                    $role_type = Helpers::getKindName('Part', $related_kind);

                    $relationship_list[] = $this->getRelationshipMapping($related_parent_account, $related_child_account, $role_type, $rel_count);
                   
                    $rel_count++;
                    $part_key++;
                    $y++;
                }

            }
        }        
        
        if (empty($relationship_list)) {

            if (count($people) > 1) { // Joint Account

                foreach ($people as $key => $person) {

                    if ($calculations['attributes']['primary-applicant-id'] == $person['id']) {
                        //Master Account
                        $related_parent_account = $this->getAccountAssigned($person['id']);
                    } else {
                        //Associated_Account__c
                        $related_child_account = $this->getAccountAssigned($person['id']);
                    }
                }

                $relationship_list[] = $this->getRelationshipMapping($related_parent_account, $related_child_account, 'Spouse', 0);
            }
        
        }

        return $relationship_list;
    }

    private function getRelationshipMapping($related_parent_account, $related_child_account, $role_type, $rel_count)
    {

        return [
            "attributes" => [
                "type" => "Relationship__c"
            ],
            "Partition__c"                  =>      $this->partition,
            "Relationship_External_Id__c"   =>      "levin-$this->levin-Relationship__c-$rel_count",
            "RecordTypeId"                  =>       Helpers::getRelationshipRecordType($role_type),
            "Relationship_Type__c"          =>       $role_type,
            "Master_Account__c"             =>       $related_parent_account,
            "Associated_Account__c"         =>       $related_child_account

        ];
                    
    }

    private function getAccountAssigned($account)
    {
        $key = array_search($account, array_column($this->role_list, 'id'));
        $role = $this->role_list[$key];
        $account = $role['Account__c'];
        return $account;
    }


}