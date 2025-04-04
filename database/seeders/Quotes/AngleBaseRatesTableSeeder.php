<?php

namespace Database\Seeders\Quotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AngleBaseRatesTableSeeder extends Seeder
{
    public function run()
    {
        DB::connection('quotes')->table('angle_base_rates')->truncate();
        DB::connection('quotes')->table('angle_base_rates')->insert([
            [
                'asset_category' => 'MV & Primary (Property Owner)',
                'age' => 'ABN >2 - EOT 10',
                'rate' => 7.99,
            ],
            [
                'asset_category' => 'MV & Primary (Property Owner)',
                'age' => 'ABN >2 - EOT 15',
                'rate' => 9.95,
            ],
            [
                'asset_category' => 'MV & Primary (Property Owner)',
                'age' => 'ABN >2 - EOT 20',
                'rate' => 10.95,
            ],
            [
                'asset_category' => 'MV & Primary (Property Owner)',
                'age' => 'ABN < 2 - EOT 15',
                'rate' => 12.95,
            ],
            [
                'asset_category' => 'MV & Primary (Property Owner)',
                'age' => 'A+ Rate',
                'rate' => 7.49,
            ],
            [
                'asset_category' => 'MV & Primary (Property Owner)',
                'age' => 'Birthday Special',
                'rate' => 6.99,
            ],
            [
                'asset_category' => 'MV & Primary (Property Owner)',
                'age' => 'ABN >2years, <1 or no GST',
                'rate' => 11.95,
            ],

            [
                'asset_category' => 'MV & Primary (Non Property Owner)',
                'age' => 'ABN >2 - EOT 10',
                'rate' => 10.25,
            ],
            [
                'asset_category' => 'MV & Primary (Non Property Owner)',
                'age' => 'ABN >2 - EOT 15',
                'rate' => 11.25,
            ],
            [
                'asset_category' => 'MV & Primary (Non Property Owner)',
                'age' => 'ABN >2 - EOT 20',
                'rate' => 16.95,
            ],
            [
                'asset_category' => 'MV & Primary (Non Property Owner)',
                'age' => 'ABN < 2 - EOT 15',
                'rate' => 16.95,
            ],
            [
                'asset_category' => 'MV & Primary (Non Property Owner)',
                'age' => 'A+ Rate',
                'rate' => 0,
            ],
            [
                'asset_category' => 'MV & Primary (Non Property Owner)',
                'age' => 'Birthday Special',
                'rate' => 0,
            ],
            [
                'asset_category' => 'MV & Primary (Non Property Owner)',
                'age' => 'ABN >2years, <1 or no GST',
                'rate' => 16.95,
            ],

            [
                'asset_category' => 'Secondary (Property Owner)',
                'age' => 'ABN >2 - EOT 10',
                'rate' => 10.45,
            ],
            [
                'asset_category' => 'Secondary (Property Owner)',
                'age' => 'ABN >2 - EOT 15',
                'rate' => 0,
            ],
            [
                'asset_category' => 'Secondary (Property Owner)',
                'age' => 'ABN >2 - EOT 20',
                'rate' => 0,
            ],
            [
                'asset_category' => 'Secondary (Property Owner)',
                'age' => 'ABN < 2 - EOT 15',
                'rate' => 12.95,
            ],
            [
                'asset_category' => 'Secondary (Property Owner)',
                'age' => 'A+ Rate',
                'rate' => 0,
            ],
            [
                'asset_category' => 'Secondary (Property Owner)',
                'age' => 'Birthday Special',
                'rate' => 0,
            ],
            [
                'asset_category' => 'Secondary (Property Owner)',
                'age' => 'ABN >2years, <1 or no GST',
                'rate' => 11.95,
            ],

            [
                'asset_category' => 'Secondary (Non Property Owner)',
                'age' => 'ABN >2 - EOT 10',
                'rate' => 11.25,
            ],
            [
                'asset_category' => 'Secondary (Non Property Owner)',
                'age' => 'ABN >2 - EOT 15',
                'rate' => 0,
            ],
            [
                'asset_category' => 'Secondary (Non Property Owner)',
                'age' => 'ABN >2 - EOT 20',
                'rate' => 0,
            ],
            [
                'asset_category' => 'Secondary (Non Property Owner)',
                'age' => 'ABN < 2 - EOT 15',
                'rate' => 16.95,
            ],
            [
                'asset_category' => 'Secondary (Non Property Owner)',
                'age' => 'A+ Rate',
                'rate' => 0,
            ],
            [
                'asset_category' => 'Secondary (Non Property Owner)',
                'age' => 'Birthday Special',
                'rate' => 0,
            ],
            [
                'asset_category' => 'Secondary (Non Property Owner)',
                'age' => 'ABN >2years, <1 or no GST',
                'rate' => 16.95,
            ],

            [
                'asset_category' => 'Tertiary (Property Owner)',
                'age' => 'ABN >2 - EOT 10',
                'rate' => 12.95,
            ],
            [
                'asset_category' => 'Tertiary (Property Owner)',
                'age' => 'ABN >2 - EOT 15',
                'rate' => 0,
            ],
            [
                'asset_category' => 'Tertiary (Property Owner)',
                'age' => 'ABN >2 - EOT 20',
                'rate' => 0,
            ],
            [
                'asset_category' => 'Tertiary (Property Owner)',
                'age' => 'ABN < 2 - EOT 15',
                'rate' => 12.95,
            ],
            [
                'asset_category' => 'Tertiary (Property Owner)',
                'age' => 'A+ Rate',
                'rate' => 0,
            ],
            [
                'asset_category' => 'Tertiary (Property Owner)',
                'age' => 'Birthday Special',
                'rate' => 0,
            ],
            [
                'asset_category' => 'Tertiary (Property Owner)',
                'age' => 'ABN >2years, <1 or no GST',
                'rate' => 11.95,
            ],

            [
                'asset_category' => 'Tertiary (Non Property Owner)',
                'age' => 'ABN >2 - EOT 10',
                'rate' => 16.95,
            ],
            [
                'asset_category' => 'Tertiary (Non Property Owner)',
                'age' => 'ABN >2 - EOT 15',
                'rate' => 0,
            ],
            [
                'asset_category' => 'Tertiary (Non Property Owner)',
                'age' => 'ABN >2 - EOT 20',
                'rate' => 0,
            ],
            [
                'asset_category' => 'Tertiary (Non Property Owner)',
                'age' => 'ABN < 2 - EOT 15',
                'rate' => 16.95,
            ],
            [
                'asset_category' => 'Tertiary (Non Property Owner)',
                'age' => 'A+ Rate',
                'rate' => 0,
            ],
            [
                'asset_category' => 'Tertiary (Non Property Owner)',
                'age' => 'Birthday Special',
                'rate' => 0,
            ],
            [
                'asset_category' => 'Tertiary (Non Property Owner)',
                'age' => 'ABN >2years, <1 or no GST',
                'rate' => 16.95,
            ],
        ]);
    }
}
