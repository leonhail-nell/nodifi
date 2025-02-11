<?php

namespace App\Http\Helpers\Nodifi\Api;

use App\Http\Helpers\DataHelpers;
use App\Models\Application\Kind;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Str;

class ProxyHelpers
{
    public static function standardPayload($payloadData, $isRequest = true, $apiRoute = null)
    {
        if ($isRequest) {
            $inputs = [];

            switch ($payloadData['type']) {
                case 'quotes':
                case 'app-quotes':

                    $dropdown = config('mapColumns.dropdown');
                    $numericFields = config('numericFields');

                    foreach ($payloadData['attributes'] as $k => $v) {
                        $k = str_replace('-', '_', $k);

                        if (array_key_exists($k, $dropdown)) {
                            if (array_key_exists($v, $dropdown[$k])) {
                                $v = $dropdown[$k][$v];
                            } else {
                                $v = $v;
                            }
                        }

                        if (in_array($k, $numericFields)) {
                            $v = DataHelpers::setZeroIfNull($v);
                        }

                        $inputs[$k] = $v;
                    }

                    $inputs['customer_discount_rate'] = isset($inputs['customer_discount_rate']) ? DataHelpers::setZeroIfNull($inputs['customer_discount_rate']) : 0;
                    $inputs['vehicle_year'] = isset($inputs['vehicle_year']) ? $inputs['vehicle_year'] : 0;

                    if (isset($inputs['abn_registered_term'])) {
                        if (! is_numeric($inputs['abn_registered_term']) && $inputs['abn_registered_term'] != null) {
                            $inputs['abn_registered_term'] = (float) (self::diff_in_days_from_now($inputs['abn_registered_term'])) / 365;
                        }
                    }

                    if (isset($inputs['gst_registered_term'])) {
                        if (! is_numeric($inputs['gst_registered_term']) && $inputs['gst_registered_term'] != null) {
                            $inputs['gst_registered_term'] = (float) (self::diff_in_days_from_now($inputs['gst_registered_term'])) / 365;
                        }
                    } else {
                        $inputs['gst_registered_term'] = (data_get($inputs, 'gst_registered_term') == 'Yes') ? null : 0;
                    }

                    $inputs['use_defaults'] = 'No';
                    $inputs['property_owner'] = $inputs['property_owner'] ?? 'No';
                    $inputs['electric_vehicle'] = $inputs['electric_vehicle'] ?? 'No';

                    return $inputs;

                    break;

                case 'glasses-guides':

                    $config = config('mapColumns.glassesGuides');
                    $endPoint = $payloadData['attributes']['input']['end-point'];

                    $inputs = [
                        'endPoint' => $endPoint,
                        'params' => self::sanitizeGGInputKeys($payloadData['attributes']['input']['params'], $config, $endPoint),
                    ];

                    return $inputs;

                    break;

                case 'abn-lookups':

                    $endPoint = $payloadData['attributes']['input']['end-point'];

                    if ($endPoint == 'searchRandom') {
                        $params = $payloadData['attributes']['input']['params'];
                        $search = $payloadData['attributes']['input']['search'];
                        $newKey = null;

                        foreach ($params as $key => $value) {
                            if (strpos($key, '-') !== false) {
                                $newKey = str_replace('-', '_', $key);
                                unset($params[$key]);
                            } else {
                                $newKey = $key;
                            }

                            $params[$newKey] = $value;
                        }

                        $inputs = [
                            'endPoint' => $endPoint,
                            'params' => $params,
                            'search' => $search,
                        ];
                    } else {
                        $inputs = [
                            'endPoint' => $endPoint,
                            'abn' => $payloadData['attributes']['input']['abn'],
                        ];
                    }

                    return $inputs;

                    break;

                case 'salesforce-account-provision':

                    $payload = $payloadData['attributes']['input'];

                    $inputs = DataHelpers::sanitizeKeys($payload, 'camel');
                    $creditAuthorityType = Arr::get($inputs, 'business.creditAuthorityType');

                    if (stristr($creditAuthorityType, 'icense') !== false) {
                        Arr::set($inputs, 'business.creditAuthorityType', str_replace('icense', 'icence', $creditAuthorityType));
                    }

                    Arr::set($inputs, 'business.legalBusinessName', Str::limit(Arr::get($inputs, 'business.legalBusinessName'), 80, ''));
                    Arr::set($inputs, 'business.partnerName', Str::limit(Arr::get($inputs, 'business.partnerName'), 80, ''));

                    return $inputs;

                    break;

                default:
                    return;

                    break;
            }
        } else {
            switch ($apiRoute) {
                case 'glasses-guides':
                case 'abn-lookups':
                    return [
                        'data' => [
                            'type' => $apiRoute,
                            'attributes' => [
                                'output' => DataHelpers::sanitizeKeys($payloadData),
                            ],
                        ],
                    ];

                    break;

                default:
                    // quotes

                    $attributes = (empty($payloadData['attributes'])) ? null : self::setComparisonRate($payloadData['attributes']);

                    return [
                        'data' => [
                            'id' => $payloadData['id'],
                            'type' => $payloadData['type'],
                            'attributes' => [
                                'output' => DataHelpers::sanitizeKeys($attributes),
                            ],
                        ],
                    ];

                    break;
            }
        }
    }

