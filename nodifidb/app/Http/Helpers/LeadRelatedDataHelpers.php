<?php

namespace App\Http\Helpers;

use App\Http\Controllers\SalesforceDataController;
use App\Models\Application\Application;
use App\Models\Application\Lead;
use Illuminate\Support\Facades\Log;

class LeadRelatedDataHelpers
{
    const CONFIG_PATH_WINDOWS = 'resources\files\lookup';
    const CONFIG_PATH_LINUX = 'resources/files/lookup';

    const TENANT_GROUP_MAPPING = [
                    'Nodifi' => 'NODIFI - NODI',
                    'Loan Market' => 'LOAN MARKET - LMAF',
                    'Plan' => 'LOAN MARKET - PLAN',
                    'Fast' => 'LOAN MARKET - FAST',
                    'Choice' => 'LOAN MARKET - CHCE',
                ];

    public static function getKindName($resource, $kindId)
    {
        $path = CommonHelpers::isWindows() ? self::CONFIG_PATH_WINDOWS.'\kinds.json' : self::CONFIG_PATH_LINUX.'/kinds.json';
        $kindsPath = base_path($path);
        $kinds = json_decode(file_get_contents($kindsPath), true);

        array_walk($kinds, function ($item, $key) use (&$name, &$kindId, &$resource) {
            if ($item['name'] == ucfirst($resource)) {
                $name = self::getName($item['children'], $kindId);
            }
        });

        return $name;
    }

    private static function getName($array, $kindId, $kindName = null)
    {
        foreach ($array as $item) {
            if ($item['id'] != $kindId) {
                if (! empty($item['children'])) {
                    $kindName = self::getName($item['children'], $kindId, $kindName);
                }
            } else {
                $kindName = $item['name'];
                break;
            }
        }

        return $kindName;
    }

    public static function getParentChildKind($resource, $kindId, $isMostParent = false)
    {
        $path = CommonHelpers::isWindows() ? self::CONFIG_PATH_WINDOWS.'\kinds.json' : self::CONFIG_PATH_LINUX.'/kinds.json';
        $kindsPath = base_path($path);
        $kinds = json_decode(file_get_contents($kindsPath), true);

        array_walk($kinds, function ($item, $key) use (&$kind, &$kindId, &$resource, &$mostParentsList, &$isMostParent) {
            if ($item['name'] == ucfirst($resource)) {
                $kind = self::getChildren($item['children'], $kindId, $isMostParent);
                $mostParentsList = array_column($item['children'], 'name');
            }
        });

        if ($isMostParent) {
            return [$mostParentsList, $kind];
        }

        $parent = ($kind['parent']) ?? $kind;
        $child = ($kind['child']) ?? '';

        return [$parent, $child];
    }

    private static function getChildren($children, $kindId, $isMostParent, $kindName = null, $parent = null, $kindWithNoChild = true, $parents = [])
    {
        foreach ($children as $item) {
            if ($item['id'] != $kindId) {
                if (! empty($item['children'])) {
                    if ($isMostParent) {
                        array_push($parents, $item['name']);
                    }
                    $kindName = self::getChildren($item['children'], $kindId, $isMostParent, $kindName, $item['name'], false, $parents);
                }
            } else {
                if ($kindWithNoChild) {
                    $kindName = $item['name'];
                } else {
                    $kindName['parent'] = (empty($parents)) ? $parent : $parents;
                    $kindName['child'] = $item['name'];
                }

                break;
            }
        }

        return $kindName;
    }

    public static function getMostParentKindName($resource, $kindId)
    {
        [$mostParentsList, $kind] = self::getParentChildKind($resource, $kindId, true);

        if (isset($kind['parent'])) {
            $parents = $kind['parent'];

            krsort($parents);
            $ctr = (count($parents) - 1);
            $loop = true;
            $mostParent = null;

            while ($loop) {
                if (in_array($parents[$ctr], $mostParentsList)) {
                    $mostParent = $parents[$ctr];
                    $loop = false;
                }

                $ctr--;
            }
        } else {
            $mostParent = $kind;
        }

        return $mostParent;
    }

