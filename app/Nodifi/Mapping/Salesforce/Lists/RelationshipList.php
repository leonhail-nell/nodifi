<?php

namespace App\Nodifi\Mapping\Salesforce\Lists;

use App\Http\Helpers\LeadRelatedDataHelpers as Helpers;
use App\Models\Application\Part;
use App\Nodifi\Mapping\Salesforce\ApplicationData;
use Illuminate\Support\Facades\Log;

class RelationshipList
{
    private $accounts;

    private $parts;

    private $partition;

    private $levin;

    private $account_list;

    private $role_list;

    private $people;

    private $calculations;

    public function getList($role_list)
    {
        Log::info($role_list);
        $channel = Helpers::getChannel();
        $partition = Helpers::getPartition($channel);
        $this->levin = ApplicationData::$levin;
        $resources = ApplicationData::$resources;

        $this->accounts = $resources['accounts'];
        $this->people = ($resources['people']) ?? null;
        $this->parts = $resources['parts'];
        $this->calculations = $resources['calculations'];
        $this->partition = $partition;
        $this->role_list = $role_list;

        $rel_count = 0;
        $relationship_list = [];

        foreach ($this->accounts as $key => $value) {
            $attributes = $value['attributes'];
            $relationships = $value['relationships'];

            $y = 1;
            $part_key = 0;

            if (array_key_exists('child-parts', $relationships) && ! empty($relationships['child-parts']['data'])) {
                while ($y <= count($relationships['child-parts']['data'])) {
                    $child_parts = $relationships['child-parts']['data'][$part_key]['id'];

                    $childPart = Part::find($child_parts);

                    if (is_null($childPart?->child_partable_id)) {
                        $part_key++;
                        $y++;
                        continue;
                    }

                    // get related kind
                    $related_kind = $this->getRoleType($child_parts);

                    Log::info('child_parts '.$child_parts, ['attributes ' => $attributes]);
                    //Master_Account__c

                    //get the related parent
                    $related_parent = Helpers::getRelatedRelationshipId($child_parts, 'parent', $this->parts);

                    //get the account of related child
                    $related_parent_account = $this->getAccountAssigned($related_parent);
                    $role_record_type_id = $related_parent_account['RecordTypeId'];

                    //Associated_Account__c

                    //get the related child
                    $related_child = Helpers::getRelatedRelationshipId($child_parts, 'child', $this->parts);

                    //get the account of related child
                    $related_child_account = $this->getAccountAssigned($related_child);

                    // ======================================================

                    $role_type = Helpers::getKindName('Part', $related_kind);

                    $relationship_list[] = $this->getRelationshipMapping($related_parent_account['Account__c'], $related_child_account['Account__c'], $role_record_type_id, $role_type, $rel_count);
                    $rel_count++;
                    $part_key++;
                    $y++;
                }
            }
        }

        if (empty($relationship_list)) {
            if (count($this->people) > 1) { // Joint Account has no child-parts
                $role_record_type_id = $related_parent_account = $related_child_account = null;

                foreach ($this->people as $key => $person) {
                    if ($this->calculations['attributes']['primary-applicant-id'] == $person['id']) {
                        //Master Account
                        $related_parent_account = $this->getAccountAssigned($person['id']);
                        $role_record_type_id = $related_parent_account['RecordTypeId'];
                    } else {
                        //Associated_Account__c
                        $related_child_account = $this->getAccountAssigned($person['id']);
                    }
                }

                $relationship_list[] = $this->getRelationshipMapping($related_parent_account['Account__c'], $related_child_account['Account__c'], $role_record_type_id, 'Spouse', 0);
            }
        }

        return $relationship_list;
    }

    private function getRelationshipMapping($related_parent_account, $related_child_account, $role_record_type_id, $role_type, $rel_count)
    {
        return [
            'attributes' => [
                'type' => 'Relationship__c',
            ],
            'Partition__c' => $this->partition,
            'Relationship_External_Id__c' => "levin-$this->levin-Relationship__c-$rel_count",
            'RecordTypeId' => Helpers::getRelationshipRecordType($role_type),
            'Relationship_Type__c' => $this->transformRelationshipType($role_type, $role_record_type_id),
            'Master_Account__c' => $related_parent_account,
            'Associated_Account__c' => $related_child_account,

        ];
    }

    private function getAccountAssigned($account)
    {
        $key = array_search($account, array_column($this->role_list, 'id'));
        $role = $this->role_list[$key];
        // $account = $role['Account__c'];
        return $role;
    }

    private function transformRelationshipType($role_type, $role_record_type)
    {
        switch ($role_type) {
            case 'Non-Borrowing Spouse':
                $role_type = 'Spouse';
                break;
            case 'Non-Borrowing Spouse':
                $role_type = 'Spouse';
                break;
            case 'Beneficial Owner':
                $role_type = 'Major Shareholder';
                break;
            default:
                // code...
                break;
        }

        //Applicant Trust , Partner Trust, Trustee Company
        if (($role_record_type == '0126F00000175xtQAA' || $role_record_type == '0126F00000198k4QAA' || $role_record_type == '0126F00000175y3QAA')
        && $role_type == 'Beneficial Owner') {
            $role_type = 'Primary Beneficiary';
        }

        //Partner - Company
        if ($role_record_type == '0126F00000198k3QAA' && $role_type == 'Beneficial Owner') {
            $role_type = 'Major Shareholder';
        }

        return $role_type;
    }

    private function getRoleType($parent_part)
    {
        $key = array_search($parent_part, array_column($this->parts, 'id'));

        return $this->parts[$key]['relationships']['kind']['data']['id'];
    }
}