    public static function sanitizeGGInputKeys($array, $config, $endPoint)
    {
        $keys = [];

        foreach ($array as $key => $value) {
            $newKey = (isset($config[$endPoint][$key])) ? $config[$endPoint][$key] : $key;
            $keys[$newKey] = $value;
        }

        return $keys;
    }

    public static function isNotExclude($column)
    {
        $exclude = [
            'id',
            'user_id',
            'active',
            'created_at',
            'updated_at',
            'owner',
            'name',
            'quote',
            'description',
            'guid',
            'quote_type',
            'product_type',
            'template',
        ];

        return ! in_array($column, $exclude);
    }

    public static function getFieldValue($field, $resource, $callFunction, $application_type, $is_unbounce = false)
    {
        $value = '';
        $employment_type = '';

        if ($callFunction) {
            switch ($callFunction) {
                case 'getClientAge':
                    $value = self::{$callFunction}($resource->$field);

                    break;

                case 'getKindName':
                    $value = self::{$callFunction}($resource, $field);

                    break;

                case 'getCurrentIncome':
                case 'getCurrentOccupancy':
                    if ($field == 'employment_job_status') {
                        if (strpos($application_type, 'Consumer') !== false) {
                            $employment_type = self::{$callFunction}($resource)->$field;
                        } else {
                            $employment_type = self::getEmploymentTypeMapping($application_type);
                        }

                        $value = $employment_type;
                    } else {
                        $value = self::{$callFunction}($resource)->$field;
                    }

                    break;

                case 'getAbnRegisteredTerm':
                case 'getGstRegisteredTerm':
                    $income = self::getCurrentIncome($resource);
                    $business = $income->businesses()->first();
                    $value = self::{$callFunction}($income, $business);

                    break;

                    // # updated logic to set previous residential(occupancy)/employment to 0 when current >= 36 months
                case 'getTimeInEmploymentMonths':
                case 'getTimeInPreviousEmploymentMonths':
                case 'getHowLongWasTheGapWeeks':
                    if (self::getTimeInEmploymentMonths($resource) >= 36) {
                        $value = 0;
                    } else {
                        $value = self::{$callFunction}($resource);
                    }

                    break;

                case 'getTermPreviousResidential':
                    if (self::getTermCurrentResidential($resource) >= 36) {
                        $value = 0;
                    } else {
                        $value = self::{$callFunction}($resource);
                    }

                    break;

                default:
                    $value = self::{$callFunction}($resource);

                    break;
            }
        } else {
            $value = $resource->{$field};

            switch ($field) {
                case 'date_of_birth':
                    $value = $value ? $value->format('Y-m-d') : $value;

                    break;

                case 'requested_broker_fee':
                    $value = is_numeric($value) ? $value : 2500;

                    break;

                case 'requested_writing_rate':
                    $value = is_numeric($value) ? $value : 30;

                    break;

                case 'customer_discount_rate':
                    $value = is_numeric($value) ? $value : 0;

                    break;

                default:
                    $value = $value;

                    break;
            }
        }

        return $value;
    }

