<?php

namespace App\Traits;

use App\Http\Helpers\LeadRelatedDataHelpers as Helpers;
use Illuminate\Support\Facades\Log;
use Schema;


trait AppPDF
{

    public static function getExpenses($expenses)
    {
        $array = array();

        foreach ($expenses as $key => $expense) {

            $people = $expense->people;
            foreach ($people as $key => $person) {
                $ownersArr[] = $person->first_name . ' ' . $person->last_name;
            }

            $owners = implode(";", $ownersArr);

            $kind = Helpers::getKindName('Expense', $expense->kind->id);

            if ($kind == 'Living Expenses') {

                $columns = Schema::getColumnListing('expenses');

                foreach ($columns as $key => $col) {
                    if (str_contains($col, 'living')) {
                        $living[] = $col;
                    }
                }

                foreach ($living as $key => $field) {

                    $str = str_replace('_', ' ', $field);
                    $type = ucwords($str);

                    $livingArr[] = [

                        'type' => $type,
                        'owners' => $owners,
                        'amount' => self::formatMoney($expense->$field)
                    ];
                }

            }else{

                $array[] = [

                    'type' => $kind,
                    'owners' => $owners,
                    'amount' => self::formatMoney($expense->payment_amount),

                ];

            }

            unset($ownersArr);
        }

        if ($livingArr) {
            $array += $livingArr;
        }

        return $array;
    }

    public static function getAssetLiabilities($resource, $className, $relatedResource, $linkResource)
    {
        $creditLimit = $amountOwing = $monthlyPayment = 0;
        $combined = [];
        foreach ($resource as $key => $res) {

            $people = $res->people;
            foreach ($people as $key => $person) {
                $ownersArr[] = $person->first_name . ' ' . $person->last_name;
            }

            $owners = implode(",", $ownersArr);

            $Rel = $res->$relatedResource;

            $link = null;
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

            $kind = Helpers::getKindName($className, $res->kind->id);

            $substr = substr($className, 0, 1);

            switch ($className) {
                case 'Asset':
                    $array[] = [
                        'id' => $res->id,
                        'type' => $kind,
                        'owners' => $owners,
                        'link' => $link == null ? '' : "$substr:" . $link,
                        'value' => self::formatMoney($res->asset_value),
                    ];
                    break;

                case 'Liability':
                    $array[] = [
                        'id' => $res->id,
                        'type' => $kind,
                        'owners' => $owners,
                        'link' => $link == null ? '' : "$substr:" . $link,
                        'amount_owing' => self::formatMoney($res->amount_owing),
                        'credit_limit' => self::formatMoney($res->credit_limit),
                        'monthly_payment' => self::formatMoney($res->amount_financed),

                    ];
                    $combined = [
                        'Combined Credit Limits' => self::formatMoney($creditLimit += $res->credit_limit),
                        'Combined Liabilities' => self::formatMoney($amountOwing += $res->amount_owing),
                        'Combined Monthly Payment' => self::formatMoney($monthlyPayment += $res->amount_financed),
                    ];
                    break;
                default:
                    # code...
                    break;
            }
            unset($ownersArr);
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


}