    public static function getRecordTypeId($sf_object, $name, $subName = null)
    {
        $path = CommonHelpers::isWindows() ? self::CONFIG_PATH_WINDOWS.'\recordtype.json' : self::CONFIG_PATH_LINUX.'/recordtype.json';
        $recordTypePath = base_path($path);
        $recordTypes = json_decode(file_get_contents($recordTypePath), true);

        switch ($sf_object) {
            case 'Purchase__c':
                $recordType = self::getTransformRecordType($name, $subName);
                break;
            default:
                $recordType = $name;
                break;
        }

        array_walk_recursive($recordTypes[$sf_object], function ($item, $key) use (&$recordTypeId, &$recordType) {
            if ($item === $recordType) {
                $recordTypeId = $key;
            }
        });

        return $recordTypeId;
    }

    private static function getTransformRecordType($name, $subName, $is_null = false)
    {
        $recordType = null;

        switch ($name) {

            case 'Motor Vehicle':
            case 'Agricultural Machinery':
            case 'Yellow Goods':
                $recordType = $name;
                break;

            case 'Heavy Vehicles':
                $recordType = 'Vehicle - Heavy';
                break;

            case 'Marine Engine':
                $recordType = 'Marine - Engine';
                break;

            case 'Other Equipment':
                $recordType = 'Other Serial Numbered Asset';
                break;

            case 'Motorbike (Road Registered)':
            case 'Trail Bike (Unregistered)':
            case 'Motorhome':
            case 'Other Leisure':
                $recordType = 'Vehicle - Leisure';
                break;

            case 'Caravan':
            case 'Camper Trailer':
            case 'Horse Float':
            case 'Light Trailer':
                $recordType = 'Vehicle - Light Trailer';
                break;

            case 'Boat (Trailered)':
            case 'Boat (Moared)':
            case 'Jetski':
                $recordType = 'Marine - Vessel';
                break;

            default:
                $recordType = (! $is_null) ? self::getTransformRecordType($subName, true) : '';
                break;
        }

        return $recordType;
    }

    public static function getRelatedRelationshipId($array_search, $relationship, $resource)
    {
        $key = array_search($array_search, array_column($resource, 'id'));

        return $resource[$key]['relationships'][$relationship]['data']['id'];
    }

    public static function getRoleBelongsToFO($accounts, $resource)
    {

        //get the role ids
        $ids = [];
        $roles = [];
        array_walk_recursive($accounts, function ($item, $key) use (&$ids) {
            if ($key === 'id') {
                $ids[] = $item;
            }
        });

        foreach ($resource  as $key => $value) {
            if (in_array($value['id'], $ids, true)) {
                $roles[] = $value['Role_External_Id__c'];
            }
        }
        // change the array to semicolon delimited
        $roles = implode(';', $roles);

        return $roles;
    }

    public static function transformYesNo($value)
    {
        if ($value == 'Yes') {
            return true;
        } else {
            return false;
        }
    }

    public static function getPrimaryApplicantName($account, $account_external_id)
    {
        $key = array_search($account_external_id, array_column($account, 'Account_External_Id__c'));
        $primary_applicant = ($account[$key]['Name']) ?? $account[$key]['FirstName'].' '.$account[$key]['LastName'];

        return $primary_applicant;
    }

    public static function getPrimaryRole($calculations, $roleList)
    {
        $primaryApplicantId = $calculations['attributes']['primary-applicant-id'];
        $key = array_search($primaryApplicantId, array_column($roleList, 'id'));

        $primary_role = $roleList[$key];

        return $primary_role;
    }

    public static function getRelatedAddress($address_id, $address_list, $loc = null)
    {
        if ($address_list) {
            $key = array_search($address_id, array_column($address_list, 'id'));

            if (is_int($key)) {
                if ($loc) {
                    return $address_list[$key];
                }

                return $address_list[$key]['sf_address_id'];
            }
        }
    }

    public static function getLoanType($loans)
    {
        $loan_kind = $loans['relationships']['kind']['data']['id'];
        $loan_type = self::getKindName('Loan', $loan_kind);

        return $loan_type;
    }