    public static function getSumOfPurchases($purchases)
    {
        $sum = 0;

        foreach ($purchases as $purchase) {
            $sum += $purchase->required_loan_amount;
        }

        return $sum;
    }

    public static function getEmploymentTypeMapping($application_type)
    {
        $employment_type = '';

        switch ($application_type) {
            case 'Commercial - PAYG Chattel Mortgage':
            case 'Commercial - Sole Trader':
                $employment_type = 'Self-Employed - Sole-Trader';

                break;

            default:
                $employment_type = 'Self-Employed - Company';

                break;
        }

        return $employment_type;
    }

    public static function getKindName($resource, $is_parent)
    {
        $children = Kind::find($resource->kind->id)->children()->pluck('id');

        $parentKind = Kind::find($resource->kind->parent_kind_id);
        $childKind = null;

        if ($children->isEmpty() && ($parentKind->parent_kind_id != null)) {
            $childKind = $resource->kind->name;
        }

        $parentKind = ($childKind) ? $parentKind->name : $resource->kind->name;

        return ($is_parent == 'parent') ? $parentKind : $childKind;
    }

    /**
     * Due to truncation, rather than rounding, in the underlying Carbon library
     * we must add a day to the comparison day so it is included in the total.
     *
     * @link https://carbon.nesbot.com/docs/#api-difference
     */
    public static function getClientAge($date)
    {
        return Date::parse($date)->age;
    }

    public static function getHowLongWasTheGapWeeks($incomes)
    {
        $current_income = self::getCurrentIncome($incomes);
        $previous_income = self::getLatestPreviousIncome($incomes);

        if (! empty($current_income->start_date) && ! empty($previous_income->end_date)) {
            $days = self::diff_in_days($previous_income->end_date->toDateString(), $current_income->start_date->toDateString());

            if ($days > 0) {
                return (float) $days / 7;
            } else {
                return 0;
            }
        }

        if (! empty($previous_income->estimated_gap_before_in_weeks)) {
            return $previous_income->estimated_gap_before_in_weeks;
        } else {
            return;
        }
    }

    public static function getCurrentIncome($incomes)
    {
        $current_income = $incomes->where('income_situation', 'Current')->first();

        if (! empty($current_income)) {
            return $current_income;
        }
    }

    public static function getCurrentOccupancy($occupancies)
    {
        $current_occupancy = $occupancies->where('occupancy_situation', 'Current')->first();

        if (! empty($current_occupancy)) {
            return $current_occupancy;
        }
    }

    public static function getLatestPreviousIncome($incomes)
    {
        $latest_previous_income = $incomes->where('income_situation', 'Previous')->sortByDesc(function ($obj) {})->first();

        if (! empty($latest_previous_income)) {
            return $latest_previous_income;
        }
    }

    public static function getTimeInPreviousEmploymentMonths($incomes)  // get the time in previous employment month  (round one month to 30 days, return a float value)
    {
        $previous_income = self::getLatestPreviousIncome($incomes);

        if (! empty($previous_income->start_date) && ! empty($previous_income->end_date)) {
            $days = self::diff_in_days($previous_income->start_date->toDateString(), $previous_income->end_date->toDateString());

            return (float) $days / 30;  // round one month to 30 days;
        }

        return data_get($previous_income, 'estimated_term_in_months', 0);
    }

