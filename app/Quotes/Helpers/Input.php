<?php

namespace App\Quotes\Helpers;

use Illuminate\Support\Facades\Date;

class Input
{
    public static function getTermYears($input)
    {
        $term = (int) substr($input['term_requested'], 0, 2);

        return (int) $term / 12;
    }

    public static function getTermMonths($input)
    {
        return (int) ($input['term_requested']);
    }

    public static function getVehicleAge($input)
    {
        return date('Y') - (int) $input['vehicle_year'];
    }

    public static function getClientAge($input)
    {
        if (isset($input['date_of_birth'])) {
            return (int) (Date::now()->format('Y-m-d')) - (int) ($input['date_of_birth']);
        }

        return 0;
    }

    public static function getActualAgeAtEOT($input)
    {
        return Input::getRequestedAgeAtEOT($input);
    }

    public static function getRequestedAgeAtEOT($input)
    {
        return Input::getTermYears($input) + Input::getVehicleAge($input);
    }

    public static function isBike($input)
    {
        if (
            $input['asset_type'] == 'Leisure Goods' &&
            strpos(strtolower($input['sub_asset_type']), 'bike') !== false
        ) {
            return true;
        }

        return false;
    }

    public static function isOtherLeisure($input)
    {
        if (
            $input['asset_type'] == 'Leisure Goods' &&
            $input['sub_asset_type'] == 'Other Leisure'
        ) {
            return true;
        }

        return false;
    }

    public static function isOtherEquipment($input)
    {
        if ($input['sub_asset_type'] == 'Office Equipment - Copiers, Printers, etc' ||
             $input['sub_asset_type'] == 'Computer Hardware' ||
             $input['sub_asset_type'] == 'POS Systems' ||
             $input['sub_asset_type'] == 'Solar Equipment' ||
             $input['sub_asset_type'] == 'Other - Not Listed'
        ) {
            return true;
        }

        return false;
    }

    public static function isMarine($input)
    {
        if ($input['asset_type'] != 'Leisure Goods') {
            return false;
        } elseif (
            strpos($input['sub_asset_type'], 'Boat') !== false ||
            strpos($input['sub_asset_type'], 'Jetski') !== false
        ) {
            return true;
        }

        return false;
    }

    /*
    *
    * getGlobalKnockOuts
    *
    * this function is called by all \App\Institutions\ classes
    *
    * Conditions here apply to all lender quotes (institutions)
    *
    */

    public static function getGlobalKnockOuts($input)
    {
        if ($input['employment_type'] == '') {
            return true; // applicant must be employed
        } else {
            return false;
        }
    }

    /**
     * this method will determine if the lender is quotable for Personal Loan
     */
    public static function isQuotableForPersonalLoan($loan_product): bool
    {
        if ($loan_product == 'Consumer Unsecured') {
            return true;
        }

        return false;
    }

    public static function isAssetBroker($input)
    {
        return $input['asset_broker'] === 'Yes';
    }

    public static function checkInputValue($input, $field)
    {
        if (! isset($input[$field])) {
            return false;
        }

        return ! empty($input[$field]) && $input[$field] != 0;
    }
}
