<?php

namespace App\Quotes\Helpers;

use App\Quotes\Data\Input;
use Illuminate\Support\Str;

class Quote
{
    public static function getLenders($input)
    {
        $lenders = [];

        foreach (Quote::getLenderNames() as $lenderName) {
            $lender = Str::of($lenderName)->replace(' ', '')->trim()->toString();
            $lenderClass = "App\Quotes\Institutions\\{$lender}";
            $output = app($lenderClass, ['input' => $input])->getOutput();

            if ($output['quotable'] == 'Yes') {
                if ($input['loan_product'] == 'Consumer Asset' || $input['loan_product'] == 'Commercial Asset') {
                    $lenders['NOD Asset '.$lenderName] = $output;
                    $lenders['NOD Asset '.$lenderName]['model'] = $lender;
                }

                if ($input['loan_product'] == 'Consumer Unsecured') {
                    $lenders['NOD Personal '.$lenderName] = $output;
                    $lenders['NOD Personal '.$lenderName]['model'] = $lender;
                }
            }
        }

        return $lenders;
    }

    public static function getLenderNames()
    {
        return [
            'ANZ Edge',
            'ANZ Other Wheels',
            'Pepper',
            'Metro',
            'Capital',
            'First Mac',
            'Westpac',
            'Plenti',
            'Pepper Consumer',
            'AMMF',
            'Wisr Auto',
            'Wisr PL',
            'Resimac',
            'Morris',
            'Angle',
            'Liberty Commercial',
            'Dynamoney',
            'Flexi Commercial',
            'Selfco Leasing',
            'Finance One Commercial',
            'Plenti Auto Mortgage',
            'Alex Bank',
            'Latitude',
            'Metro Consumer',
            'Now Finance',
            'Autopay Consumer',
            'Autopay Commercial',
            'Liberty',
            'Azora Commercial',
            'Branded Commercial',
            'Branded Consumer',
            'MoneyTech Commercial',
            'Azora Consumer',
        ];
    }

    public static function getResults($input)
    {
        $input = Input::fromArray($input);

        $input['customer_discount_rate'] = ($input['customer_discount_rate'] <= 2) ? $input['customer_discount_rate'] : 2.00;

        if ($input['employment_type'] == 'Other Income' || $input['employment_type'] == 'Not Gainfully Employed') {
            $input['employment_type'] = '';
        } elseif ($input['employment_type'] == 'Contract') {
            $input['employment_type'] = 'Casual';
        }

        $data['lenders'] = Quote::getLenders($input);

        $data['required_amount'] = number_format($input['amount_required'], 2);
        $data['term_years'] = ($input['term_requested'] / 12).' years';

        // Broker Choice
        $data['interest_rate'] = $input['requested_writing_rate'] ?? 0;
        $data['broker_fee'] = $input['requested_broker_fee'] ?? 0;
        $data['discount_rate'] = $input['customer_discount_rate'] ?? 0;

        return $data;
    }
}