    public static function diff_in_days($start_date, $end_date)
    {
        $start_date = str_replace('/', '-', $start_date);
        $end_date = str_replace('/', '-', $end_date);
        $end_date = strtotime($end_date);
        $start_date = strtotime($start_date);
        $datediff = $end_date - $start_date;
        $days = floor($datediff / (60 * 60 * 24));

        return $days;
    }

    public static function diff_in_days_from_now($start_date)
    {
        $now = date('d/m/Y');

        return self::diff_in_days($start_date, $now);
    }

    public static function getGstRegisteredTerm($income, $business) // term in year
    {
        if (! empty($business->date_registered_gst)) {
            return (float) (self::diff_in_days_from_now($business->date_registered_gst)) / 365;
        }

        if (! empty($income->self_employed_date_registered_gst)) {
            return (float) (self::diff_in_days_from_now($income->self_employed_date_registered_gst)) / 365;
        }

        return 0;
    }

    public static function getAbnRegisteredTerm($income, $business)  // term in year
    {
        if (! empty($business->date_registered_abn)) {
            return (float) (self::diff_in_days_from_now($business->date_registered_abn)) / 365;
        }

        if (! empty($income->self_employed_date_registered_abn)) {
            return (float) (self::diff_in_days_from_now($income->self_employed_date_registered_abn)) / 365;
        }

        return 0;
    }

    public static function getTimeInEmploymentMonths($income)  // get the time in current employment month (round one month to 30 days, return a float value)
    {
        $current_income = self::getCurrentIncome($income);
        $months = 0;

        if (! empty($current_income->start_date)) {
            $now = Date::now();
            $days = self::diff_in_days($current_income->start_date, $now);

            return (float) $days / 30;  // round one month to 30 days;
        }

        if (! empty($current_income->estimated_term_in_months)) {
            return $current_income->estimated_term_in_months;
        } else {
            return 0;
        }
    }

    public static function getLoanProduct($loans)
    {
        if ($loans->kind->name == 'Individual' && $loans->personal_loan_reason != null) {
            return 'Consumer Unsecured';
        } elseif ($loans->kind->name == 'Individual') {
            return 'Consumer Asset';
        } else {
            return 'Commercial Asset';
        }
    }

    public static function getTermCurrentResidential($occupancy)
    {
        $occupancies = self::getCurrentOccupancy($occupancy);

        if (! empty($occupancies->estimated_term_in_months)) {
            return $occupancies->estimated_term_in_months;
        }

        $start_date = Date::parse($occupancies->start_date);
        $now = Date::now();

        $diff = $start_date->diffInMonths($now, absolute: true);

        return (int) $diff;
    }

    public static function getTermPreviousResidential($occupancy)
    {
        $occupancies = $occupancy->where('occupancy_situation', 'Previous')->toArray();

        if (! empty($occupancies->estimated_term_in_months)) {
            return $occupancies->estimated_term_in_months;
        }

        if (! empty($occupancies)) {
            $date_diff = [];

            foreach ($occupancies as $key => $value) {
                if (! empty($value['estimated_term_in_months'])) {
                    $date_diff[] = $value['estimated_term_in_months'];
                } else {
                    $start_date = Date::parse($value['start_date']);
                    $end_date = Date::parse($value['end_date']);

                    $diff = (int) $start_date->diffInMonths($end_date, absolute: true);

                    $date_diff[] = $diff;
                }
            }

            return array_sum($date_diff);
        }

        return 0;
    }

    public static function getRequiredFields($service)
    {
        $fields = config('requiredFields.'.$service);
        $rules = [];

        foreach ($fields as $fieldName => $field) {
            $rules[$fieldName] = $field['rules'];
        }

        return $rules;
    }

