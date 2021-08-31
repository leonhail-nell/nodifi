<?php

namespace App\Traits;

use App\Http\Helpers\LeadRelatedDataHelpers as Helpers;
use Illuminate\Support\Facades\Log;
use Schema;
use App\Models\Application\Person;
use App\Models\Application\Business;
use Illuminate\Support\Str;

// use Faker\Provider\Person;
trait AppPDF
{

    public static function getOwners($resource)
    {
        $busArr = array();
        $peopleArr = array();
        $people = $resource->people;

        if ($people) {
            
            foreach ($people as $key => $person) {

                if (!empty($person->kind)) {
                    $peopleArr[] = $person->first_name . ' ' . $person->last_name;
                }
            }
        }

        $businesses = $resource->businesses;
        if ($businesses) {
            foreach ($businesses as $key => $business) {

                if (!empty($business->kind)) {
                    $busArr[] = $business->business_name;
                }
            }
        }

        $ownersArr = array_merge($busArr, $peopleArr);

        $owners = implode(",", $ownersArr);

        return $owners;
    }

    public static function getIncomes($role, $roleName)
    {
        $incomesArr = array();

        foreach ($role->incomes as $key => $income) 
        {
            // * always check if object has related kind

            if (!empty($income->kind))
            {

                $fields = self::getIncomeToMap();

                foreach ($fields as $key => $field) {

                    $data[self::formatLabel($field)] = $income->$field;

                    if (is_numeric($income->$field)) {
                        $data[self::formatLabel($field)] = self::formatMoney($income->$field);
                    }
                }

                $incomesArr[] = 
                [
                    'Income Situation' => $income->income_situation . ' - ' . $roleName,
                    'Income Type' => Helpers::getKindName('Part', $income->kind->id),
                    'Income Start Date' => date("d/m/Y", strtotime($income->start_date)),
                    'Income End Date' =>  date("d/m/Y", strtotime($income->end_date)),
                    'Employer Name' => $income->employer_name, //* will ask chris what is the abn field and if the person is self employed
                    'Employer ABN' => $income->abn,
                    'Emnployer Contact Person' =>  $income->employment_contact_person,
                    'Employer Contact Number' =>  $income->contact_person_direct_mobile, //* not sure if this is the field
                    'Data' => $data

                ];

            }                  
        }

        return $incomesArr;

    }

    public static function getExpenses($expenses)
    {
        $array = $livingArr = array();
        $combined = 0;
        foreach ($expenses as $key => $expense) {

            $owners = self::getOwners($expense);

            if (!empty($expense->kind)) {

                $kind = Helpers::getKindName('Expense', $expense->kind->id);

                if ($kind == 'Living Expenses') {

                    $columns = Schema::getColumnListing('expenses');

                    foreach ($columns as $key => $col) {
                        if (str_contains($col, 'living')) {
                            $living[] = $col;
                        }
                    }

                    foreach ($living as $key => $field) {

                        $livingArr[] = [
                            'Type' => self::formatLabel($field),
                            'Owners' => $owners,
                            'Amount' => self::formatMoney($expense->$field)

                        ];

                        $combined += $expense->$field;
                    }
                } else {

                    $array[] = [

                        'Type' => $kind,
                        'Owners' => $owners,
                        'Amount' => self::formatMoney($expense->payment_amount),

                    ];

                    $combined += $expense->payment_amount;
                }

                $owners = "";
            }
        }

        if (!empty($livingArr)) {
            $array += $livingArr;
        }

        return [$array, self::formatMoney($combined)];
    }

    public static function getLinkResource($linkResource, $relatedResource, $resource)
    {

        $link = null;

        $Rel = $resource->$relatedResource;

        foreach ($linkResource as $key => $lkr) {

            foreach ($Rel as $Relkey => $r) {

                switch ($relatedResource) {
                    case 'assets':
                        if (
                            $r->kind->id == $lkr->kind->id &&
                            $r->asset_value == $lkr->asset_value
                        ) {
                            // echo $r->kind->id . ' == ' . $lkr->kind->id;
                            // echo "<br>";                       
                            $link =  $key + 1;
                        }
                        break;
                    case 'liabilities':
                        if (
                            $r->kind->id == $lkr->kind->id &&
                            $r->amount_financed == $lkr->amount_financed &&
                            $r->amount_owing == $lkr->amount_owing
                        ) {
                            $link =  $key + 1;
                        }
                        break;

                    default:
                        Log::debug('No Related Resource Define');
                        break;
                }
            }
        }

        return $link;

    }