    public static function getBusinessRoleRecordType($role, $loan_type, $child_parts)
    {
        $record_type = '';
        if ($role == 'Applicant') {
            switch ($loan_type) {
                case 'Company':
                    $record_type = 'Applicant - Company';
                    break;
                case 'Partnership':
                    $record_type = 'Applicant - Partnership';
                    break;
                case 'Trust':
                    $record_type = 'Applicant - Trust';
                    break;
                default:
                    $record_type = 'Applicant - Sole Trader';
                    break;
            }
        }

        if ($role == 'Guarantor') {
            switch ($loan_type) {
                case 'Company':
                    $record_type = 'Guarantor - Commercial - Company';
                    break;
                default:
                    case 'Trust':
                    $record_type = 'Guarantor - Commercial - Trust';
                    break;
            }
        }

        if ($role == 'Partner') {
            switch ($loan_type) {
                case 'Company':
                    $record_type = 'Partner - Company';
                    break;
                case 'Trust':
                    $record_type = 'Partner - Trust';
                    // no break
                default:
                    break;
            }
        }

        if ($role == 'Trustee' && ($loan_type == 'Company' || $loan_type == 'Trust')) {
            $record_type = 'Trustee - Company';
        }

        if ($role == 'Beneficial Owner' && $loan_type != 'Individual') {
            $record_type = 'Beneficial Owner - Business';
        }

        if (empty($child_parts) && $record_type == '') {
            switch ($role) {
                case 'Non-Borrowing Spouse':
                    $record_type = 'Non-Borrowing Spouse';
                    break;

                case 'Director':
                    $record_type = 'Company Director';
                    break;

                case 'Purchaser - Sourcing':
                    $record_type = 'Purchaser - Sourcing';
                    break;

                default:

                    Log::info('getBusinessRoleRecordType Error. RecordType Not Found. ', ['Role ' => $role, 'loan_type ' => $loan_type, 'child_parts ' => $child_parts]);

                    break;
            }
        }

        Log::info('getBusinessRoleRecordType ', ['Role ' => $role, 'loan_type ' => $loan_type, 'child_parts ' => $child_parts, 'record_type' => $record_type]);

        return self::getRecordTypeId('Role__c', $record_type);
    }

    public static function getPeopleRoleRecordType($role)
    {
        switch ($role) {

            case 'Guarantor':
                $record_type = 'Guarantor - Commercial - Individual';
                break;

            case 'Beneficial Owner':
                $record_type = 'Beneficial Owner - Individual';
                break;

            case 'Partner':
                $record_type = 'Partner - Individual';
                break;

            case 'Non-Borrowing Spouse':
                $record_type = 'Non-Borrowing Spouse';
                break;

            case 'Director':
                $record_type = 'Company Director';
                break;

            case 'Purchaser - Sourcing':
                $record_type = 'Purchaser - Sourcing';
                break;

            case 'Applicant':
                $record_type = 'Applicant - Individual';
                break;

            case 'Trustee':
                $record_type = 'Trustee - Individual';
                break;

            default:

                Log::info('getPeopleRoleRecordType Error. RecordType Not Found. ', ['Role ' => $role]);

                break;
        }

        return self::getRecordTypeId('Role__c', $record_type);
    }

    /**
     * $role_type - role e.g Applicant
     * $primary_role - Helpers::getPrimaryRole($this->calculations, $this->accounts);
     * $id - businesses / people id.
     */
    public static function getRoleType($role_type, $primary_role, $id)
    {
        if ($role_type == 'Applicant' && $primary_role['id'] == $id) {
            $role_type = 'Primary Applicant';
        } elseif ($role_type == 'Applicant' && $primary_role['id'] != $id) {
            $role_type = 'Co-Applicant';
        } elseif ($role_type == 'Purchaser Sourcing') {
            $role_type = 'Purchaser';
        } else {
            $role_type = $role_type;
        }

        return $role_type;
    }

    public static function getCurrentOccupancy($occupancies, $addresses, $person = null)
    {
        //Logic need to resolve: if occupancy has no relationship with business (primary applicant),
        //how to know the primary occupancy if Joint account?
        //I might need to change the logic of this tomorrow
        $current_address = '';
        $current_occupancy = '';

        if ($occupancies != null) {
            foreach ($occupancies as $key => $value) {
                $attributes = $value['attributes'];

                $relationships = $value['relationships'];
                if ($attributes['occupancy-situation'] == 'Current') {
                    $related_person = $value['relationships']['person']['data']['id'];

                    if ($related_person == $person) {
                        $address = $relationships['address'];
                        $current_occupancy = $attributes;

                        if (is_array($addresses)) {
                            $key = array_search($address['data']['id'], array_column($relationships['address'], 'id'));
                            $current_address = $addresses[$key]['attributes'];
                        }
                    }
                }
            }
        }

        return [$current_address, $current_occupancy];
    }