    public static function setComparisonRate($attributes)
    {
        foreach ($attributes['lenders'] as $lender => $result) {
            $attributes['lenders'][$lender]['actual_payment']['Comparison Rate'] = self::getComparisonRate('actual', $result);
            $attributes['lenders'][$lender]['base_rate_payment']['Comparison Rate'] = self::getComparisonRate('base_rate', $result);
            $attributes['lenders'][$lender]['max_rate_payment']['Comparison Rate'] = self::getComparisonRate('max_rate', $result);
        }

        return $attributes;
    }

    public static function getComparisonRate($type, $lender)
    {
        $data = $lender[$type.'_payment'];

        $term_in_months = $data['Term in Months'];
        $monthly_payment = $data['Monthly Payment'];
        $amount_finance = $data['NAF'];
        $balloon = empty($data['Balloon']) ? 0 : $data['Balloon'];

        return round(self::RATE($term_in_months, $monthly_payment, $amount_finance, $balloon) * 12 * 100, 2);
    }

    /**
     * Excel's RATE Function.
     */
    public static function RATE($nper, $pmt, $pv, $fv = 0.0, $type = 0, $guess = 0.01)
    {
        $financial_max_iterations = 128;
        $financial_precision = 1.0e-08;

        $f = 0;
        $pv = -$pv;

        $rate = $guess;

        if (abs($rate) < $financial_precision) {
            $y = $pv * (1 + $nper * $rate) + $pmt * (1 + $rate * $type) * $nper + $fv;
        } else {
            $f = exp($nper * log(1 + $rate));
            $y = $pv * $f + $pmt * (1 / $rate + $type) * ($f - 1) + $fv;
        }
        $y0 = $pv + $pmt * $nper + $fv;
        $y1 = $pv * $f + $pmt * (1 / $rate + $type) * ($f - 1) + $fv;

        // find root by secant method
        $i = $x0 = 0.0;
        $x1 = $rate;

        while ((abs($y0 - $y1) > $financial_precision) && ($i < $financial_max_iterations)) {
            $rate = ($y1 * $x0 - $y0 * $x1) / ($y1 - $y0);
            $x0 = $x1;
            $x1 = $rate;

            if (abs($rate) < $financial_precision) {
                $y = $pv * (1 + $nper * $rate) + $pmt * (1 + $rate * $type) * $nper + $fv;
            } else {
                $f = exp($nper * log(1 + $rate));
                $y = $pv * $f + $pmt * (1 / $rate + $type) * ($f - 1) + $fv;
            }

            $y0 = $y1;
            $y1 = $y;
            $i++;
        }

        return $rate;
    }

    public static function getBusinessPartablePeople($application)
    {
        $directorPartnerPeople = $application->parts()->where('child_partable_type', 'people')
            ->whereIn('kind_id', ['3-4', '3-7'])
            ->whereNotNull('child_partable_id')
            ->first();

        if (empty($directorPartnerPeople)) {
            $trusteePeople = $application->parts()->where('child_partable_type', 'people')
                ->whereIn('kind_id', ['3-13'])
                ->whereNotNull('child_partable_id')
                ->first();

            return $trusteePeople;
        }

        return $directorPartnerPeople;
    }

    public static function setPropertyOwner($assets)
    {
        foreach ($assets as $key => $asset) {
            if (! empty($asset->kind)) {
                if (in_array($asset->kind->id, ['10-14', '10-13', '10-16', '10-15'])) {
                    return 'Yes';
                }
            }
        }

        return 'No';
    }

    public static function setAssetBroker($application)
    {
        if (! is_null($owner = $application->owner()->first())) {
            return $owner->userSetting->asset_broker ? 'Yes' : 'No';
        }

        return 'Yes';
    }

    public static function setCustomerDiscountRate($loan): float
    {
        if (! is_null($owner = $loan->application->owner()->first())) {
            return (float) ($owner->userSetting->locked_discount ?: $loan->customer_discount_rate);
        }

        return (float) $loan->customer_discount_rate;
    }
}
