<?php

namespace Database\Seeders\Hems;

use App\Models\Central\HemServiceability;
use App\Models\Central\Lender;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Date;

class PlentiServiceabilitySeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Plenti serviceability data.');

        $this->seedSingleApplicant();
        $this->seedJointApplicant();
    }

    private function seedSingleApplicant()
    {
        $this->command->info('Seeding Plenti single applicant serviceability data.');

        HemServiceability::insert([
            // ACT
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 19, 'hem_lender_scale_criteria_id' => 16, 'applicable_hems' => 1374.15, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 20, 'hem_lender_scale_criteria_id' => 16, 'applicable_hems' => 1690.10, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 21, 'hem_lender_scale_criteria_id' => 16, 'applicable_hems' => 2094.21, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 22, 'hem_lender_scale_criteria_id' => 16, 'applicable_hems' => 2228.05, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // NSW
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 19, 'hem_lender_scale_criteria_id' => 17, 'applicable_hems' => 1314.27, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 20, 'hem_lender_scale_criteria_id' => 17, 'applicable_hems' => 1630.20, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 21, 'hem_lender_scale_criteria_id' => 17, 'applicable_hems' => 2034.03, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 22, 'hem_lender_scale_criteria_id' => 17, 'applicable_hems' => 2167.98, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // NT
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 19, 'hem_lender_scale_criteria_id' => 18, 'applicable_hems' => 1306.21, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 20, 'hem_lender_scale_criteria_id' => 18, 'applicable_hems' => 1622.13, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 21, 'hem_lender_scale_criteria_id' => 18, 'applicable_hems' => 2025.93, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 22, 'hem_lender_scale_criteria_id' => 18, 'applicable_hems' => 2159.89, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // QLD
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 19, 'hem_lender_scale_criteria_id' => 19, 'applicable_hems' => 1306.21, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 20, 'hem_lender_scale_criteria_id' => 19, 'applicable_hems' => 1622.13, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 21, 'hem_lender_scale_criteria_id' => 19, 'applicable_hems' => 2025.93, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 22, 'hem_lender_scale_criteria_id' => 19, 'applicable_hems' => 2159.89, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // SA
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 19, 'hem_lender_scale_criteria_id' => 20, 'applicable_hems' => 1192.05, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 20, 'hem_lender_scale_criteria_id' => 20, 'applicable_hems' => 1507.93, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 21, 'hem_lender_scale_criteria_id' => 20, 'applicable_hems' => 1911.19, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 22, 'hem_lender_scale_criteria_id' => 20, 'applicable_hems' => 2045.38, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // TAS
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 19, 'hem_lender_scale_criteria_id' => 21, 'applicable_hems' => 1336.68, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 20, 'hem_lender_scale_criteria_id' => 21, 'applicable_hems' => 1652.62, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 21, 'hem_lender_scale_criteria_id' => 21, 'applicable_hems' => 2056.56, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 22, 'hem_lender_scale_criteria_id' => 21, 'applicable_hems' => 2190.46, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // VIC
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 19, 'hem_lender_scale_criteria_id' => 22, 'applicable_hems' => 1226.54, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 20, 'hem_lender_scale_criteria_id' => 22, 'applicable_hems' => 1542.43, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 21, 'hem_lender_scale_criteria_id' => 22, 'applicable_hems' => 1945.86, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 22, 'hem_lender_scale_criteria_id' => 22, 'applicable_hems' => 2079.98, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // WA
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 19, 'hem_lender_scale_criteria_id' => 23, 'applicable_hems' => 1313.14, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 20, 'hem_lender_scale_criteria_id' => 23, 'applicable_hems' => 1629.07, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 21, 'hem_lender_scale_criteria_id' => 23, 'applicable_hems' => 2032.90, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 22, 'hem_lender_scale_criteria_id' => 23, 'applicable_hems' => 2166.85, 'created_at' => Date::now(), 'updated_at' => Date::now()],
        ]);
    }

    private function seedJointApplicant()
    {
        $this->command->info('Seeding Plenti joint applicant serviceability data.');

        HemServiceability::insert([
            // ACT
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 23, 'hem_lender_scale_criteria_id' => 16, 'applicable_hems' => 2528.60, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 24, 'hem_lender_scale_criteria_id' => 16, 'applicable_hems' => 3120.32, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 25, 'hem_lender_scale_criteria_id' => 16, 'applicable_hems' => 3712.69, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 26, 'hem_lender_scale_criteria_id' => 16, 'applicable_hems' => 3886.89, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // NSW
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 23, 'hem_lender_scale_criteria_id' => 17, 'applicable_hems' => 2468.53, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 24, 'hem_lender_scale_criteria_id' => 17, 'applicable_hems' => 3060.36, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 25, 'hem_lender_scale_criteria_id' => 17, 'applicable_hems' => 3652.66, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 26, 'hem_lender_scale_criteria_id' => 17, 'applicable_hems' => 3827.30, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // NT
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 23, 'hem_lender_scale_criteria_id' => 18, 'applicable_hems' => 2460.44, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 24, 'hem_lender_scale_criteria_id' => 18, 'applicable_hems' => 3052.29, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 25, 'hem_lender_scale_criteria_id' => 18, 'applicable_hems' => 3644.58, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 26, 'hem_lender_scale_criteria_id' => 18, 'applicable_hems' => 3819.28, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // QLD
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 23, 'hem_lender_scale_criteria_id' => 19, 'applicable_hems' => 2460.44, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 24, 'hem_lender_scale_criteria_id' => 19, 'applicable_hems' => 3052.29, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 25, 'hem_lender_scale_criteria_id' => 19, 'applicable_hems' => 3644.58, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 26, 'hem_lender_scale_criteria_id' => 19, 'applicable_hems' => 3819.28, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // SA
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 23, 'hem_lender_scale_criteria_id' => 20, 'applicable_hems' => 2345.92, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 24, 'hem_lender_scale_criteria_id' => 20, 'applicable_hems' => 2937.99, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 25, 'hem_lender_scale_criteria_id' => 20, 'applicable_hems' => 3530.13, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 26, 'hem_lender_scale_criteria_id' => 20, 'applicable_hems' => 3705.69, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // TAS
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 23, 'hem_lender_scale_criteria_id' => 21, 'applicable_hems' => 2491.01, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 24, 'hem_lender_scale_criteria_id' => 21, 'applicable_hems' => 3082.81, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 25, 'hem_lender_scale_criteria_id' => 21, 'applicable_hems' => 3675.13, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 26, 'hem_lender_scale_criteria_id' => 21, 'applicable_hems' => 3849.61, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // VIC
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 23, 'hem_lender_scale_criteria_id' => 22, 'applicable_hems' => 2380.52, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 24, 'hem_lender_scale_criteria_id' => 22, 'applicable_hems' => 2972.52, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 25, 'hem_lender_scale_criteria_id' => 22, 'applicable_hems' => 3564.70, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 26, 'hem_lender_scale_criteria_id' => 22, 'applicable_hems' => 3740.01, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // WA
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 23, 'hem_lender_scale_criteria_id' => 23, 'applicable_hems' => 2467.40, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 24, 'hem_lender_scale_criteria_id' => 23, 'applicable_hems' => 3059.24, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 25, 'hem_lender_scale_criteria_id' => 23, 'applicable_hems' => 3651.53, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 26, 'hem_lender_scale_criteria_id' => 23, 'applicable_hems' => 3826.18, 'created_at' => Date::now(), 'updated_at' => Date::now()],
        ]);
    }
}
