<?php

namespace Database\Seeders\Quotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class QuoteLendersTableSeeder extends Seeder
{
    public function run()
    {
        DB::connection('quotes')->table('quote_lenders')->truncate();
        DB::connection('quotes')->table('quote_lenders')->insert([
            [
                'id' => 1,
                'name' => 'ANZ Edge',
                'logo_class' => 'lender-logo-anz',
                'sf_lender_name' => 'ANZ',
            ],
            [
                'id' => 2,
                'name' => 'Pepper',
                'logo_class' => 'lender-logo-pepper',
                'sf_lender_name' => 'Pepper',
            ],
            [
                'id' => 3,
                'name' => 'ANZ Other Wheels',
                'logo_class' => 'lender-logo-anz',
                'sf_lender_name' => 'ANZ',
            ],
            [
                'id' => 4,
                'name' => 'Metro',
                'logo_class' => 'lender-logo-metro',
                'sf_lender_name' => 'Metro',
            ],
            [
                'id' => 5,
                'name' => 'Capital',
                'logo_class' => 'lender-logo-capital',
                'sf_lender_name' => 'Capital',
            ],
            [
                'id' => 6,
                'name' => 'First Mac',
                'logo_class' => 'lender-logo-first-mac',
                'sf_lender_name' => 'First Mac',
            ],
            // lenders only in SF
            [
                'id' => 9,
                'name' => 'Adelaide Bank',
                'logo_class' => 'lender-logo-adelaidebank',
                'sf_lender_name' => 'Adelaide Bank',
            ],
            [
                'id' => 10,
                'name' => 'AFM – Australian First Mortgage',
                'logo_class' => 'lender-logo-australianfirst',
                'sf_lender_name' => 'AFM – Australian First Mortgage',
            ],
            [
                'id' => 11,
                'name' => 'AMP',
                'logo_class' => 'lender-logo-amp',
                'sf_lender_name' => 'AMP',
            ],
            [
                'id' => 12,
                'name' => 'Auswide',
                'logo_class' => 'lender-logo-auswide',
                'sf_lender_name' => 'Auswide',
            ],
            [
                'id' => 13,
                'name' => 'Bank of Sydney',
                'logo_class' => 'lender-logo-banksyd',
                'sf_lender_name' => 'Bank of Sydney',
            ],
            [
                'id' => 14,
                'name' => 'Bank SA',
                'logo_class' => 'lender-logo-banksa',
                'sf_lender_name' => 'Bank SA',
            ],
            [
                'id' => 15,
                'name' => 'Bankwest',
                'logo_class' => 'lender-logo-bankwest',
                'sf_lender_name' => 'Bankwest',
            ],
            [
                'id' => 16,
                'name' => 'CBA',
                'logo_class' => 'lender-logo-cba',
                'sf_lender_name' => 'CBA',
            ],
            [
                'id' => 17,
                'name' => 'Center 1',
                'logo_class' => 'lender-logo-centerone',
                'sf_lender_name' => 'Center 1',
            ],
            [
                'id' => 18,
                'name' => 'Citi Bank',
                'logo_class' => 'lender-logo-citibank',
                'sf_lender_name' => 'Citi Bank',
            ],
            [
                'id' => 19,
                'name' => 'Direct Money',
                'logo_class' => 'lender-logo-directmoney',
                'sf_lender_name' => 'Direct Money',
            ],
            [
                'id' => 20,
                'name' => 'E-Motors',
                'logo_class' => 'lender-logo-latitude',
                'sf_lender_name' => 'E-Motors',
            ],
            [
                'id' => 21,
                'name' => 'Esanda',
                'logo_class' => 'lender-logo-esanda',
                'sf_lender_name' => 'Esanda',
            ],
            [
                'id' => 22,
                'name' => 'Finance1',
                'logo_class' => 'lender-logo-finance1',
                'sf_lender_name' => 'Finance1',
            ],
            [
                'id' => 23,
                'name' => 'GoGetta',
                'logo_class' => 'lender-logo-gogetta',
                'sf_lender_name' => 'GoGetta',
            ],
            [
                'id' => 24,
                'name' => 'Heritage Bank',
                'logo_class' => 'lender-logo-heritage',
                'sf_lender_name' => 'Heritage Bank',
            ],
            [
                'id' => 25,
                'name' => 'Homeloans LTD',
                'logo_class' => 'lender-logo-homeloansltd',
                'sf_lender_name' => 'Homeloans LTD',
            ],
            [
                'id' => 26,
                'name' => 'ING',
                'logo_class' => 'lender-logo-ing',
                'sf_lender_name' => 'ING',
            ],
            [
                'id' => 27,
                'name' => 'Latitude',
                'logo_class' => 'lender-logo-latitude',
                'sf_lender_name' => 'Latitude',
            ],
            [
                'id' => 28,
                'name' => 'La Trobe',
                'logo_class' => 'lender-logo-latrobe',
                'sf_lender_name' => 'La Trobe',
            ],
            [
                'id' => 29,
                'name' => 'Liberty',
                'logo_class' => 'lender-logo-liberty',
                'sf_lender_name' => 'Liberty',
            ],
            [
                'id' => 30,
                'name' => 'Money 3',
                'logo_class' => 'lender-logo-money3',
                'sf_lender_name' => 'Money 3',
            ],
            [
                'id' => 31,
                'name' => 'Morris Finance',
                'logo_class' => 'lender-logo-morris',
                'sf_lender_name' => 'Morris Finance',
            ],
            [
                'id' => 32,
                'name' => 'Nationalcorp',
                'logo_class' => 'lender-logo-ntlcorp',
                'sf_lender_name' => 'Nationalcorp',
            ],
            [
                'id' => 33,
                'name' => 'NOW Finance',
                'logo_class' => 'lender-logo-now-finance',
                'sf_lender_name' => 'NOW Finance',
            ],
            [
                'id' => 34,
                'name' => 'Prospa',
                'logo_class' => 'lender-logo-prospa',
                'sf_lender_name' => 'Prospa',
            ],
            [
                'id' => 35,
                'name' => 'Plenti',
                'logo_class' => 'lender-logo-plenti',
                'sf_lender_name' => 'Plenti',
            ],
            [
                'id' => 36,
                'name' => 'Redzed',
                'logo_class' => 'lender-logo-redzed',
                'sf_lender_name' => 'Redzed',
            ],
            [
                'id' => 37,
                'name' => 'Resimac',
                'logo_class' => 'lender-logo-resimac',
                'sf_lender_name' => 'Resimac',
            ],
            [
                'id' => 38,
                'name' => 'St. George',
                'logo_class' => 'lender-logo-stgeorge',
                'sf_lender_name' => 'St. George',
            ],
            [
                'id' => 39,
                'name' => 'Suncorp',
                'logo_class' => 'lender-logo-suncorp',
                'sf_lender_name' => 'Suncorp',
            ],
            [
                'id' => 40,
                'name' => 'Teachers Mutual Bank',
                'logo_class' => 'lender-logo-tmbank',
                'sf_lender_name' => 'Teachers Mutual Bank',
            ],
            [
                'id' => 41,
                'name' => 'The Rock',
                'logo_class' => 'lender-logo-rock',
                'sf_lender_name' => 'The Rock',
            ],
            [
                'id' => 42,
                'name' => 'TL Rentals',
                'logo_class' => 'lender-logo-tlrentals',
                'sf_lender_name' => 'TL Rentals',
            ],
            [
                'id' => 43,
                'name' => 'U Me Loans',
                'logo_class' => 'lender-logo-umeloans',
                'sf_lender_name' => 'U Me Loans',
            ],
            [
                'id' => 44,
                'name' => 'Westpac',
                'logo_class' => 'lender-logo-westpac',
                'sf_lender_name' => 'Westpac',
            ],
            [
                'id' => 46,
                'name' => 'Flexi Commercial',
                'logo_class' => 'lender-logo-flexicomm',
                'sf_lender_name' => 'Flexi Commercial',
            ],
            [
                'id' => 47,
                'name' => 'Spotcap',
                'logo_class' => 'lender-logo-spotcap',
                'sf_lender_name' => 'Spotcap',
            ],
            [
                'id' => 48,
                'name' => 'Selfco Leasing',
                'logo_class' => 'lender-logo-selfco',
                'sf_lender_name' => 'Selfco Leasing',
            ],
            [
                'id' => 49,
                'name' => 'RACV',
                'logo_class' => 'lender-logo-racv',
                'sf_lender_name' => 'RACV',
            ],
            [
                'id' => 50,
                'name' => 'CashFlowIt',
                'logo_class' => 'lender-logo-cashflowit',
                'sf_lender_name' => 'CashFlowIt',
            ],
            [
                'id' => 51,
                'name' => 'Thorn',
                'logo_class' => 'lender-logo-thorn',
                'sf_lender_name' => 'Thorn',
            ],
            [
                'id' => 52,
                'name' => 'Afs',
                'logo_class' => 'lender-logo-afs',
                'sf_lender_name' => 'Afs',
            ],
            [
                'id' => 54,
                'name' => 'Pepper Consumer',
                'logo_class' => 'lender-logo-pepper',
                'sf_lender_name' => 'Pepper Consumer',
            ],
            [
                'id' => 55,
                'name' => 'AMMF',
                'logo_class' => 'lender-logo-yamaha',
                'sf_lender_name' => 'AMMF',
            ],
            [
                'id' => 56,
                'name' => 'AFS',
                'logo_class' => 'lender-logo-afs',
                'sf_lender_name' => 'AFS',
            ],
            [
                'id' => 57,
                'name' => 'Wisr Auto',
                'logo_class' => 'lender-logo-wisr',
                'sf_lender_name' => 'Wisr Auto',
            ],
            [
                'id' => 58,
                'name' => 'Wisr PL',
                'logo_class' => 'lender-logo-wisr',
                'sf_lender_name' => 'Wisr PL',
            ],
            [
                'id' => 59,
                'name' => 'Angle',
                'logo_class' => 'lender-logo-angle',
                'sf_lender_name' => 'Angle',
            ],
            [
                'id' => 60,
                'name' => 'Liberty Commercial',
                'logo_class' => 'lender-logo-liberty',
                'sf_lender_name' => 'Liberty Commercial',
            ],
            [
                'id' => 61,
                'name' => 'Dynamoney',
                'logo_class' => 'lender-logo-dynamoney',
                'sf_lender_name' => 'Dynamoney',
            ],
            [
                'id' => 62,
                'name' => 'Finance One',
                'logo_class' => 'lender-logo-financeone',
                'sf_lender_name' => 'Finance One',
            ],
            [
                'id' => 63,
                'name' => 'Plenti Auto Mortgage',
                'logo_class' => 'lender-logo-plenti',
                'sf_lender_name' => 'Plenti Auto Mortgage',
            ],
            [
                'id' => 64,
                'name' => 'Alex Bank',
                'logo_class' => 'lender-logo-alex-bank',
                'sf_lender_name' => 'Alex Bank',
            ],
            [
                'id' => 65,
                'name' => 'Autopay Consumer',
                'logo_class' => 'lender-logo-autopay',
                'sf_lender_name' => 'Autopay',
            ],
            [
                'id' => 66,
                'name' => 'Autopay Commercial',
                'logo_class' => 'lender-logo-autopay',
                'sf_lender_name' => 'Autopay',
            ],
        ]);
    }
}