    public static function getRelationshipRecordType($role)
    {
        switch ($role) {

            case 'Non-Borrowing Spouse':
            case 'Spouse':
                $record_type = 'Spouse';
                break;
            default:
                $record_type = 'Business Relationship';
                break;
        }

        return self::getRecordTypeId('Relationship__c', $record_type);
    }

    public static function getPartition($channel)
    {
        switch ($channel) {
            case 'OLOANS':
                return 'Positive';
                break;
            default:
                return 'Nodifi';
                break;
        }
    }

    public static function getChannel()
    {
        $domain = tenant()->domains;
        $tenant = explode('.', array_pop($domain))[0];

        switch ($tenant) {
            case 'onlineloans':
                return 'OLOANS';
                break;
            case 'loanmarket':
            case 'plan':
            case 'choice':
            case 'fast':
                return 'LMAF';
                break;
            default:
                return 'NODIFI';
                break;
        }
    }

    public static function getLeadRecordType($loan_type)
    {
        switch ($loan_type) {
            case 'Unsecured Personal Loan':
                $record_type = 'Unsecured';
                break;

            case 'Property Finance':
                $record_type = 'Mortgage';
                break;

            default:
                $record_type = 'Asset';
                break;
        }

        return self::getRecordTypeId('Lead', $record_type);
    }

    public static function getRelatedIncomeByPersonId($incomes, $person_id)
    {
        foreach ($incomes as $key => $inc) {
            if ($inc['attributes']['income-situation'] == 'Current') {
                $related_person = $inc['relationships']['people']['data'];

                foreach ($related_person as $k => $person) {
                    if ($person['id'] == $person_id) {
                        return $inc;
                    }
                }
            }
        }
    }

    public static function getRelFoLinks($relationships, $fo_resource)
    {
        $relFoLinks = [];

        foreach ($relationships as $relKey => $relVal) {
            if (in_array($relKey, $fo_resource) && ! empty($relVal['data'])) {
                $relFoLinks[$relKey] = $relVal['data'];
            }
        }

        return $relFoLinks;
    }

    public static function getLeadPurpose($asset_type, $asset_sub_type, $loan_type)
    {
        if ($asset_type == 'Motor Vehicle') {
            $lead_purpose = 'Car Loan';
        } elseif ($asset_type == 'Agricultural Machinery' || $asset_type == 'Yellow Goods') {
            $lead_purpose = $asset_type;
        } elseif ($asset_type == 'Heavy Vehicles') {
            $lead_purpose = 'Heavy Vehicle Loan';
        } elseif ($asset_type == 'Other Equipment') {
            $lead_purpose = 'Equipment Loan';
        } elseif ($asset_type == 'Leisure Goods') {
            switch ($asset_sub_type) {
                case 'Motorbike (Road Registered)':
                case 'Motorhome':
                    $lead_purpose = 'Bike Loan';
                    break;
                case 'Caravan':
                case 'Camper Trailer':
                    $lead_purpose = 'Caravan Loan';
                    break;
                case 'Boat (Trailered)':
                case 'Boat (Moared)':
                case 'Jetski':
                case 'Marine Engine':
                    $lead_purpose = 'Boat Loan';
                    break;
                default:
                    $lead_purpose = 'Other Loan';
                    break;
            }

            /* }else if($loan_type == 'Unsecured Personal Loan') {

                 $lead_purpose = 'Personal';*/
        } else {
            $lead_purpose = 'Other Loan';
        }

        return $lead_purpose;
    }

    public static function getLeadPrimaryPerson($calculations, $people)
    {
        $primaryApplicantType = $calculations['attributes']['primary-applicant-type'];

        if ($primaryApplicantType == 'people') {
            $primaryApplicantId = $calculations['attributes']['primary-applicant-id'];
            $key = array_search($primaryApplicantId, array_column($people, 'id'));

            if (is_int($key)) {
                $primary_person = $people[$key];
            }
        } else {
            foreach ($people as $person) {
                if (! empty($person['relationships']['incomes']['data'])) {
                    return $person;
                }
            }
        }

        //* If the primary person is empty, get the first person in the record
        if (empty($primary_person)) {
            //* get the first person from $people array
            return $people[0];
        }

        return $primary_person;
    }

