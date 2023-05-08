<?php

namespace Database\Seeders\Hems;

use App\Models\Central\HemServiceability;
use App\Models\Central\Lender;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Date;

class PepperServiceabilitySeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Pepper serviceability data.');

        $this->seedSingleApplicant();
        $this->seedJointApplicant();
    }

    private function seedSingleApplicant()
    {
        $this->command->info('Seeding Pepper single applicant serviceability data.');

        HemServiceability::insert([
            // 0 dependants
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 27, 'hem_lender_scale_criteria_id' => 24, 'applicable_hems' => 1228.98, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 27, 'hem_lender_scale_criteria_id' => 25, 'applicable_hems' => 1318.61, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 27, 'hem_lender_scale_criteria_id' => 26, 'applicable_hems' => 1480.08, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 27, 'hem_lender_scale_criteria_id' => 27, 'applicable_hems' => 1688.54, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 27, 'hem_lender_scale_criteria_id' => 28, 'applicable_hems' => 2008.51, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 27, 'hem_lender_scale_criteria_id' => 29, 'applicable_hems' => 2224.90, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 27, 'hem_lender_scale_criteria_id' => 30, 'applicable_hems' => 2636.80, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 27, 'hem_lender_scale_criteria_id' => 31, 'applicable_hems' => 2805.31, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 27, 'hem_lender_scale_criteria_id' => 32, 'applicable_hems' => 2971.36, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 27, 'hem_lender_scale_criteria_id' => 33, 'applicable_hems' => 3451.02, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 27, 'hem_lender_scale_criteria_id' => 34, 'applicable_hems' => 3917.47, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 27, 'hem_lender_scale_criteria_id' => 35, 'applicable_hems' => 4158.17, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 27, 'hem_lender_scale_criteria_id' => 36, 'applicable_hems' => 4158.17, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 1 dependants
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 28, 'hem_lender_scale_criteria_id' => 24, 'applicable_hems' => 1630.17, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 28, 'hem_lender_scale_criteria_id' => 25, 'applicable_hems' => 1719.66, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 28, 'hem_lender_scale_criteria_id' => 26, 'applicable_hems' => 1880.86, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 28, 'hem_lender_scale_criteria_id' => 27, 'applicable_hems' => 2088.97, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 28, 'hem_lender_scale_criteria_id' => 28, 'applicable_hems' => 2408.42, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 28, 'hem_lender_scale_criteria_id' => 29, 'applicable_hems' => 2624.45, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 28, 'hem_lender_scale_criteria_id' => 30, 'applicable_hems' => 3035.68, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 28, 'hem_lender_scale_criteria_id' => 31, 'applicable_hems' => 3203.91, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 28, 'hem_lender_scale_criteria_id' => 32, 'applicable_hems' => 3369.68, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 28, 'hem_lender_scale_criteria_id' => 33, 'applicable_hems' => 3848.55, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 28, 'hem_lender_scale_criteria_id' => 34, 'applicable_hems' => 4314.23, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 28, 'hem_lender_scale_criteria_id' => 35, 'applicable_hems' => 4554.53, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 28, 'hem_lender_scale_criteria_id' => 36, 'applicable_hems' => 4554.53, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 2 dependants
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 29, 'hem_lender_scale_criteria_id' => 24, 'applicable_hems' => 2020.71, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 29, 'hem_lender_scale_criteria_id' => 25, 'applicable_hems' => 2110.15, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 29, 'hem_lender_scale_criteria_id' => 26, 'applicable_hems' => 2271.26, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 29, 'hem_lender_scale_criteria_id' => 27, 'applicable_hems' => 2479.25, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 29, 'hem_lender_scale_criteria_id' => 28, 'applicable_hems' => 2798.52, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 29, 'hem_lender_scale_criteria_id' => 29, 'applicable_hems' => 3014.42, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 29, 'hem_lender_scale_criteria_id' => 30, 'applicable_hems' => 3425.42, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 29, 'hem_lender_scale_criteria_id' => 31, 'applicable_hems' => 3593.55, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 29, 'hem_lender_scale_criteria_id' => 32, 'applicable_hems' => 3759.23, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 29, 'hem_lender_scale_criteria_id' => 33, 'applicable_hems' => 4237.83, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 29, 'hem_lender_scale_criteria_id' => 34, 'applicable_hems' => 4703.24, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 29, 'hem_lender_scale_criteria_id' => 35, 'applicable_hems' => 4943.41, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 29, 'hem_lender_scale_criteria_id' => 36, 'applicable_hems' => 4943.41, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 3 dependants
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 30, 'hem_lender_scale_criteria_id' => 24, 'applicable_hems' => 2403.12, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 30, 'hem_lender_scale_criteria_id' => 25, 'applicable_hems' => 2492.22, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 30, 'hem_lender_scale_criteria_id' => 26, 'applicable_hems' => 2652.72, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 30, 'hem_lender_scale_criteria_id' => 27, 'applicable_hems' => 2859.93, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 30, 'hem_lender_scale_criteria_id' => 28, 'applicable_hems' => 3178.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 30, 'hem_lender_scale_criteria_id' => 29, 'applicable_hems' => 3393.09, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 30, 'hem_lender_scale_criteria_id' => 30, 'applicable_hems' => 3802.54, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 30, 'hem_lender_scale_criteria_id' => 31, 'applicable_hems' => 3970.04, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 30, 'hem_lender_scale_criteria_id' => 32, 'applicable_hems' => 4135.10, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 30, 'hem_lender_scale_criteria_id' => 33, 'applicable_hems' => 4611.90, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 30, 'hem_lender_scale_criteria_id' => 34, 'applicable_hems' => 5075.56, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 30, 'hem_lender_scale_criteria_id' => 35, 'applicable_hems' => 5314.83, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 30, 'hem_lender_scale_criteria_id' => 36, 'applicable_hems' => 5314.83, 'created_at' => Date::now(), 'updated_at' => Date::now()],
        ]);
    }

    private function seedJointApplicant()
    {
        $this->command->info('Seeding Pepper joint applicant serviceability data.');

        HemServiceability::insert([
            // 0 dependants
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 31, 'hem_lender_scale_criteria_id' => 24, 'applicable_hems' => 2208.58, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 31, 'hem_lender_scale_criteria_id' => 25, 'applicable_hems' => 2297.88, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 31, 'hem_lender_scale_criteria_id' => 26, 'applicable_hems' => 2458.73, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 31, 'hem_lender_scale_criteria_id' => 27, 'applicable_hems' => 2666.39, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 31, 'hem_lender_scale_criteria_id' => 28, 'applicable_hems' => 2985.14, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 31, 'hem_lender_scale_criteria_id' => 29, 'applicable_hems' => 3200.70, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 31, 'hem_lender_scale_criteria_id' => 30, 'applicable_hems' => 3611.04, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 31, 'hem_lender_scale_criteria_id' => 31, 'applicable_hems' => 3778.90, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 31, 'hem_lender_scale_criteria_id' => 32, 'applicable_hems' => 3944.32, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 31, 'hem_lender_scale_criteria_id' => 33, 'applicable_hems' => 4422.15, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 31, 'hem_lender_scale_criteria_id' => 34, 'applicable_hems' => 4886.82, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 31, 'hem_lender_scale_criteria_id' => 35, 'applicable_hems' => 5126.60, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 31, 'hem_lender_scale_criteria_id' => 36, 'applicable_hems' => 5126.60, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 1 dependants
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 32, 'hem_lender_scale_criteria_id' => 24, 'applicable_hems' => 2507.36, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 32, 'hem_lender_scale_criteria_id' => 25, 'applicable_hems' => 2596.36, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 32, 'hem_lender_scale_criteria_id' => 26, 'applicable_hems' => 2756.69, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 32, 'hem_lender_scale_criteria_id' => 27, 'applicable_hems' => 2963.67, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 32, 'hem_lender_scale_criteria_id' => 28, 'applicable_hems' => 3281.38, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 32, 'hem_lender_scale_criteria_id' => 29, 'applicable_hems' => 3496.24, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 32, 'hem_lender_scale_criteria_id' => 30, 'applicable_hems' => 3905.23, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 32, 'hem_lender_scale_criteria_id' => 31, 'applicable_hems' => 4072.55, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 32, 'hem_lender_scale_criteria_id' => 32, 'applicable_hems' => 4237.43, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 32, 'hem_lender_scale_criteria_id' => 33, 'applicable_hems' => 4713.70, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 32, 'hem_lender_scale_criteria_id' => 34, 'applicable_hems' => 5176.85, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 32, 'hem_lender_scale_criteria_id' => 35, 'applicable_hems' => 5415.85, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 32, 'hem_lender_scale_criteria_id' => 36, 'applicable_hems' => 5415.85, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 2 dependants
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 33, 'hem_lender_scale_criteria_id' => 24, 'applicable_hems' => 2763.55, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 33, 'hem_lender_scale_criteria_id' => 25, 'applicable_hems' => 2852.77, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 33, 'hem_lender_scale_criteria_id' => 26, 'applicable_hems' => 3013.49, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 33, 'hem_lender_scale_criteria_id' => 27, 'applicable_hems' => 3220.98, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 33, 'hem_lender_scale_criteria_id' => 28, 'applicable_hems' => 3539.47, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 33, 'hem_lender_scale_criteria_id' => 29, 'applicable_hems' => 3754.86, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 33, 'hem_lender_scale_criteria_id' => 30, 'applicable_hems' => 4164.86, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 33, 'hem_lender_scale_criteria_id' => 31, 'applicable_hems' => 4332.59, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 33, 'hem_lender_scale_criteria_id' => 32, 'applicable_hems' => 4497.88, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 33, 'hem_lender_scale_criteria_id' => 33, 'applicable_hems' => 4975.31, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 33, 'hem_lender_scale_criteria_id' => 34, 'applicable_hems' => 5439.60, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 33, 'hem_lender_scale_criteria_id' => 35, 'applicable_hems' => 5679.19, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 33, 'hem_lender_scale_criteria_id' => 36, 'applicable_hems' => 5679.19, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 3 dependants
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 34, 'hem_lender_scale_criteria_id' => 24, 'applicable_hems' => 3031.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 34, 'hem_lender_scale_criteria_id' => 25, 'applicable_hems' => 3100.79, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 34, 'hem_lender_scale_criteria_id' => 26, 'applicable_hems' => 3260.65, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 34, 'hem_lender_scale_criteria_id' => 27, 'applicable_hems' => 3467.03, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 34, 'hem_lender_scale_criteria_id' => 28, 'applicable_hems' => 3783.81, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 34, 'hem_lender_scale_criteria_id' => 29, 'applicable_hems' => 3998.04, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 34, 'hem_lender_scale_criteria_id' => 30, 'applicable_hems' => 4405.84, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 34, 'hem_lender_scale_criteria_id' => 31, 'applicable_hems' => 4572.67, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 34, 'hem_lender_scale_criteria_id' => 32, 'applicable_hems' => 4737.07, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 34, 'hem_lender_scale_criteria_id' => 33, 'applicable_hems' => 5211.94, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 34, 'hem_lender_scale_criteria_id' => 34, 'applicable_hems' => 5673.74, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 34, 'hem_lender_scale_criteria_id' => 35, 'applicable_hems' => 5912.04, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 34, 'hem_lender_scale_criteria_id' => 36, 'applicable_hems' => 5912.04, 'created_at' => Date::now(), 'updated_at' => Date::now()],
        ]);
    }
}
