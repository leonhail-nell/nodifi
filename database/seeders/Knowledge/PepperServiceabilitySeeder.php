<?php

declare(strict_types=1);

namespace Database\Seeders\Knowledge;

use App\Models\Knowledge\HemServiceability;
use App\Models\Knowledge\Lender;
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
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 27, 'hem_lender_scale_criteria_id' => 24, 'applicable_hems' => 1262.56, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 27, 'hem_lender_scale_criteria_id' => 25, 'applicable_hems' => 1329.29, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 27, 'hem_lender_scale_criteria_id' => 26, 'applicable_hems' => 1418.43, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 27, 'hem_lender_scale_criteria_id' => 27, 'applicable_hems' => 1573.22, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 27, 'hem_lender_scale_criteria_id' => 28, 'applicable_hems' => 1810.77, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 27, 'hem_lender_scale_criteria_id' => 29, 'applicable_hems' => 2134.73, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 27, 'hem_lender_scale_criteria_id' => 30, 'applicable_hems' => 2433.86, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 27, 'hem_lender_scale_criteria_id' => 31, 'applicable_hems' => 2825.16, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 27, 'hem_lender_scale_criteria_id' => 32, 'applicable_hems' => 2988.18, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 27, 'hem_lender_scale_criteria_id' => 33, 'applicable_hems' => 3195.18, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 27, 'hem_lender_scale_criteria_id' => 34, 'applicable_hems' => 3717.65, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 27, 'hem_lender_scale_criteria_id' => 35, 'applicable_hems' => 4200.65, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 27, 'hem_lender_scale_criteria_id' => 36, 'applicable_hems' => 4427.28, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 1 dependants
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 28, 'hem_lender_scale_criteria_id' => 24, 'applicable_hems' => 1708.89, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 28, 'hem_lender_scale_criteria_id' => 25, 'applicable_hems' => 1776.10, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 28, 'hem_lender_scale_criteria_id' => 26, 'applicable_hems' => 1865.85, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 28, 'hem_lender_scale_criteria_id' => 27, 'applicable_hems' => 2021.76, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 28, 'hem_lender_scale_criteria_id' => 28, 'applicable_hems' => 2261.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 28, 'hem_lender_scale_criteria_id' => 29, 'applicable_hems' => 2587.30, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 28, 'hem_lender_scale_criteria_id' => 30, 'applicable_hems' => 2888.60, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 28, 'hem_lender_scale_criteria_id' => 31, 'applicable_hems' => 3282.67, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 28, 'hem_lender_scale_criteria_id' => 32, 'applicable_hems' => 3446.91, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 28, 'hem_lender_scale_criteria_id' => 33, 'applicable_hems' => 3655.38, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 28, 'hem_lender_scale_criteria_id' => 34, 'applicable_hems' => 4181.58, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 28, 'hem_lender_scale_criteria_id' => 35, 'applicable_hems' => 4668.04, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 28, 'hem_lender_scale_criteria_id' => 36, 'applicable_hems' => 4896.28, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 2 dependants
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 29, 'hem_lender_scale_criteria_id' => 24, 'applicable_hems' => 2167.36, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 29, 'hem_lender_scale_criteria_id' => 25, 'applicable_hems' => 2234.66, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 29, 'hem_lender_scale_criteria_id' => 26, 'applicable_hems' => 2324.53, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 29, 'hem_lender_scale_criteria_id' => 27, 'applicable_hems' => 2480.66, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 29, 'hem_lender_scale_criteria_id' => 28, 'applicable_hems' => 2720.25, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 29, 'hem_lender_scale_criteria_id' => 29, 'applicable_hems' => 3046.98, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 29, 'hem_lender_scale_criteria_id' => 30, 'applicable_hems' => 3348.71, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 29, 'hem_lender_scale_criteria_id' => 31, 'applicable_hems' => 3743.35, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 29, 'hem_lender_scale_criteria_id' => 32, 'applicable_hems' => 3907.76, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 29, 'hem_lender_scale_criteria_id' => 33, 'applicable_hems' => 4116.54, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 29, 'hem_lender_scale_criteria_id' => 34, 'applicable_hems' => 4643.47, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 29, 'hem_lender_scale_criteria_id' => 35, 'applicable_hems' => 5130.62, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 29, 'hem_lender_scale_criteria_id' => 36, 'applicable_hems' => 5359.16, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 3 dependants
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 30, 'hem_lender_scale_criteria_id' => 24, 'applicable_hems' => 2626.69, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 30, 'hem_lender_scale_criteria_id' => 25, 'applicable_hems' => 2693.21, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 30, 'hem_lender_scale_criteria_id' => 26, 'applicable_hems' => 2783.21, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 30, 'hem_lender_scale_criteria_id' => 27, 'applicable_hems' => 2939.56, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 30, 'hem_lender_scale_criteria_id' => 28, 'applicable_hems' => 3179.45, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 30, 'hem_lender_scale_criteria_id' => 29, 'applicable_hems' => 3506.66, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 30, 'hem_lender_scale_criteria_id' => 30, 'applicable_hems' => 3808.78, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 30, 'hem_lender_scale_criteria_id' => 31, 'applicable_hems' => 4203.98, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 30, 'hem_lender_scale_criteria_id' => 32, 'applicable_hems' => 4368.65, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 30, 'hem_lender_scale_criteria_id' => 33, 'applicable_hems' => 4577.69, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 30, 'hem_lender_scale_criteria_id' => 34, 'applicable_hems' => 5105.36, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 30, 'hem_lender_scale_criteria_id' => 35, 'applicable_hems' => 5593.16, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 30, 'hem_lender_scale_criteria_id' => 36, 'applicable_hems' => 5822.05, 'created_at' => Date::now(), 'updated_at' => Date::now()],
        ]);
    }

    private function seedJointApplicant()
    {
        $this->command->info('Seeding Pepper joint applicant serviceability data.');

        HemServiceability::insert([
            // 0 dependants
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 31, 'hem_lender_scale_criteria_id' => 24, 'applicable_hems' => 2357.81, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 31, 'hem_lender_scale_criteria_id' => 25, 'applicable_hems' => 2424.72, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 31, 'hem_lender_scale_criteria_id' => 26, 'applicable_hems' => 2514.11, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 31, 'hem_lender_scale_criteria_id' => 27, 'applicable_hems' => 2669.29, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 31, 'hem_lender_scale_criteria_id' => 28, 'applicable_hems' => 2907.49, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 31, 'hem_lender_scale_criteria_id' => 29, 'applicable_hems' => 3232.36, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 31, 'hem_lender_scale_criteria_id' => 30, 'applicable_hems' => 3532.36, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 31, 'hem_lender_scale_criteria_id' => 31, 'applicable_hems' => 3924.74, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 31, 'hem_lender_scale_criteria_id' => 32, 'applicable_hems' => 4088.20, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 31, 'hem_lender_scale_criteria_id' => 33, 'applicable_hems' => 4295.76, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 31, 'hem_lender_scale_criteria_id' => 34, 'applicable_hems' => 4819.71, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 31, 'hem_lender_scale_criteria_id' => 35, 'applicable_hems' => 5304.04, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 31, 'hem_lender_scale_criteria_id' => 36, 'applicable_hems' => 5531.24, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 1 dependants
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 32, 'hem_lender_scale_criteria_id' => 24, 'applicable_hems' => 2721.81, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 32, 'hem_lender_scale_criteria_id' => 25, 'applicable_hems' => 2789.15, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 32, 'hem_lender_scale_criteria_id' => 26, 'applicable_hems' => 2878.50, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 32, 'hem_lender_scale_criteria_id' => 27, 'applicable_hems' => 3033.59, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 32, 'hem_lender_scale_criteria_id' => 28, 'applicable_hems' => 3271.67, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 32, 'hem_lender_scale_criteria_id' => 29, 'applicable_hems' => 3596.36, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 32, 'hem_lender_scale_criteria_id' => 30, 'applicable_hems' => 3896.14, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 32, 'hem_lender_scale_criteria_id' => 31, 'applicable_hems' => 4288.31, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 32, 'hem_lender_scale_criteria_id' => 32, 'applicable_hems' => 4451.68, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 32, 'hem_lender_scale_criteria_id' => 33, 'applicable_hems' => 4659.11, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 32, 'hem_lender_scale_criteria_id' => 34, 'applicable_hems' => 5182.71, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 32, 'hem_lender_scale_criteria_id' => 35, 'applicable_hems' => 5666.79, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 32, 'hem_lender_scale_criteria_id' => 36, 'applicable_hems' => 5893.85, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 2 dependants
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 33, 'hem_lender_scale_criteria_id' => 24, 'applicable_hems' => 3025.14, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 33, 'hem_lender_scale_criteria_id' => 25, 'applicable_hems' => 3091.92, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 33, 'hem_lender_scale_criteria_id' => 26, 'applicable_hems' => 3181.10, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 33, 'hem_lender_scale_criteria_id' => 27, 'applicable_hems' => 3336.02, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 33, 'hem_lender_scale_criteria_id' => 28, 'applicable_hems' => 3573.70, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 33, 'hem_lender_scale_criteria_id' => 29, 'applicable_hems' => 3897.92, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 33, 'hem_lender_scale_criteria_id' => 30, 'applicable_hems' => 4197.27, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 33, 'hem_lender_scale_criteria_id' => 31, 'applicable_hems' => 4588.87, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 33, 'hem_lender_scale_criteria_id' => 32, 'applicable_hems' => 4752.02, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 33, 'hem_lender_scale_criteria_id' => 33, 'applicable_hems' => 4959.15, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 33, 'hem_lender_scale_criteria_id' => 34, 'applicable_hems' => 5481.97, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 33, 'hem_lender_scale_criteria_id' => 35, 'applicable_hems' => 5965.31, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 33, 'hem_lender_scale_criteria_id' => 36, 'applicable_hems' => 6192.07, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 3 dependants
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 34, 'hem_lender_scale_criteria_id' => 24, 'applicable_hems' => 3276.48, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 34, 'hem_lender_scale_criteria_id' => 25, 'applicable_hems' => 3343.25, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 34, 'hem_lender_scale_criteria_id' => 26, 'applicable_hems' => 3432.13, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 34, 'hem_lender_scale_criteria_id' => 27, 'applicable_hems' => 3587.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 34, 'hem_lender_scale_criteria_id' => 28, 'applicable_hems' => 3824.69, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 34, 'hem_lender_scale_criteria_id' => 29, 'applicable_hems' => 4148.86, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 34, 'hem_lender_scale_criteria_id' => 30, 'applicable_hems' => 4448.17, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 34, 'hem_lender_scale_criteria_id' => 31, 'applicable_hems' => 4839.68, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 34, 'hem_lender_scale_criteria_id' => 32, 'applicable_hems' => 5002.83, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 34, 'hem_lender_scale_criteria_id' => 33, 'applicable_hems' => 5209.97, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 34, 'hem_lender_scale_criteria_id' => 34, 'applicable_hems' => 5732.70, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 34, 'hem_lender_scale_criteria_id' => 35, 'applicable_hems' => 6215.99, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PEPPER, 'hem_lender_family_situation_id' => 34, 'hem_lender_scale_criteria_id' => 36, 'applicable_hems' => 6442.76, 'created_at' => Date::now(), 'updated_at' => Date::now()],
        ]);
    }
}