    public static function getLocation($attributes)
    {
        $path = CommonHelpers::isWindows() ? self::CONFIG_PATH_WINDOWS.'\locations.json' : self::CONFIG_PATH_LINUX.'/locations.json';
        $locationsPath = base_path($path);
        $locations = json_decode(file_get_contents($locationsPath), true);

        $loc = $attributes['postcode'].'-'.$attributes['suburb'];
        $sf_object_id = null;

        foreach ($locations as $location) {
            if ($location['Name'] === strtoupper($loc)) {
                $sf_object_id = $location['Id'];
            }
        }

        return $sf_object_id;
    }

    public static function getVisa($name)
    {
        $path = CommonHelpers::isWindows() ? self::CONFIG_PATH_WINDOWS.'\visas.json' : self::CONFIG_PATH_LINUX.'/visas.json';
        $visasPath = base_path($path);
        $visas = json_decode(file_get_contents($visasPath), true);

        $sf_object_id = null;

        foreach ($visas as $visa) {
            if ($visa['Name'] === $name) {
                $sf_object_id = $visa['Id'];
            }
        }

        return $sf_object_id;
    }

    public static function getAddressList($addresses)
    {
        if ($addresses != null) {
            // get the address data
            foreach ($addresses as $key => $value) {
                $attributes = $value['attributes'];
                $relationships = $value['relationships'];

                foreach ($attributes as $k => $at) {
                    $ky = str_replace('-', '_', $k);
                    $addresses_arr[$ky] = $at;
                }

                $salesforce = new SalesforceDataController();
                $sf_address_id = $salesforce::fetchAddress($addresses_arr);

                if (empty($sf_address_id)) {
                    Log::info('Create Address in Salesforce for Application : '.$relationships['application']['data']['id']);
                    Log::info('Address ID : '.$value['id']);

                    //create a new address
                    $sf_address_id = $salesforce::insertAddress($addresses_arr);
                } else {
                    $sf_address_id = $sf_address_id[0]->Id;
                }

                // print_r($sf_address_id) ; echo "<br>";
                // dd($sf_address_id[0]->Id);
                $address_list[] = ['id'            =>   $value['id'],
                                    'sf_address_id' =>   ($sf_address_id != null) ? $sf_address_id : null,
                                    'location'      =>   self::getLocation($value['attributes']),
                                    // 'occupancies'   =>  $this->flatOccupancies($relationships['occupancies']['data'])
                ];
            }
        } else {
            $address_list = null;
        }

        return $address_list;
    }

    public function flatOccupancies($occupancies)
    {
        if ($occupancies) {
            $array = array_map(function ($arr) {
                return $arr['id'];
            }, $occupancies);

            return $array;
        }
    }

    public static function getAssetSubAssetType($parent_kind, $child_kind, $mostParent)
    {
        if ($mostParent == $parent_kind) {
            if ($child_kind == null) {
                $asset_type = $parent_kind;
                $sub_asset_type = null;
            } else {
                $asset_type = $child_kind;
                $sub_asset_type = null;
            }
        } else {
            $asset_type = $parent_kind;
            $sub_asset_type = $child_kind;
        }

        return [$asset_type, $sub_asset_type];
    }