    public static function getAssetLiabilities($resource, $className, $relatedResource, $linkResource)
    {
        $creditLimit = $amountOwing = $monthlyPayment = $assetValue = 0;
        $combined = $array = [];

        foreach ($resource as $key => $res) 
        {

            // * make sure it has related kind, else don't include

            if (!empty($res->kind)) {

                $kind = Helpers::getKindName($className, $res->kind->id);

                $owners = self::getOwners($res);
                
                $link = self::getLinkResource($linkResource, $relatedResource, $res);
               
                $substr = substr($className, 0, 1);

                switch ($className) {
                    case 'Asset':
                        $relAddress = $res->address;
                        $array[] = [
                            'Id' => $res->id,
                            'Type' => $kind,
                            'Owners' => $owners,
                            'Link' => $link == null ? '' : "$substr:" . $link,
                            'Amount' => self::formatMoney($res->asset_value),
                            'Address' => self::getAddress($relAddress) ?? ""  
                        ];
                        $combined = self::formatMoney($assetValue += $res->asset_value);
                        break;

                    case 'Liability':
                        $array[] = [
                            'Id' => $res->id,
                            'Type' => $kind,
                            'Owners' => $owners,
                            'Link' => $link == null ? '' : "$substr:" . $link,
                            'Amount' => self::formatMoney($res->amount_owing),
                            'Credit Limit' => self::formatMoney($res->credit_limit),
                            'Monthly Payment' => self::formatMoney($res->amount_financed),
                        ];
                        
                        $combined = [
                            'Combined Credit Limits' => self::formatMoney($creditLimit += $res->credit_limit),
                            'Combined Liabilities' => self::formatMoney($amountOwing += $res->amount_owing),
                            'Combined Monthly Payment' => self::formatMoney($monthlyPayment += $res->amount_financed)
                        ];
                        break;
                    default:
                        # code...
                        break;
                }
                $owners = "";

            }

        }

        return [$array, $combined];
    }

    public static function formatMoney($amount)
    {
        if ($amount) {
            return '$' . number_format((int) $amount);
        }

        return "";
    }

    public static function getAddress($address)
    {
        if ($address) {
            return $address->street_number . ' ' .  $address->street_name . ' ' .
                $address->street_type . ' ' . $address->suburb . ', ' . $address->state . ', '.
                $address->postcode;
        }

    }

    public static function getRoles($resource)
    {
        $busArr = array();
        $peopleArr = array();
        $people = $resource->people;
        if ($people) {
            foreach ($people as $key => $person) {
                if (!empty($person->kind)) {
                    $peopleArr[] = $person;
                }
                
            }
        }

        $businesses = $resource->businesses;
        if ($businesses) {
            foreach ($businesses as $key => $business) {
                if (!empty($business->kind)) {
                    $busArr[] = $business;
                }
                
            }
        }

        $roles = array_merge($busArr, $peopleArr);

        return $roles;
    }

    public static function getIncomeToMap()
    {
        return [
            'employment_job_status',
            'job_title',
            'gross_annual_income',
            'net_standard_pay',
            'income_period',
            'net_monthly_amount',
            'overtime_pay_monthly_net',
            'bonus_monthly_net',
            'commission_monthly_net',
            'work_allowance_net_monthly',
        ];
    }

    public static function formatLabel($field)
    {
        $str = str_replace('_', ' ', $field);
        return ucwords($str);
    }

    public static function getPrimnaryApplicant($calculation)
    {
        $calcResource = $calculation->primary_applicant_type;
        $calcPrimaryId = $calculation->primary_applicant_id;

        if ($calcResource == 'people') {
            $person = Person::find($calcPrimaryId);
            return $person->first_name . ' - ' . $person->last_name;
        } else {

            $business = Business::find($calcPrimaryId);
            return $business->business_name; // * is this business name or trading name?
        }
    }

    public static function getRoleName($resource, $id)
    {
        if ($resource == 'businesses') {
            $business = Business::find($id);
            return $business->business_legal_name;
        }else{
            $person = Person::find($id);
            return $person->first_name .' '. $person->last_name;
        }

    }

    public static function getPartNameAndKind($part)
    {
        // * $part can be a $part->child or $part->parent

        $resource = ($part->type == 'businesses') ? 'Business' : 'Person';
        $kind = Helpers::getKindName($resource, $part->kind->id);
        $name = self::getRoleName($part->type, $part->id);

        return [$kind, $name];

    }

    public static function getBusinessStructure($parts)
    {
        $busArr = $busArr = [];
        foreach ($parts as $key => $part) {

            $partKind = Helpers::getKindName('Part', $part->kind->id);

            if ($part->parent->type == 'loans') {

                list($mostParentKind, $mostParentName) = self::getPartNameAndKind($part->child);

                $parentArr[$partKind.' - '. $mostParentName] = [];
                
                $mostParentArr = [
                    'Part' => $partKind . ' - ' . $mostParentName,
                    'Resource' => $mostParentName.' - '. $mostParentKind . ' ID: ' . $part->child->id
                ];

            }
            
            if ($part->parent->type == 'businesses' || $part->parent->type == 'people') {

                list($childKind, $childName) = self::getPartNameAndKind($part->child);

                list($parentKind, $parentName) = self::getPartNameAndKind($part->parent);

                $childArr[$parentKind.' - '.$parentName]['Row'] = [
                    'Part' => $partKind . ' - ' . $parentName,
                    'Resource' => $parentName.' - '. $parentKind . ' ID: ' . $part->parent->id
                ];

                $childArr[$parentKind.' - '.$parentName]['Children'][] = 
                    [
                    'Part' => $partKind.' - '.$childName,
                    'Resource' => $childName .' - '. $childKind .' ID: '. $part->child->id
                    ];

            }

        }

        // * Add the most parent to children

        $x = 0;
        foreach ($parentArr as $key => $value) {

            if ($x == 0) {
                $busArr[$key]['Row'] = $mostParentArr;
            }

            $busArr[$key]['Children'] = [$childArr];

            $x++;
        }
        
        return $busArr;

    }

}