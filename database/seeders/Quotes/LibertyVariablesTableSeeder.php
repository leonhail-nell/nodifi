<?php

namespace Database\Seeders\Quotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LibertyVariablesTableSeeder extends Seeder
{
    public function run()
    {
        // Loan Size Table
        DB::connection('quotes')->table('liberty_loan_size')->truncate();
        DB::connection('quotes')->table('liberty_loan_size')->insert([
            [
                'applicable_row' => 'Consumer <23 yrs old',
                'risk_grade' => 'AAA',
                'loan_size' => '35000',
            ],
            [
                'applicable_row' => 'Consumer <23 yrs old',
                'risk_grade' => 'AA',
                'loan_size' => '30000',
            ],
            [
                'applicable_row' => 'Consumer <23 yrs old',
                'risk_grade' => 'A',
                'loan_size' => '25000',
            ],
            [
                'applicable_row' => 'Consumer <23 yrs old',
                'risk_grade' => 'B',
                'loan_size' => '25000',
            ],
            [
                'applicable_row' => 'Consumer <23 yrs old',
                'risk_grade' => 'C',
                'loan_size' => '25000',
            ],
            [
                'applicable_row' => 'Consumer >= 23 yrs old',
                'risk_grade' => 'AAA',
                'loan_size' => '100000',
            ],
            [
                'applicable_row' => 'Consumer >= 23 yrs old',
                'risk_grade' => 'AA',
                'loan_size' => '75000',
            ],
            [
                'applicable_row' => 'Consumer >= 23 yrs old',
                'risk_grade' => 'A',
                'loan_size' => '50000',
            ],
            [
                'applicable_row' => 'Consumer >= 23 yrs old',
                'risk_grade' => 'B',
                'loan_size' => '50000',
            ],
            [
                'applicable_row' => 'Consumer >= 23 yrs old',
                'risk_grade' => 'C',
                'loan_size' => '50000',
            ],
            [
                'applicable_row' => 'Commercial Star',
                'risk_grade' => 'AAA',
                'loan_size' => '100000',
            ],
            [
                'applicable_row' => 'Commercial Star',
                'risk_grade' => 'AA',
                'loan_size' => '100000',
            ],
            [
                'applicable_row' => 'Commercial Star',
                'risk_grade' => 'A',
                'loan_size' => '100000',
            ],
            [
                'applicable_row' => 'Commercial Star',
                'risk_grade' => 'B',
                'loan_size' => '50000',
            ],
            [
                'applicable_row' => 'Commercial Star',
                'risk_grade' => 'C',
                'loan_size' => '50000',
            ],
            [
                'applicable_row' => 'Nova',
                'risk_grade' => 'AAA',
                'loan_size' => '80000',
            ],
            [
                'applicable_row' => 'Nova',
                'risk_grade' => 'AA',
                'loan_size' => '80000',
            ],
            [
                'applicable_row' => 'Nova',
                'risk_grade' => 'A',
                'loan_size' => '0',
            ],
            [
                'applicable_row' => 'Nova',
                'risk_grade' => 'B',
                'loan_size' => '0',
            ],
            [
                'applicable_row' => 'Nova',
                'risk_grade' => 'C',
                'loan_size' => '0',
            ],
        ]);

        // ------------------Balloon Guidelines-----------------
        DB::connection('quotes')->table('liberty_balloon_guidelines')->truncate();
        DB::connection('quotes')->table('liberty_balloon_guidelines')->insert([
            [
                'row' => 'All AA plus AAA Commercial <=2y',
                'term' => '12',
                'balloon_rate' => '0',
            ],
            [
                'row' => 'All AA plus AAA Commercial <=2y',
                'term' => '24',
                'balloon_rate' => '0',
            ],
            [
                'row' => 'All AA plus AAA Commercial <=2y',
                'term' => '36',
                'balloon_rate' => '0.5',
            ],
            [
                'row' => 'All AA plus AAA Commercial <=2y',
                'term' => '48',
                'balloon_rate' => '0.4',
            ],
            [
                'row' => 'All AA plus AAA Commercial <=2y',
                'term' => '60',
                'balloon_rate' => '0.3',
            ],
            [
                'row' => 'All AA plus AAA Commercial <=2y',
                'term' => '>60',
                'balloon_rate' => '0',
            ],
            [
                'row' => 'All AA plus AAA Commercial > 2 yrs',
                'term' => '12',
                'balloon_rate' => '0',
            ],
            [
                'row' => 'All AA plus AAA Commercial > 2 yrs',
                'term' => '24',
                'balloon_rate' => '0',
            ],
            [
                'row' => 'All AA plus AAA Commercial > 2 yrs',
                'term' => '36',
                'balloon_rate' => '0.3',
            ],
            [
                'row' => 'All AA plus AAA Commercial > 2 yrs',
                'term' => '48',
                'balloon_rate' => '0.2',
            ],
            [
                'row' => 'All AA plus AAA Commercial > 2 yrs',
                'term' => '60',
                'balloon_rate' => '0',
            ],
            [
                'row' => 'All AA plus AAA Commercial > 2 yrs',
                'term' => '>60',
                'balloon_rate' => '0',
            ],
            [
                'row' => 'Consumer AAA <=5yrs',
                'term' => '12',
                'balloon_rate' => '0',
            ],
            [
                'row' => 'Consumer AAA <=5yrs',
                'term' => '24',
                'balloon_rate' => '0',
            ],
            [
                'row' => 'Consumer AAA <=5yrs',
                'term' => '36',
                'balloon_rate' => '0.3',
            ],
            [
                'row' => 'Consumer AAA <=5yrs',
                'term' => '48',
                'balloon_rate' => '0.3',
            ],
            [
                'row' => 'Consumer AAA <=5yrs',
                'term' => '60',
                'balloon_rate' => '0.3',
            ],
            [
                'row' => 'Consumer AAA <=5yrs',
                'term' => '>60',
                'balloon_rate' => '0',
            ],
            [
                'row' => 'A B C or Age Too High',
                'term' => '12',
                'balloon_rate' => '0',
            ],
            [
                'row' => 'A B C or Age Too High',
                'term' => '24',
                'balloon_rate' => '0',
            ],
            [
                'row' => 'A B C or Age Too High',
                'term' => '36',
                'balloon_rate' => '0',
            ],
            [
                'row' => 'A B C or Age Too High',
                'term' => '48',
                'balloon_rate' => '0',
            ],
            [
                'row' => 'A B C or Age Too High',
                'term' => '60',
                'balloon_rate' => '0',
            ],
            [
                'row' => 'A B C or Age Too High',
                'term' => '>60',
                'balloon_rate' => '0',
            ],
        ]);

        // ------------------Commission Scaling-----------------
        DB::connection('quotes')->table('liberty_commission_scaling')->truncate();
        DB::connection('quotes')->table('liberty_commission_scaling')->insert([
            // Consumer Caravans
            [
                'term' => '60 +',
                'risk_grade' => 'AAA',
                'commission_scaling' => '1.65',
            ],
            [
                'term' => '60 +',
                'risk_grade' => 'AA',
                'commission_scaling' => '1.35',
            ],
            [
                'term' => '60 +',
                'risk_grade' => 'Other',
                'commission_scaling' => '1.00',
            ],
            [
                'term' => '48',
                'risk_grade' => 'AAA',
                'commission_scaling' => '1.00',
            ],
            [
                'term' => '48',
                'risk_grade' => 'AA',
                'commission_scaling' => '1.00',
            ],
            [
                'term' => '48',
                'risk_grade' => 'Other',
                'commission_scaling' => '0.75',
            ],
            [
                'term' => '36',
                'risk_grade' => 'AAA',
                'commission_scaling' => '0.75',
            ],
            [
                'term' => '36',
                'risk_grade' => 'AA',
                'commission_scaling' => '0.75',
            ],
            [
                'term' => '36',
                'risk_grade' => 'Other',
                'commission_scaling' => '0.50',
            ],
            [
                'term' => '24',
                'risk_grade' => 'AAA',
                'commission_scaling' => '0.50',
            ],
            [
                'term' => '24',
                'risk_grade' => 'AA',
                'commission_scaling' => '0.50',
            ],
            [
                'term' => '24',
                'risk_grade' => 'Other',
                'commission_scaling' => '0.25',
            ],
        ]);

        // -----------base rate-------------
        DB::connection('quotes')->table('liberty_base_rates')->truncate();
        DB::connection('quotes')->table('liberty_base_rates')->insert([
            [
                'category' => 'Consumer Caravans',
                'row' => 'New Vehicles',
                'risk_grade' => 'AAA',
                'rate' => '8.79',
            ],
            [
                'category' => 'Consumer Caravans',
                'row' => 'New Vehicles',
                'risk_grade' => 'AA',
                'rate' => '9.79',
            ],
            [
                'category' => 'Consumer Caravans',
                'row' => 'New Vehicles',
                'risk_grade' => 'A+',
                'rate' => '11.39',
            ],

            [
                'category' => 'Consumer Caravans',
                'row' => 'Used - 0-4 Years',
                'risk_grade' => 'AAA',
                'rate' => '9.09',
            ],
            [
                'category' => 'Consumer Caravans',
                'row' => 'Used - 0-4 Years',
                'risk_grade' => 'AA',
                'rate' => '10.49',
            ],
            [
                'category' => 'Consumer Caravans',
                'row' => 'Used - 0-4 Years',
                'risk_grade' => 'A+',
                'rate' => '12.39',
            ],

            [
                'category' => 'Consumer Caravans',
                'row' => 'Used - 5-9 Years',
                'risk_grade' => 'AAA',
                'rate' => '9.99',
            ],
            [
                'category' => 'Consumer Caravans',
                'row' => 'Used - 5-9 Years',
                'risk_grade' => 'AA',
                'rate' => '11.99',
            ],
            [
                'category' => 'Consumer Caravans',
                'row' => 'Used - 5-9 Years',
                'risk_grade' => 'A+',
                'rate' => '13.39',
            ],

            [
                'category' => 'Consumer Caravans',
                'row' => 'Used - 10+ Years',
                'risk_grade' => 'AAA',
                'rate' => '10.99',
            ],
            [
                'category' => 'Consumer Caravans',
                'row' => 'Used - 10+ Years',
                'risk_grade' => 'AA',
                'rate' => '12.99',
            ],
            [
                'category' => 'Consumer Caravans',
                'row' => 'Used - 10+ Years',
                'risk_grade' => 'A+',
                'rate' => '14.39',
            ],

            [
                'category' => 'Consumer Caravan Commission - Percentage of NAF',
                'row' => 'New Vehicles',
                'risk_grade' => 'AAA',
                'rate' => '2.75',
            ],
            [
                'category' => 'Consumer Caravan Commission - Percentage of NAF',
                'row' => 'New Vehicles',
                'risk_grade' => 'AA',
                'rate' => '3.00',
            ],
            [
                'category' => 'Consumer Caravan Commission - Percentage of NAF',
                'row' => 'New Vehicles',
                'risk_grade' => 'A+',
                'rate' => '3.00',
            ],

            [
                'category' => 'Consumer Caravan Commission - Percentage of NAF',
                'row' => 'Used - 0-4 Years',
                'risk_grade' => 'AAA',
                'rate' => '3.00',
            ],
            [
                'category' => 'Consumer Caravan Commission - Percentage of NAF',
                'row' => 'Used - 0-4 Years',
                'risk_grade' => 'AA',
                'rate' => '3.50',
            ],
            [
                'category' => 'Consumer Caravan Commission - Percentage of NAF',
                'row' => 'Used - 0-4 Years',
                'risk_grade' => 'A+',
                'rate' => '3.50',
            ],

            [
                'category' => 'Consumer Caravan Commission - Percentage of NAF',
                'row' => 'Used - 5-9 Years',
                'risk_grade' => 'AAA',
                'rate' => '3.00',
            ],
            [
                'category' => 'Consumer Caravan Commission - Percentage of NAF',
                'row' => 'Used - 5-9 Years',
                'risk_grade' => 'AA',
                'rate' => '3.50',
            ],
            [
                'category' => 'Consumer Caravan Commission - Percentage of NAF',
                'row' => 'Used - 5-9 Years',
                'risk_grade' => 'A+',
                'rate' => '3.50',
            ],

            [
                'category' => 'Consumer Caravan Commission - Percentage of NAF',
                'row' => 'Used - 10+ Years',
                'risk_grade' => 'AAA',
                'rate' => '3.00',
            ],
            [
                'category' => 'Consumer Caravan Commission - Percentage of NAF',
                'row' => 'Used - 10+ Years',
                'risk_grade' => 'AA',
                'rate' => '3.50',
            ],
            [
                'category' => 'Consumer Caravan Commission - Percentage of NAF',
                'row' => 'Used - 10+ Years',
                'risk_grade' => 'A+',
                'rate' => '3.50',
            ],

            [
                'category' => 'Consumer Caravan Commission Scaling',
                'row' => '60+ months',
                'risk_grade' => 'AAA',
                'rate' => '0.00',
            ],
            [
                'category' => 'Consumer Caravan Commission Scaling',
                'row' => '60+ months',
                'risk_grade' => 'AA',
                'rate' => '0.00',
            ],
            [
                'category' => 'Consumer Caravan Commission Scaling',
                'row' => '60+ months',
                'risk_grade' => 'A+',
                'rate' => '0.00',
            ],

            [
                'category' => 'Consumer Caravan Commission Scaling',
                'row' => '48 months',
                'risk_grade' => 'AAA',
                'rate' => '0.00',
            ],
            [
                'category' => 'Consumer Caravan Commission Scaling',
                'row' => '48 months',
                'risk_grade' => 'AA',
                'rate' => '0.00',
            ],
            [
                'category' => 'Consumer Caravan Commission Scaling',
                'row' => '48 months',
                'risk_grade' => 'A+',
                'rate' => '0.00',
            ],

            [
                'category' => 'Consumer Caravan Commission Scaling',
                'row' => '36 months',
                'risk_grade' => 'AAA',
                'rate' => '0.00',
            ],
            [
                'category' => 'Consumer Caravan Commission Scaling',
                'row' => '36 months',
                'risk_grade' => 'AA',
                'rate' => '0.00',
            ],
            [
                'category' => 'Consumer Caravan Commission Scaling',
                'row' => '36 months',
                'risk_grade' => 'A+',
                'rate' => '0.00',
            ],

            [
                'category' => 'Consumer Caravan Commission Scaling',
                'row' => '24 months',
                'risk_grade' => 'AAA',
                'rate' => '0.00',
            ],
            [
                'category' => 'Consumer Caravan Commission Scaling',
                'row' => '24 months',
                'risk_grade' => 'AA',
                'rate' => '0.00',
            ],
            [
                'category' => 'Consumer Caravan Commission Scaling',
                'row' => '24 months',
                'risk_grade' => 'A+',
                'rate' => '0.00',
            ],

            // Consumer Rates - Aug2020
            [
                'category' => 'Consumer',
                'row' => 'New Vehicles',
                'risk_grade' => 'AAA',
                'rate' => '5.99',
            ],
            [
                'category' => 'Consumer',
                'row' => 'New Vehicles',
                'risk_grade' => 'AA',
                'rate' => '7.49',
            ],
            [
                'category' => 'Consumer',
                'row' => 'New Vehicles',
                'risk_grade' => 'A+',
                'rate' => '10.49',
            ],
            [
                'category' => 'Consumer',
                'row' => 'New Vehicles',
                'risk_grade' => 'A',
                'rate' => '13.49',
            ],
            [
                'category' => 'Consumer',
                'row' => 'New Vehicles',
                'risk_grade' => 'B+',
                'rate' => '16.49',
            ],
            [
                'category' => 'Consumer',
                'row' => 'New Vehicles',
                'risk_grade' => 'B',
                'rate' => '19.49',
            ],
            [
                'category' => 'Consumer',
                'row' => 'New Vehicles',
                'risk_grade' => 'C',
                'rate' => '22.99',
            ],

            [
                'category' => 'Consumer',
                'row' => 'Used - 0-4 Years',
                'risk_grade' => 'AAA',
                'rate' => '6.99',
            ],
            [
                'category' => 'Consumer',
                'row' => 'Used - 0-4 Years',
                'risk_grade' => 'AA',
                'rate' => '7.99',
            ],
            [
                'category' => 'Consumer',
                'row' => 'Used - 0-4 Years',
                'risk_grade' => 'A+',
                'rate' => '10.99',
            ],
            [
                'category' => 'Consumer',
                'row' => 'Used - 0-4 Years',
                'risk_grade' => 'A',
                'rate' => '14.99',
            ],
            [
                'category' => 'Consumer',
                'row' => 'Used - 0-4 Years',
                'risk_grade' => 'B+',
                'rate' => '16.99',
            ],
            [
                'category' => 'Consumer',
                'row' => 'Used - 0-4 Years',
                'risk_grade' => 'B',
                'rate' => '19.99',
            ],
            [
                'category' => 'Consumer',
                'row' => 'Used - 0-4 Years',
                'risk_grade' => 'C',
                'rate' => '23.49',
            ],

            [
                'category' => 'Consumer',
                'row' => 'Used - 5-9 Years',
                'risk_grade' => 'AAA',
                'rate' => '7.99',
            ],
            [
                'category' => 'Consumer',
                'row' => 'Used - 5-9 Years',
                'risk_grade' => 'AA',
                'rate' => '9.99',
            ],
            [
                'category' => 'Consumer',
                'row' => 'Used - 5-9 Years',
                'risk_grade' => 'A+',
                'rate' => '12.99',
            ],
            [
                'category' => 'Consumer',
                'row' => 'Used - 5-9 Years',
                'risk_grade' => 'A',
                'rate' => '15.99',
            ],
            [
                'category' => 'Consumer',
                'row' => 'Used - 5-9 Years',
                'risk_grade' => 'B+',
                'rate' => '18.49',
            ],
            [
                'category' => 'Consumer',
                'row' => 'Used - 5-9 Years',
                'risk_grade' => 'B',
                'rate' => '21.49',
            ],
            [
                'category' => 'Consumer',
                'row' => 'Used - 5-9 Years',
                'risk_grade' => 'C',
                'rate' => '24.99',
            ],

            [
                'category' => 'Consumer',
                'row' => 'Used - 10+ Years',
                'risk_grade' => 'AAA',
                'rate' => '9.49',
            ],
            [
                'category' => 'Consumer',
                'row' => 'Used - 10+ Years',
                'risk_grade' => 'AA',
                'rate' => '10.99',
            ],
            [
                'category' => 'Consumer',
                'row' => 'Used - 10+ Years',
                'risk_grade' => 'A+',
                'rate' => '12.99',
            ],
            [
                'category' => 'Consumer',
                'row' => 'Used - 10+ Years',
                'risk_grade' => 'A',
                'rate' => '16.49',
            ],
            [
                'category' => 'Consumer',
                'row' => 'Used - 10+ Years',
                'risk_grade' => 'B+',
                'rate' => '19.49',
            ],
            [
                'category' => 'Consumer',
                'row' => 'Used - 10+ Years',
                'risk_grade' => 'B',
                'rate' => '23.49',
            ],
            [
                'category' => 'Consumer',
                'row' => 'Used - 10+ Years',
                'risk_grade' => 'C',
                'rate' => '26.99',
            ],

            [
                'category' => 'Consumer Commission - Percentage of NAF',
                'row' => 'New Vehicles',
                'risk_grade' => 'AAA',
                'rate' => '2.00',
            ],
            [
                'category' => 'Consumer Commission - Percentage of NAF',
                'row' => 'New Vehicles',
                'risk_grade' => 'AA',
                'rate' => '2.75',
            ],
            [
                'category' => 'Consumer Commission - Percentage of NAF',
                'row' => 'New Vehicles',
                'risk_grade' => 'A+',
                'rate' => '3.00',
            ],
            [
                'category' => 'Consumer Commission - Percentage of NAF',
                'row' => 'New Vehicles',
                'risk_grade' => 'A',
                'rate' => '4.00',
            ],
            [
                'category' => 'Consumer Commission - Percentage of NAF',
                'row' => 'New Vehicles',
                'risk_grade' => 'B+',
                'rate' => '5.00',
            ],
            [
                'category' => 'Consumer Commission - Percentage of NAF',
                'row' => 'New Vehicles',
                'risk_grade' => 'B',
                'rate' => '4.00',
            ],
            [
                'category' => 'Consumer Commission - Percentage of NAF',
                'row' => 'New Vehicles',
                'risk_grade' => 'C',
                'rate' => '4.00',
            ],

            [
                'category' => 'Consumer Commission - Percentage of NAF',
                'row' => 'Used - 0-4 Years',
                'risk_grade' => 'AAA',
                'rate' => '3.25',
            ],
            [
                'category' => 'Consumer Commission - Percentage of NAF',
                'row' => 'Used - 0-4 Years',
                'risk_grade' => 'AA',
                'rate' => '3.25',
            ],
            [
                'category' => 'Consumer Commission - Percentage of NAF',
                'row' => 'Used - 0-4 Years',
                'risk_grade' => 'A+',
                'rate' => '3.00',
            ],
            [
                'category' => 'Consumer Commission - Percentage of NAF',
                'row' => 'Used - 0-4 Years',
                'risk_grade' => 'A',
                'rate' => '4.00',
            ],
            [
                'category' => 'Consumer Commission - Percentage of NAF',
                'row' => 'Used - 0-4 Years',
                'risk_grade' => 'B+',
                'rate' => '5.00',
            ],
            [
                'category' => 'Consumer Commission - Percentage of NAF',
                'row' => 'Used - 0-4 Years',
                'risk_grade' => 'B',
                'rate' => '4.00',
            ],
            [
                'category' => 'Consumer Commission - Percentage of NAF',
                'row' => 'Used - 0-4 Years',
                'risk_grade' => 'C',
                'rate' => '4.00',
            ],

            [
                'category' => 'Consumer Commission - Percentage of NAF',
                'row' => 'Used - 5-9 Years',
                'risk_grade' => 'AAA',
                'rate' => '3.25',
            ],
            [
                'category' => 'Consumer Commission - Percentage of NAF',
                'row' => 'Used - 5-9 Years',
                'risk_grade' => 'AA',
                'rate' => '3.50',
            ],
            [
                'category' => 'Consumer Commission - Percentage of NAF',
                'row' => 'Used - 5-9 Years',
                'risk_grade' => 'A+',
                'rate' => '3.50',
            ],
            [
                'category' => 'Consumer Commission - Percentage of NAF',
                'row' => 'Used - 5-9 Years',
                'risk_grade' => 'A',
                'rate' => '4.00',
            ],
            [
                'category' => 'Consumer Commission - Percentage of NAF',
                'row' => 'Used - 5-9 Years',
                'risk_grade' => 'B+',
                'rate' => '5.00',
            ],
            [
                'category' => 'Consumer Commission - Percentage of NAF',
                'row' => 'Used - 5-9 Years',
                'risk_grade' => 'B',
                'rate' => '4.00',
            ],
            [
                'category' => 'Consumer Commission - Percentage of NAF',
                'row' => 'Used - 5-9 Years',
                'risk_grade' => 'C',
                'rate' => '4.00',
            ],

            [
                'category' => 'Consumer Commission - Percentage of NAF',
                'row' => 'Used - 10+ Years',
                'risk_grade' => 'AAA',
                'rate' => '3.25',
            ],
            [
                'category' => 'Consumer Commission - Percentage of NAF',
                'row' => 'Used - 10+ Years',
                'risk_grade' => 'AA',
                'rate' => '3.50',
            ],
            [
                'category' => 'Consumer Commission - Percentage of NAF',
                'row' => 'Used - 10+ Years',
                'risk_grade' => 'A+',
                'rate' => '3.75',
            ],
            [
                'category' => 'Consumer Commission - Percentage of NAF',
                'row' => 'Used - 10+ Years',
                'risk_grade' => 'A',
                'rate' => '4.00',
            ],
            [
                'category' => 'Consumer Commission - Percentage of NAF',
                'row' => 'Used - 10+ Years',
                'risk_grade' => 'B+',
                'rate' => '5.00',
            ],
            [
                'category' => 'Consumer Commission - Percentage of NAF',
                'row' => 'Used - 10+ Years',
                'risk_grade' => 'B',
                'rate' => '4.00',
            ],
            [
                'category' => 'Consumer Commission - Percentage of NAF',
                'row' => 'Used - 10+ Years',
                'risk_grade' => 'C',
                'rate' => '4.00',
            ],

            [
                'category' => 'Consumer Commission Scaling',
                'row' => '60+ months',
                'risk_grade' => 'AAA',
                'rate' => '175.00',
            ],
            [
                'category' => 'Consumer Commission Scaling',
                'row' => '60+ months',
                'risk_grade' => 'AA',
                'rate' => '150.00',
            ],
            [
                'category' => 'Consumer Commission Scaling',
                'row' => '60+ months',
                'risk_grade' => 'A+',
                'rate' => '150.00',
            ],
            [
                'category' => 'Consumer Commission Scaling',
                'row' => '60+ months',
                'risk_grade' => 'A',
                'rate' => '125.00',
            ],
            [
                'category' => 'Consumer Commission Scaling',
                'row' => '60+ months',
                'risk_grade' => 'B+',
                'rate' => '125.00',
            ],
            [
                'category' => 'Consumer Commission Scaling',
                'row' => '60+ months',
                'risk_grade' => 'B',
                'rate' => '100.00',
            ],
            [
                'category' => 'Consumer Commission Scaling',
                'row' => '60+ months',
                'risk_grade' => 'C',
                'rate' => '100.00',
            ],

            [
                'category' => 'Consumer Commission Scaling',
                'row' => '48 months',
                'risk_grade' => 'AAA',
                'rate' => '100.00',
            ],
            [
                'category' => 'Consumer Commission Scaling',
                'row' => '48 months',
                'risk_grade' => 'AA',
                'rate' => '150.00',
            ],
            [
                'category' => 'Consumer Commission Scaling',
                'row' => '48 months',
                'risk_grade' => 'A+',
                'rate' => '100.00',
            ],
            [
                'category' => 'Consumer Commission Scaling',
                'row' => '48 months',
                'risk_grade' => 'A',
                'rate' => '100.00',
            ],
            [
                'category' => 'Consumer Commission Scaling',
                'row' => '48 months',
                'risk_grade' => 'B+',
                'rate' => '100.00',
            ],
            [
                'category' => 'Consumer Commission Scaling',
                'row' => '48 months',
                'risk_grade' => 'B',
                'rate' => '75.00',
            ],
            [
                'category' => 'Consumer Commission Scaling',
                'row' => '48 months',
                'risk_grade' => 'C',
                'rate' => '75.00',
            ],

            [
                'category' => 'Consumer Commission Scaling',
                'row' => '36 months',
                'risk_grade' => 'AAA',
                'rate' => '75.00',
            ],
            [
                'category' => 'Consumer Commission Scaling',
                'row' => '36 months',
                'risk_grade' => 'AA',
                'rate' => '75.00',
            ],
            [
                'category' => 'Consumer Commission Scaling',
                'row' => '36 months',
                'risk_grade' => 'A+',
                'rate' => '75.00',
            ],
            [
                'category' => 'Consumer Commission Scaling',
                'row' => '36 months',
                'risk_grade' => 'A',
                'rate' => '75.00',
            ],
            [
                'category' => 'Consumer Commission Scaling',
                'row' => '36 months',
                'risk_grade' => 'B+',
                'rate' => '75.00',
            ],
            [
                'category' => 'Consumer Commission Scaling',
                'row' => '36 months',
                'risk_grade' => 'B',
                'rate' => '50.00',
            ],
            [
                'category' => 'Consumer Commission Scaling',
                'row' => '36 months',
                'risk_grade' => 'C',
                'rate' => '50.00',
            ],

            [
                'category' => 'Consumer Commission Scaling',
                'row' => '24 months',
                'risk_grade' => 'AAA',
                'rate' => '50.00',
            ],
            [
                'category' => 'Consumer Commission Scaling',
                'row' => '24 months',
                'risk_grade' => 'AA',
                'rate' => '50.00',
            ],
            [
                'category' => 'Consumer Commission Scaling',
                'row' => '24 months',
                'risk_grade' => 'A+',
                'rate' => '50.00',
            ],
            [
                'category' => 'Consumer Commission Scaling',
                'row' => '24 months',
                'risk_grade' => 'A',
                'rate' => '50.00',
            ],
            [
                'category' => 'Consumer Commission Scaling',
                'row' => '24 months',
                'risk_grade' => 'B+',
                'rate' => '50.00',
            ],
            [
                'category' => 'Consumer Commission Scaling',
                'row' => '24 months',
                'risk_grade' => 'B',
                'rate' => '25.00',
            ],
            [
                'category' => 'Consumer Commission Scaling',
                'row' => '24 months',
                'risk_grade' => 'C',
                'rate' => '25.00',
            ],
        ]);
    }
}