    public static function setIntroducerAndSupport($application, $sfObject = 'Lead', $eventName = Application::EVENTS['submitted'])
    {
        $array = [];

        if (is_null($application)) {
            return;
        }
        if ($application->isGuest()) {
            return [];
        }

        $eventLogs = $application->eventLogs;
        $owner = $application->owner()->first()->username;

        //* get application group
        $group = $application->group;

        $salesforce = new SalesforceDataController();
        $introducer = $salesforce->fetchBrokerContactById($owner);

        if (! is_null($group) && $sfObject != 'Case') {
            if ($group->id == 1) {
                $salesfcGroup = $introducer[0]->Partner__c ?? null;
            } else {
                $groupRecord = $salesforce->fetchPartnerByGroupId($group->id, self::TENANT_GROUP_MAPPING[getCurrentTenant()]);
                $salesfcGroup = $groupRecord[0]->Id ?? null;
            }
        }
        // $owner = 'NODI.056120';

        $key = ($sfObject == 'Case') ? 'Introducer1__c' : 'Introducer__c';
        $array[$key] = $introducer[0]->Id ?? null;
        $array['Referral_Partner__c'] = $introducer[0]->Partner__c ?? null;
        $array['Partner_Group__c'] = $introducer[0]->Partner__r->Partner_Parent__c ?? null;
        if ($sfObject != 'Case') {
            $array['Nod_Group__c'] = $salesfcGroup ?? null;
        }

        if (! is_null($eventLogs)) {
            foreach ($eventLogs as $key => $event) {
                if ($event->event->name == $eventName) {
                    $submitter = $event->user->username;

                    if (! is_null($submitter) && ($submitter != $owner)) {
                        $introducerSupport = $salesforce->fetchBrokerContactById($submitter);

                        if (! is_null($introducerSupport)) {
                            $key1 = ($sfObject == 'Case') ? 'Introducer1_Support__c' : 'Introducer_Support__c';

                            $array[$key1] = $introducerSupport[0]->Id ?? null;
                        }
                    }
                }
            }
        }

        return $array;
    }

    //* getIntroducerOLD is deprecated method, please don't use this

    public static function getIntroducerOLD($username, $isSupport = false, $sf_object = 'Leads')
    {

        // $username = "NODI.055576";
        $salesforce = new SalesforceDataController();
        $broker = $salesforce->fetchBrokerContactById($username);

        if ($broker != null) {
            if ($isSupport) {
                if ($sf_object == 'Case') {
                    return [
                        'Introducer1_Support__c'  => $broker[0]->Id,
                    ];
                }

                return [
                    'Introducer_Support__c'  => $broker[0]->Id,
                ];
            } else {
                $parent_partner = '';
                if (isset($broker[0]->Partner__r->Partner_Parent__c)) {
                    $parent_partner = $broker[0]->Partner__r->Partner_Parent__c;
                }

                if ($sf_object == 'Case') {
                    return [
                        'Introducer1__c'      => $broker[0]->Id,
                        'Referral_Partner__c' => $broker[0]->Partner__c,
                        'Partner_Group__c'    => $parent_partner,
                    ];
                }

                return [
                    'Introducer__c'       => $broker[0]->Id,
                    'Referral_Partner__c' => $broker[0]->Partner__c,
                    'Partner_Group__c'    => $parent_partner,
                ];
            }
        }
    }

    public static function getApplicationType($calculations)
    {
        if ($calculations['attributes']['application-type'] == 'Consumer - Individual - Non Borrowing Spouse') {
            return 'Consumer - Individual';
        } else {
            return $calculations['attributes']['application-type'];
        }
    }

    public static function defaultZero($val)
    {
        return ! empty($val) ? $val : 0;
    }

    public static function getRelatedExternalAccount($role_list, $role_external_id)
    {
        foreach ($role_list as $val) {
            if ($val['Role_External_Id__c'] == $role_external_id) {
                return $val['Account__c'];
            }
        }
    }

    public static function setSubmissionType($application)
    {
        $isTickNFlick = $application->leads()->where('form', 'Tick n Flick')->exists();
        $submissionType = ($isTickNFlick) ? 'Lead' : 'Full Application';

        if ($application->tnf === 1 && $submissionType == 'Full Application') {
            return 'Lead';
        } else {
            return $submissionType;
        }
    }

    public static function getReferralType(Application $application): string
    {
        if ($application->leads()->where('form', 'Tick n Flick')->exists()) {
            return 'Tick n Flick';
        }

        if ($application->hybrid_tnf == 1) {
            return 'Hybrid';
        }

        return 'Co-Pilot';
    }

    public static function getLeadLoanType(Lead $lead) : string
    {
        if ($lead->loan_type == 'Unsecured') {
            
            if ($lead->finance_for_business_purposes == 'Yes') {
                return 'Business Funding';
            } else {
                return 'Unsecured Personal Loan';
            }
        }
            
        return $lead->loan_type;
    }
  
}
