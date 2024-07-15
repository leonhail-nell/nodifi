<?php

namespace App\Traits;

use App\Http\Helpers\CommonHelpers;
use App\Http\Helpers\LeadRelatedDataHelpers as Helpers;
use App\Models\Application\Business;
use App\Models\Application\Person;
use Carbon\CarbonInterface;
use Illuminate\Support\Str;
use Schema;

// use Faker\Provider\Person;
trait AppPDF
{
    public static $vendor_type;

    public static $loan_kind;

    public static $config_path_windows = 'app\Nodifi\MakeFile\pdf\field';

    public static $config_path_linux = 'app/Nodifi/MakeFile/pdf/field';

    public static function getOwners($resource, $ownerType = 'All')
    {
        $busArr = [];
        $peopleArr = [];
        $people = $resource->people;

        if ($people) {
            foreach ($people as $key => $person) {
                if (! empty($person->kind)) {
                    $peopleArr[] = $person->first_name.' '.$person->last_name;
                }
            }
        }

        $businesses = $resource->businesses;
        if ($businesses) {
            foreach ($businesses as $key => $business) {
                if (! empty($business->kind)) {
                    $busArr[] = $business->business_legal_name;
                }
            }
        }

        if ($ownerType == 'All') {
            return implode(',', array_merge($busArr, $peopleArr));
        } else {
            return ($ownerType == 'Business') ? $busArr : implode(',', $peopleArr);
        }
    }

