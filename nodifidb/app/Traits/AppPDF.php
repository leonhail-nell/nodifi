<?php

namespace App\Traits;

use App\Http\Helpers\LeadRelatedDataHelpers as Helpers;
use Illuminate\Support\Facades\Log;
use Schema;
use App\Models\Application\Person;
use App\Models\Application\Business;
use Illuminate\Support\Str;
use App\Http\Helpers\Tests\CommonHelpers;

// use Faker\Provider\Person;
trait AppPDF
{
    public static $vendor_type;
    public static $loan_kind;

    public static $config_path_windows   = 'app\Nodifi\MakeFile\pdf\field';
    public static $config_path_linux     = 'app/Nodifi/MakeFile/pdf/field';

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
                    $busArr[] = $business->business_legal_name;
                }
            }
        }

        $ownersArr = array_merge($busArr, $peopleArr);

        $owners = implode(",", $ownersArr);

        return $owners;
    }

    public static function getIncomes($role, $roleName, $fields)
    {
        $incomesArr = null;

        foreach ($role->incomes as $key => $income)
        {
            // * always check if object has related kind

            if (!empty($income->kind))
            {
                foreach ($fields['Application PDF']['Incomes'] as $key => $field) {
                    $val = $income->$key;

                    switch ($key) {
                        case 'income_situation' :
                            $val = $income->$key.' Income';
                        break;
                        case 'sub_kind_name' :
                        case 'income_type' :
                            $val = Helpers::getKindName('Income', $income->kind->id);
                        break;
                        case 'employer_address' :
                        case 'business_address' :
                        case 'rental_property_address' :
                            $val = self::getAddress($income->address);
                        break;
                        case 'income_amount' :
                            $val = $income->net_monthly_amount;
                        break;
                    }

                    if ($field['type'] == 'date') {
                        $val = self::formatDate($income->$key);
                    } else if ($field['type'] == 'money') {
                        $val = self::formatMoney($income->$key);
                    }

                    $data['Role Name'] = $roleName;

                    $data[$field['label']] = $val;
                }

                $incomesArr[] = $data;
            }
        }

        return $incomesArr;

    }

    public static function getExpenses($expenses)
    {
        $array = $livingArr = array();
        $combined = 0;

        if (empty($expenses))
            return null;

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
                            'Type' => $field === 'living_tv_and_communications' ? str_replace('Tv', 'TV', self::formatLabel($field)) : self::formatLabel($field),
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

        // if (!empty($livingArr)) {
        //     $array += $livingArr;
        // }
        $mergeArr = array_merge($array, $livingArr);

        return [$mergeArr, self::formatMoney($combined)];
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
                            $link =  $lkr->id;
                        }
                        break;
                    case 'liabilities':
                        if (
                            $r->kind->id == $lkr->kind->id &&
                            $r->amount_financed == $lkr->amount_financed &&
                            $r->amount_owing == $lkr->amount_owing
                        ) {
                            $link =  $lkr->id;
                        }
                        break;

                    default:
                        Log::debug('No Related Resource Defined');
                        break;
                }
            }
        }

        return $link;

    }

    public static function getAssetLiabilities($resource, $className, $relatedResource, $linkResource)
    {
        $personCreditLimit = $businessCreditLimit = $personAmountOwing = $businessAmountOwing = $personMonthlyPayment = $businessMonthlyPayment = $personAssetValue = $businessAssetValue = 0;
        $combined = $array = [];

        foreach ($resource as $key => $res)
        {
            // * make sure it has related kind, else don't include

            if (!empty($res->kind)) {

                $kind = Helpers::getKindName($className, $res->kind->id);

                $owners = self::getOwners($res);

                $link = self::getLinkResource($linkResource, $relatedResource, $res);

                if ($res->businesses()->exists()) {
                    switch ($className) {
                        case 'Asset':
                            $relAddress = $res->address;
                            $array['Business'][] = [
                                'Id' => $res->id,
                                'Type' => $kind,
                                'Link' => $link == null ? '' : "L:" . $link,
                                'Amount' => self::formatMoney($res->asset_value),
                                'Address' => self::getAddress($relAddress) ?? ""
                            ];
                            $combined['Business'] = self::formatMoney($businessAssetValue += $res->asset_value);
                            break;

                        case 'Liability':
                            $array['Business'][] = [
                                'Id' => $res->id,
                                'Type' => $kind,
                                'Link' => $link == null ? '' : "A:" . $link,
                                'Amount' => self::formatMoney($res->amount_owing),
                                'Credit Limit' => self::formatMoney($res->credit_limit),
                                'Monthly Payment' => self::formatMoney(self::getLiabilityMonthlyPayment($res)),
                            ];

                            $combined['Business'] = [
                                'Combined Credit Limits' => self::formatMoney($businessCreditLimit += $res->credit_limit),
                                'Combined Amount Owing' => self::formatMoney($businessAmountOwing += $res->amount_owing),
                                'Combined Monthly Payment' => self::formatMoney($businessMonthlyPayment += self::getLiabilityMonthlyPayment($res))
                            ];
                            break;
                        default:
                            # code...
                            break;
                    }
                } else {
                    switch ($className) {
                        case 'Asset':
                            $relAddress = $res->address;
                            $array['Person'][] = [
                                'Id' => $res->id,
                                'Type' => $kind,
                                'Owners' => $owners,
                                'Link' => $link == null ? '' : "L:" . $link,
                                'Amount' => self::formatMoney($res->asset_value),
                                'Address' => self::getAddress($relAddress) ?? ""
                            ];
                            $combined['Person'] = self::formatMoney($personAssetValue += $res->asset_value);
                            break;

                        case 'Liability':
                            $array['Person'][] = [
                                'Id' => $res->id,
                                'Type' => $kind,
                                'Owners' => $owners,
                                'Link' => $link == null ? '' : "A:" . $link,
                                'Amount' => self::formatMoney($res->amount_owing),
                                'Credit Limit' => self::formatMoney($res->credit_limit),
                                'Monthly Payment' => self::formatMoney(self::getLiabilityMonthlyPayment($res)),
                            ];

                            $combined['Person'] = [
                                'Combined Credit Limits' => self::formatMoney($personCreditLimit += $res->credit_limit),
                                'Combined Amount Owing' => self::formatMoney($personAmountOwing += $res->amount_owing),
                                'Combined Monthly Payment' => self::formatMoney($personMonthlyPayment += self::getLiabilityMonthlyPayment($res))
                            ];
                            break;
                        default:
                            # code...
                            break;
                    }
                }
                $owners = "";

            }

        }

        return [$array, $combined];
    }

    public static function getLiabilityMonthlyPayment($liability)
    {
        $expensesSum = 0;
        $expenses = $liability->expenses;

        if (!empty($expenses)) {
            
            $expenses = $liability->expenses;

            foreach ($expenses as $key => $expense) {
                
                $expensesArr[] = self::getPayment($expense->payment_amount, $expense->payment_frequency);

            }

        }
        $expensesSum = !empty($expensesArr) ? array_sum($expensesArr) : 0;

        return  $expensesSum;

        // if ($liability->doesntHave('expenses')) {
        //     return $liability->amount_financed;
        // } else {
        //     $expense = $liability->expenses()->get()->first();

        //     return self::getPayment($expense->payment_amount, $expense->payment_frequency);
        // }
    }

    public static function getPayment($amount, $frequency)
    {
        switch ($frequency) {
            case 'Weekly' : return intval($amount * 52 / 12);
            break;
            case 'Fortnightly' : return intval($amount * 26 / 12);
            break;
            case 'Annual' : return intval($amount / 12);
            break;
            default : return $amount;
            break;
        }
    }

    public static function formatMoney($amount)
    {
        if ($amount) {
            return '$' . number_format((int) $amount);
        }

        return null;
    }

    public static function formatDate($date)
    {
        if($date!=null)
            return $date->format('d M Y');
        else
            return $date;
    }

    public static function getAddress($address)
    {
        if (!empty($address)) {
            return $address->street_number . ' ' .  $address->street_name . ' ' .
                $address->street_type . ' ' . $address->suburb . ', ' . $address->state . ', '.
                $address->postcode;
        }
        return null;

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

    public static function formatLabel($field)
    {
        $str = str_replace('_', ' ', $field);
        return ucwords($str);
    }

    public static function getPrimaryApplicant($application)
    {
        $primary_applicant_type = $application->primaryApplicantType();

        if ($primary_applicant_type === 'people') {
            $person = $application->primaryApplicant();
            return $person->first_name . ' ' . $person->last_name;
        } else { // * business primary applicant type
            $business = $application->primaryBusiness();
            return $business->business_legal_name;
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
        $childArr = $parentArr = [];
        $busArr = null;

        foreach ($parts as $key => $part) {

            if (!empty($part->kind)) {

                $partKind = Helpers::getKindName('Part', $part->kind->id);

                if ($part->parent->type == 'loans') {

                    list($mostParentKind, $mostParentName) = self::getPartNameAndKind($part->child);

                    $parentArr[$partKind.' - '. $mostParentName] = [];

                    $mostParentArr = [
                        'Part' => $partKind . ' - ' . $mostParentName,
                        'Resource' => $mostParentKind
                    ];

                }

                if ($part->parent->type == 'businesses' || $part->parent->type == 'people') {

                    list($childKind, $childName) = self::getPartNameAndKind($part->child);

                    list($parentKind, $parentName) = self::getPartNameAndKind($part->parent);

                        if ($parentName == $mostParentName) {

                            $childArr[$childName] = [
                                'Row' => [
                                    'Ids' => $part->child->id,
                                    'Part' => $partKind . ' - ' . $childName,
                                    'Resource' => $childKind
                                ]
                            ];

                        }else{

                            $childArr[$parentName]['Row'] = [
                                    'Part' => $partKind . ' - ' . $parentName,
                                    'Resource' => $childKind
                            ];


                            $childArr[$parentName]['Children'][$partKind . ' - ' . $childName][] = [
                                'Row' => [
                                    'Id' => $part->child->id,
                                    'Part' => $partKind . ' - ' . $childName,
                                    'Resource' => $childKind]
                                ];

                        }
                }

            }

        }

        // * Add the most parent to children

        $x = 0;
        foreach ($parentArr as $key => $value) {
            // echo $key; echo "<br>";
            if ($x == 0) {
                $busArr[$key]['Row'] = $mostParentArr;
            }

            $busArr[$key]['Children'] = [$childArr];

            $x++;
        }

        return $busArr;

    }

    public static function getLoanData($application)
    {
        if ($application->loan()->exists()) {

            $loan = $application->loan()->first();

            // $fields = self::getFields();

            //     foreach ($fields['Application PDF']['Loan'] as $key => $field) {
            //         $val = $loan->$key;

            //         switch ($key) {
            //             case 'reference_type' :
            //                 $val = Helpers::getKindName('Reference', $loan->kind->id);
            //             break;
            //             case 'reference_address' :
            //                 $val = self::getAddress($loan->address);
            //             break;
            //         }

            //         if ($field['type'] == 'date') {
            //             $val = self::formatDate($loan->$key);
            //         } else if ($field['type'] == 'money') {
            //             $val = self::formatMoney($loan->$key);
            //         }

            //         $data[$field['label']] = $val;
            //     }

            //     $loanArr[] = $data;

            if ($loan->kind()->exists()) {
                $kind_id = $loan->kind()->first()->id;
                $className = get_class($loan);
                $baseClass = class_basename($className);
                $loan_kind = Helpers::getKindName($baseClass, $kind_id);
            } else {
                $loan_kind = null;
            }

            $loan_pdf['kind'] = self::$loan_kind = $loan_kind;
            $loan_pdf['loan_type'] = $loan->loan_type;
            $loan_pdf['required_loan_amount'] = self::formatMoney($loan->lead_loan_amount);
            $loan_pdf['requested_loan_term'] = $loan->quoted_term_months.' Months';
            $loan_pdf['vendor_type'] = self::$vendor_type = $loan->sale_type;
            $loan_pdf['requested_payment_frequency'] = $loan->requested_payment_frequency;
            $loan_pdf['payment_terms'] = $loan->quoted_payment_terms;
            $loan_pdf['budget_payment_amount'] = self::formatMoney($loan->budgeted_payment_amount);
            $loan_pdf['balloon'] = self::formatMoney($loan->quoted_balloon);

            return self::getFormattedKeys($loan_pdf);
        }

        abort(400, "Loan is non-existent for this application.");
    }

    public static function getPurchasesData($application)
    {
        $purchases = $application->purchases()->get();

        if (count($purchases) > 0) {

            foreach ($purchases as $purchase) {

                if ($purchase->kind()->exists()) {
                    $kind_id = $purchase->kind()->first()->id;
                    $className = get_class($purchase);
                    $baseClass = class_basename($className);
                    $purchase_kind = Helpers::getKindName($baseClass, $kind_id);
                } else {
                    $purchase_kind = null;
                }

                $purchases_pdf[] = [
                    'purchase_type' => $purchase_kind,
                    'condition' => $purchase->condition,
                    'year' => $purchase->year_of_manufacture,
                    'make' => $purchase->make,
                    'model' => $purchase->model,
                    'variant' => $purchase->variant,
                    'nvic' => $purchase->nvic,
                    'purchase_price' => self::formatMoney($purchase->purchase_price),
                    'cash_deposit' => self::formatMoney($purchase->cash_deposit),
                    'trade_value' => self::formatMoney($purchase->trade_value),
                    'trade_description' => $purchase->trade_in_description,
                    'payout_value' => self::formatMoney($purchase->payout_amount),
                    'payout_to' => $purchase->payout_to,
                    'vendor_details' => self::$vendor_type.' - '.$purchase->vendor_name,
                    'vendor_address' => null, // to be advised
                    'vendor_phone' => $purchase->vendor_phone,

                    // * add'l fields. will comment out for now
                    // $purchase_pdf['trade_in_amount'] = $purchase->trade_in_amount;
                    // $purchase_pdf['amount_required_sum'] = $purchase->required_loan_amount;
                    // $purchase_pdf['vendor_found'] = $purchase->vendor_known;
                ];
            }

            foreach ($purchases_pdf as $purchase_pdf) {
                $purchase_pdfs[] = self::getFormattedKeys($purchase_pdf);
            }

            return $purchase_pdfs;
        }

        return null;
    }

    public static function getReferencesData($application)
    {
        $references = $application->references()->get();

        if (count($references) > 0) {
            foreach ($references as $reference) {

                $fields = self::getFields();

                foreach ($fields['Application PDF']['References'] as $key => $field) {
                    $val = $reference->$key;

                    switch ($key) {
                        case 'reference_type' :
                            $val = Helpers::getKindName('Reference', $reference->kind->id);
                        break;
                        case 'reference_address' :
                            $val = self::getAddress($reference->address);
                        break;
                    }

                    if ($field['type'] == 'date') {
                        $val = self::formatDate($reference->$key);
                    } else if ($field['type'] == 'money') {
                        $val = self::formatMoney($reference->$key);
                    }

                    $data[$field['label']] = $val;
                }

                $referencesArr[] = $data;
            }

            return $referencesArr;
        }

        return null;
    }

    public static function getRoleDetailedInfoToMap()
    {
        return [

            'Personal' => [
                'first_name' => 'string',
                'middle_name' => 'string',
                'last_name' => 'string',
                'date_of_birth' => 'date',
                'mobile_phone' => 'string',
                'other_phone' => 'string',
                'email' => 'string',
                'gender' => 'string',
                'marital_status' => 'string',
                'number_of_dependants' => 'string',
                'age_of_dependants' => 'string',
            ],
            'Identification' => [
                'drivers_licence_state' => 'string',
                'drivers_licence_number' => 'string',
                'drivers_licence_card_number' => 'string',
                'drivers_licence_expiry' => 'date',
                'medicare_number' => 'string',
                'primary_country_of_citizenship'=> 'string',
                'secondary_country_of_citizenship' => 'string',
                'visa' => 'string',
                'visa_expiry_date' => 'date',
                'visa_expiry_date'=> 'date',
            ],
            'Credit History' => [
                'credit_status'=> 'string',
                'previous_bankrupt' => 'string',
                'bankruptcy_status' => 'string',
                'bankruptcy_declared_date' => 'date',
                'bankruptcy_discharged_date' => 'date',
            ]

        ];
    }


    public static function getRoleData($role, $roleName, $application, $loanType)
    {
        $dataArr = null;

        // * always check if object has related kind

        if (!empty($role->kind))
        {
            $fields = self::getFields();

            if ($role instanceof \App\Models\Application\Person) {

                $labels = array_keys($fields['Application PDF']['Detailed Information']);

                $val = null;

                foreach ($labels as $key => $lb) {

                    foreach ($fields['Application PDF']['Detailed Information'][$lb] as $key => $field) {

                        $val = $role->$key;

                        if ($field == 'date') {
                            $val = self::formatDate($role->$key);
                        }

                        if ($field == 'money') {
                            $val = self::formatMoney($role->$key);
                        }

                        $dataArr['Detailed Information'][$lb][self::formatLabel($key)] = $val;
                    }

                }

                $dataArr['Address History'] = self::getAddressHistoryOfRole($role);

                $dataArr['Incomes'] = self::getIncomes($role, $roleName, $fields);

            } else {
                // * Business model

                foreach ($fields['Application PDF']['Business Details'] as $key => $field) {

                    $val = $role->$key;

                    switch ($key) {
                        case 'role_type' :
                            $kind_id = $role->kind()->first()->id;
                            $className = get_class($role);
                            $baseClass = class_basename($className);
                            $role_kind = Helpers::getKindName($baseClass, $kind_id);
                            $val = $role_kind;
                        break;
                        case 'business_address' :
                            $val = self::getAddress($role->address);
                        break;
                    }

                    if ($field['type'] == 'date') {
                        $val = self::formatDate($role->$key);
                    } else if ($field['type'] == 'money') {
                        $val = self::formatMoney($role->$key);
                    }

                    $data[$field['label']] = $val;
                }

                $dataArr['Business Details'] = $data;


                $dataArr['Address History'] = self::getAddressHistoryOfRole($role);

                $dataArr['Incomes'] = self::getIncomes($role, $roleName, $fields);
            }
        }

        return $dataArr;

    }

    public static function getAddressHistoryOfRole($role)
    {
        $addressArr = null;

        if ($role instanceof \App\Models\Application\Person) {
            $occupancies = $role->occupancies()
                                ->orderBy('start_date','desc')->get();

            foreach ($occupancies as $occupancy) {

                $address = $occupancy->address()->first();

                $addressArr[] =
                [
                    'Full Address' => self::getAddress($address),
                    'Residential Type' => $occupancy->residential_situation,
                    'Start' => self::formatDate($occupancy->start_date),
                    'End' => $occupancy->occupancy_situation === 'Current' ? 'Current' : self::formatDate($occupancy->end_date)
                ];
            }
        } else { // * is business
            $addresses = $role->addresses()
                                ->orderBy('created_at','desc')->get();

            foreach ($addresses as $address) {

                $addressArr[] =
                [
                    'Full Address' => self::getAddress($address),
                    'Residential Type' => null,
                    'Start' => null,
                    'End' => null
                ];

            }
        }

        return $addressArr;
    }

    public static function getFormattedKeys($data)
    {
        if (!is_array($data)) {
            $data = $data->toArray();
        }

        foreach ($data as $key => $value) {
            $newKey = ucwords(str_replace("_", " ", $key));
            $data[$newKey] = $data[$key];
            unset($data[$key]);
        }

        return $data;
    }

    public static function getFields()
    {
        $path = CommonHelpers::isWindows() ? self::$config_path_windows . '\fields.php' : self::$config_path_linux . '/fields.php';
        $basePath = base_path($path);
        return include($basePath);

    }
}