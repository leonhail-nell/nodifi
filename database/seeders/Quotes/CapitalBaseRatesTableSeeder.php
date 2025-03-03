<?php

namespace Database\Seeders\Quotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CapitalBaseRatesTableSeeder extends Seeder
{
    public function run()
    {
        DB::connection('quotes')->table('capital_base_rates')->truncate();
        DB::connection('quotes')->table('capital_base_rates')->insert([
            [
                'category' => '1',
                'amount_financed_from' => '$15k - $35k',
                'amount_financed_to' => null,
                'term' => 'New to 7 yrs old',
                'rate' => '7.49',
            ],
            [
                'category' => '1',
                'amount_financed_from' => '>$35k - $150k',
                'amount_financed_to' => null,
                'term' => 'New to 7 yrs old',
                'rate' => '7.49',
            ],
            [
                'category' => '1',
                'amount_financed_from' => '>$150k',
                'amount_financed_to' => null,
                'term' => 'New to 7 yrs old',
                'rate' => '7.49',
            ],

            [
                'category' => '1',
                'amount_financed_from' => '$15k - $35k',
                'amount_financed_to' => null,
                'term' => '> 7 years old',
                'rate' => '7.50',
            ],
            [
                'category' => '1',
                'amount_financed_from' => '>$35k - $150k',
                'amount_financed_to' => null,
                'term' => '> 7 years old',
                'rate' => '7.49',
            ],
            [
                'category' => '1',
                'amount_financed_from' => '>$150k',
                'amount_financed_to' => null,
                'term' => '> 7 years old',
                'rate' => '7.35',
            ],

            [
                'category' => '2',
                'amount_financed_from' => '>$5k - $10k',
                'amount_financed_to' => null,
                'term' => 'New to 7 yrs old',
                'rate' => '7.49',
            ],
            [
                'category' => '2',
                'amount_financed_from' => '>$10k - $20k',
                'amount_financed_to' => null,
                'term' => 'New to 7 yrs old',
                'rate' => '7.49',
            ],
            [
                'category' => '2',
                'amount_financed_from' => '>$20k - $55k',
                'amount_financed_to' => null,
                'term' => 'New to 7 yrs old',
                'rate' => '7.49',
            ],
            [
                'category' => '2',
                'amount_financed_from' => '>$55k - $150k',
                'amount_financed_to' => null,
                'term' => 'New to 7 yrs old',
                'rate' => '7.49',
            ],
            [
                'category' => '2',
                'amount_financed_from' => '>$150k',
                'amount_financed_to' => null,
                'term' => 'New to 7 yrs old',
                'rate' => '7.49',
            ],

            [
                'category' => '2',
                'amount_financed_from' => '>$5k - $10k',
                'amount_financed_to' => null,
                'term' => '> 7 years old',
                'rate' => '12.50',
            ],
            [
                'category' => '2',
                'amount_financed_from' => '>$10k - $20k',
                'amount_financed_to' => null,
                'term' => '> 7 years old',
                'rate' => '8.75',
            ],
            [
                'category' => '2',
                'amount_financed_from' => '>$20k - $55k',
                'amount_financed_to' => null,
                'term' => '> 7 years old',
                'rate' => '7.60',
            ],
            [
                'category' => '2',
                'amount_financed_from' => '>$55k - $150k',
                'amount_financed_to' => null,
                'term' => '> 7 years old',
                'rate' => '7.35',
            ],
            [
                'category' => '2',
                'amount_financed_from' => '>$150k',
                'amount_financed_to' => null,
                'term' => '> 7 years old',
                'rate' => '7.35',
            ],

            [
                'category' => '4',
                'amount_financed_from' => '>$5k - $10k',
                'amount_financed_to' => null,
                'term' => 'New to 7 yrs old',
                'rate' => '7.49',
            ],
            [
                'category' => '4',
                'amount_financed_from' => '>$10k - $20k',
                'amount_financed_to' => null,
                'term' => 'New to 7 yrs old',
                'rate' => '7.49',
            ],
            [
                'category' => '4',
                'amount_financed_from' => '>$20k - $55k',
                'amount_financed_to' => null,
                'term' => 'New to 7 yrs old',
                'rate' => '7.49',
            ],
            [
                'category' => '4',
                'amount_financed_from' => '>$55k - $150k',
                'amount_financed_to' => null,
                'term' => 'New to 7 yrs old',
                'rate' => '7.49',
            ],
            [
                'category' => '4',
                'amount_financed_from' => '>$150k',
                'amount_financed_to' => null,
                'term' => 'New to 7 yrs old',
                'rate' => '7.49',
            ],

            [
                'category' => '4',
                'amount_financed_from' => '>$5k - $10k',
                'amount_financed_to' => null,
                'term' => '> 7 years old',
                'rate' => '13.00',
            ],
            [
                'category' => '4',
                'amount_financed_from' => '>$10k - $20k',
                'amount_financed_to' => null,
                'term' => '> 7 years old',
                'rate' => '9.25',
            ],
            [
                'category' => '4',
                'amount_financed_from' => '>$20k - $55k',
                'amount_financed_to' => null,
                'term' => '> 7 years old',
                'rate' => '7.85',
            ],
            [
                'category' => '4',
                'amount_financed_from' => '>$55k - $150k',
                'amount_financed_to' => null,
                'term' => '> 7 years old',
                'rate' => '7.60',
            ],
            [
                'category' => '4',
                'amount_financed_from' => '>$150k',
                'amount_financed_to' => null,
                'term' => '> 7 years old',
                'rate' => '7.60',
            ],

            [
                'category' => '5',
                'amount_financed_from' => '>$5k - $10k',
                'amount_financed_to' => null,
                'term' => 'new',
                'rate' => '14.00',
            ],
            [
                'category' => '5',
                'amount_financed_from' => '>$10k - $20k',
                'amount_financed_to' => null,
                'term' => 'new',
                'rate' => '9.75',
            ],
            [
                'category' => '5',
                'amount_financed_from' => '>$20k - $55k',
                'amount_financed_to' => null,
                'term' => 'new',
                'rate' => '8.75',
            ],
            [
                'category' => '5',
                'amount_financed_from' => '>$55k - $150k',
                'amount_financed_to' => null,
                'term' => 'new',
                'rate' => '8.60',
            ],
            [
                'category' => '5',
                'amount_financed_from' => '>$150k',
                'amount_financed_to' => null,
                'term' => 'new',
                'rate' => '8.60',
            ],
        ]);
    }
}