    public static function getIncomes($role, $roleName, $fields)
    {
        $incomesArr = null;

        foreach ($role->incomes as $key => $income) {
            // * always check if object has related kind

            if (! empty($income->kind)) {
                $data = [];
                foreach ($fields['Application PDF']['Incomes'] as $key => $field) {
                    $val = $income->$key;

                    switch ($key) {
                        case 'income_situation':
                            $val = $income->$key.' Income';
                            break;
                        case 'sub_kind_name':
                        case 'income_type':
                            $val = Helpers::getKindName('Income', $income->kind->id);
                            break;
                        case 'employer_address':
                        case 'business_address':
                        case 'rental_property_address':
                            $val = self::getAddress($income->address);
                            break;
                        case 'income_amount':
                            $val = $income->net_monthly_amount;
                            break;
                    }

                    if ($field['type'] == 'date') {
                        $val = self::formatDate($income->$key);
                    } elseif ($field['type'] == 'money') {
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
        $array = $livingArr = [];
        $combined = 0;

        if (empty($expenses)) {
            return;
        }

        $livingExpenseColumns = collect(Schema::getColumnListing('expenses'))
            ->filter(fn ($column) => Str::startsWith($column, 'living'))
            ->sort()
            ->values();

        $combined = $expenses->reject->isLivingExpenses()
            ->reject(fn ($expense) => empty($expense->kind))
            ->map(function ($expense) {
                $expensePaymentAmount = static::getPayment($expense->payment_amount ?: 0, $expense->payment_frequency);

                return [
                    'Type' => $expense->kind->name,
                    'Owners' => self::getOwners($expense),
                    'Amount' => self::formatMoney($expensePaymentAmount),
                    'RawAmount' => $expensePaymentAmount,
                ];
            });

        $livingExpenses = $livingExpenseColumns->map(function ($field) use ($expenses) {
            $livingExpense = $expenses->filter->isLivingExpenses()->first();

            if ($livingExpense) {
                return [
                    'Type' => str_replace('Tv', 'TV', self::formatLabel($field)),
                    'Owners' => self::getOwners($livingExpense),
                    'Amount' => self::formatMoney($livingExpense->{$field}),
                    'RawAmount' => $livingExpense->{$field},
                ];
            }
        })->filter();

        $combined = $combined->isEmpty() ? $livingExpenses : $combined->merge($livingExpenses);

        return [
            $combined->map(function ($item) {
                return collect($item)->except('RawAmount')->toArray();
            })->toArray(),
            self::formatMoney($combined->sum('RawAmount')),
        ];
    }

    public static function assets($assets): array
    {
        foreach ($assets as $asset) {
            if ($asset->kind()->exists()) {
                $liability = $asset->liabilities[0] ?? null;

                if ($asset->businesses()->exists()) {
                    $arr['Business'][] = self::mapAsetsLiabilities($asset, $liability, $asset, 'Business');
                }

                if ($asset->people()->exists()) {
                    $arr['Person'][] = self::mapAsetsLiabilities($asset, $liability, $asset, 'Person');
                }
            }
        }

        return $arr ?? [];
    }

    public static function liabilitiesWithNoAsset($liabilities): array
    {
        foreach ($liabilities as $liability) {
            if (! $liability->assets()->exists() && $liability->kind()->exists()) {
                if ($liability->businesses()->exists()) {
                    $arr['Business'][] = self::mapAsetsLiabilities(null, $liability, $liability, 'Business', 'Liability');
                }

                if ($liability->people()->exists()) {
                    $arr['Person'][] = self::mapAsetsLiabilities(null, $liability, $liability, 'Person', 'Liability');
                }
            }
        }

        return $arr ?? [];
    }

    public static function mapAsetsLiabilities($asset, $liability, $resource, $ownerType, $model = 'Asset'): array
    {
        return [
            'Id' => $resource->id ?? null,
            'Type' => Helpers::getKindName($model, $resource->kind->id ?? null),
            'Owners' => self::getOwners($resource, $ownerType),
            'Asset Value' => $asset->asset_value ?? 0,
            'Amount Owing' => $liability->amount_owing ?? 0,
            'Address' => self::getAddress($asset->address ?? null),
            'Financial Institution' => $resource->financial_institution ?: $liability->financial_institution ?? null,
            'Monthly Payment' => self::getLiabilityMonthlyPayment($liability) ?? 0,
            'Credit Limit' => $liability->credit_limit ?? 0,
            'Year Make Model' => self::getCarDetails($asset ?? null),
        ];
    }

    public static function getAssetsandLiabilities($assets, $liabilities)
    {
        $assetsArr = self::assets($assets);
        $liabilitiesArr = self::liabilitiesWithNoAsset($liabilities);

        $arr = array_merge_recursive($assetsArr, $liabilitiesArr);
        $owners = ['Person', 'Business'];

        foreach ($owners as $owner) {
            if (array_key_exists($owner, $arr)) {
                $arr['Combined Values'][$owner] = [
                    'Combined Asset Values' => self::formatMoney(array_sum(array_column($arr[$owner] ?? [], 'Asset Value'))),
                    'Combined Credit Limits' => self::formatMoney(array_sum(array_column($arr[$owner] ?? [], 'Credit Limit'))),
                    'Combined Amount Owing' => self::formatMoney(array_sum(array_column($arr[$owner] ?? [], 'Amount Owing'))),
                    'Combined Monthly Payment' => self::formatMoney(array_sum(array_column($arr[$owner] ?? [], 'Monthly Payment'))),
                ];
            }
        }

        return $arr;
    }

    public static function getCarDetails($asset)
    {
        if (blank($asset)) {
            return;
        }

        $car = $asset->year_of_manufacture.' '.$asset->make.' '.$asset->model;

        return ($car !== '  ') ? $car : null;
    }

    public static function getLiabilityMonthlyPayment($liability)
    {
        $expensesSum = 0;
        if (blank($liability)) {
            return;
        }

        if ($liability->expenses()->exists()) {
            $expenses = $liability->expenses;

            foreach ($expenses as $key => $expense) {
                $expensesArr[] = self::getPayment($expense->payment_amount, $expense->payment_frequency);
            }
        }
        $expensesSum = ! empty($expensesArr) ? array_sum($expensesArr) : 0;

        return $expensesSum;
    }

    public static function getPayment($amount, $frequency)
    {
        switch ($frequency) {
            case 'Weekly': return intval($amount * 52 / 12);
                break;
            case 'Fortnightly': return intval($amount * 26 / 12);
                break;
            case 'Annual': return intval($amount / 12);
                break;
            default: return $amount;
                break;
        }
    }

    public static function formatMoney($amount)
    {
        return (blank($amount)) ? 0 : '$'.number_format((int) $amount);
    }

    public static function formatDate($date)
    {
        if ($date instanceof CarbonInterface) {
            return $date->format('d M Y');
        }

        return $date;
    }

    public static function getAddress($address)
    {
        if (! empty($address)) {
            return $address->street_number.' '.$address->street_name.' '.
                $address->street_type.' '.$address->suburb.', '.$address->state.', '.
                $address->postcode;
        }
    }

    public static function getRoles($resource)
    {
        $busArr = [];
        $peopleArr = [];
        $people = $resource->people;
        if ($people) {
            foreach ($people as $key => $person) {
                if (! empty($person->kind) && $person->parentParts->isNotEmpty()) {
                    $peopleArr[] = $person;
                }
            }
        }

        $businesses = $resource->businesses;
        if ($businesses) {
            foreach ($businesses as $key => $business) {
                if (! empty($business->kind) && $business->parentParts->isNotEmpty()) {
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

            return $person->first_name.' '.$person->last_name;
        } else { // * business primary applicant type
            $business = $application->primaryBusiness();

            return $business->business_legal_name;
        }
    }

    /**
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException
     */
    public static function getRoleName($resource, $id): string
    {
        if ($resource == 'businesses') {
            return Business::where('id', $id)->firstOrFail()->business_legal_name;
        }

        return with(Person::where('id', $id)->firstOrFail(), function (Person $person) {
            return "{$person->first_name} {$person->last_name}";
        });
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
        [$mostParentArr, $mostParentArrKey, $mostParentName, $mostParentKind] = self::getMostParentPart($parts);

        $busArr[$mostParentArrKey]['Row'] = $mostParentArr;

        $childArr = ($mostParentKind != 'Individual') ? self::getChildrenPartHierarchy($parts, $mostParentName) : [];

        $busArr[$mostParentArrKey]['Children'] = [$childArr];

        // * Add the most parent to children

        // $x = 0;
        // foreach ($parentArr as $key => $value) {
        //     // echo $key; echo "<br>";
        //     if ($x == 0) {
        //         $busArr[$key]['Row'] = $mostParentArr;
        //     }

        //     $busArr[$key]['Children'] = [$childArr];

        //     $x++;
        // }

        return $busArr;
    }

    public static function getMostParentPart($parts)
    {
        $mostParentPart = $parts->where('kind_id', '3-2')->first();
        $partKind = Helpers::getKindName('Part', $mostParentPart->kind->id);
        [$mostParentKind, $mostParentName] = self::getPartNameAndKind($mostParentPart->child);

        $mostParentArr = [
            'Id' => $mostParentPart->child->id,
            'Part' => $partKind.' - '.$mostParentName,
            'Resource' => $mostParentKind,
        ];

        $mostParentArrKey = $partKind.' - '.$mostParentName;

        return [$mostParentArr, $mostParentArrKey, $mostParentName, $mostParentKind];
    }

    public static function getChildrenPartHierarchy($parts, $mostParentName)
    {
        $childArr = [];

        foreach ($parts as $key => $part) {
            if (! empty($part->kind)) {
                $partKind = Helpers::getKindName('Part', $part->kind->id);

                if ($part->parent->type == 'businesses' || $part->parent->type == 'people') {
                    [$childKind, $childName] = self::getPartNameAndKind($part->child);

                    [$parentKind, $parentName] = self::getPartNameAndKind($part->parent);

                    if ($parentName == $mostParentName) {
                        $childArr[$childName]['Row'] = [
                            'Id' => $part->child->id,
                            'Part' => $partKind.' - '.$childName,
                            'Resource' => $childKind,
                        ];
                        krsort($childArr[$childName]);
                    } else {
                        $childArr[$parentName]['Children'][$partKind.' - '.$childName][] = [
                            'Row' => [
                                'Id' => $part->child->id,
                                'Part' => $partKind.' - '.$childName,
                                'Resource' => $childKind, ],
                        ];
                    }
                }
            }
        }

        return $childArr;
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
            $loan_pdf['required_loan_amount'] = self::formatMoney($loan->requested_required_loan_amount);
            $loan_pdf['requested_loan_term'] = $loan->requested_term_months.' Months';
            $loan_pdf['vendor_type'] = self::$vendor_type = $loan->sale_type;
            $loan_pdf['requested_payment_frequency'] = $loan->requested_payment_frequency;
            $loan_pdf['payment_terms'] = $loan->requested_payment_terms;
            $loan_pdf['budget_payment_amount'] = self::formatMoney($loan->budgeted_payment_amount);
            $loan_pdf['balloon'] = self::formatMoney($loan->requested_balloon);

            return self::getFormattedKeys($loan_pdf);
        }

        abort(400, 'Loan is non-existent for this application.');
    }

    public static function getPurchasesData($application)
    {
        $purchases_pdf = [];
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

            return array_map(
                fn ($purchase_pdf) => self::getFormattedKeys($purchase_pdf),
                $purchases_pdf,
            );
        }
    }

    public static function getReferencesData($application)
    {
        $references = $application->references()->get();

        if (count($references) > 0) {
            $referencesArr = [];

            foreach ($references as $reference) {
                $data = [];
                $fields = self::getFields();

                foreach ($fields['Application PDF']['References'] as $key => $field) {
                    $val = $reference->$key;

                    switch ($key) {
                        case 'reference_type':
                            $val = Helpers::getKindName('Reference', $reference->kind->id);
                            break;
                        case 'reference_address':
                            $val = self::getAddress($reference->address);
                            break;
                    }

                    if ($field['type'] == 'date') {
                        $val = self::formatDate($reference->$key);
                    } elseif ($field['type'] == 'money') {
                        $val = self::formatMoney($reference->$key);
                    }

                    $data[$field['label']] = $val;
                }

                $referencesArr[] = $data;
            }

            return $referencesArr;
        }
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
                'primary_country_of_citizenship' => 'string',
                'secondary_country_of_citizenship' => 'string',
                'visa' => 'string',
                'visa_expiry_date' => 'date',
            ],
            'Credit History' => [
                'credit_status' => 'string',
                'previous_bankrupt' => 'string',
                'bankruptcy_status' => 'string',
                'bankruptcy_declared_date' => 'date',
                'bankruptcy_discharged_date' => 'date',
            ],
        ];
    }

    public static function getRoleData($role, $roleName, $application, $loanType)
    {
        $dataArr = null;

        // * always check if object has related kind

        if (! empty($role->kind)) {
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
                $data = [];

                foreach ($fields['Application PDF']['Business Details'] as $key => $field) {
                    $val = $role->$key;

                    switch ($key) {
                        case 'role_type':
                            $kind_id = $role->kind()->first()->id;
                            $className = get_class($role);
                            $baseClass = class_basename($className);
                            $role_kind = Helpers::getKindName($baseClass, $kind_id);
                            $val = $role_kind;
                            break;
                        case 'business_address':
                            $val = self::getAddress($role->address);
                            break;
                    }

                    if ($field['type'] == 'date') {
                        $val = self::formatDate($role->$key);
                    } elseif ($field['type'] == 'money') {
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
                ->orderBy('start_date', 'desc')->get();

            foreach ($occupancies as $occupancy) {
                $address = $occupancy->address()->first();

                $addressArr[] =
                [
                    'Full Address' => self::getAddress($address),
                    'Residential Type' => $occupancy->residential_situation,
                    'Start' => self::formatDate($occupancy->start_date),
                    'End' => $occupancy->occupancy_situation === 'Current' ? 'Current' : self::formatDate($occupancy->end_date),
                ];
            }
        } else { // * is business
            $addresses = $role->addresses()
                ->orderBy('created_at', 'desc')->get();

            foreach ($addresses as $address) {
                $addressArr[] =
                [
                    'Full Address' => self::getAddress($address),
                    'Residential Type' => null,
                    'Start' => null,
                    'End' => null,
                ];
            }
        }

        return $addressArr;
    }

    public static function getFormattedKeys($data)
    {
        if (! is_array($data)) {
            $data = $data->toArray();
        }

        foreach ($data as $key => $value) {
            $newKey = ucwords(str_replace('_', ' ', $key));
            $data[$newKey] = $data[$key];
            unset($data[$key]);
        }

        return $data;
    }

    public static function getFields()
    {
        $path = CommonHelpers::isWindows() ? self::$config_path_windows.'\fields.php' : self::$config_path_linux.'/fields.php';
        $basePath = base_path($path);

        return include $basePath;
    }

    public static function sanitizeEmptyString($data): array
    {
        array_walk_recursive($data, function (&$item, $key) {
            $item = blank($item) ? 0 : $item;
        });

        return $data;
    }
}
