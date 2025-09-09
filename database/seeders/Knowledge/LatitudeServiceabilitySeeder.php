<?php

declare(strict_types=1);

namespace Database\Seeders\Knowledge;

use App\Models\Knowledge\HemServiceability;
use App\Models\Knowledge\Lender;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Date;

class LatitudeServiceabilitySeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Latitude serviceability data.');

        $this->seedSingleApplicant();
        $this->seedJointApplicant();
    }

    private function seedSingleApplicant()
    {
        $this->command->info('Seeding Latitude single applicant serviceability data.');

        HemServiceability::insert([
            // 0 dependants
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 35, 'hem_lender_scale_criteria_id' => 37, 'applicable_hems' => 1883.44, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 35, 'hem_lender_scale_criteria_id' => 38, 'applicable_hems' => 1883.44, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 35, 'hem_lender_scale_criteria_id' => 39, 'applicable_hems' => 1883.44, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 35, 'hem_lender_scale_criteria_id' => 40, 'applicable_hems' => 1883.44, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 35, 'hem_lender_scale_criteria_id' => 41, 'applicable_hems' => 1883.44, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 35, 'hem_lender_scale_criteria_id' => 42, 'applicable_hems' => 1883.44, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 35, 'hem_lender_scale_criteria_id' => 43, 'applicable_hems' => 2220.40, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 35, 'hem_lender_scale_criteria_id' => 44, 'applicable_hems' => 2531.36, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 35, 'hem_lender_scale_criteria_id' => 45, 'applicable_hems' => 2939.04, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 35, 'hem_lender_scale_criteria_id' => 46, 'applicable_hems' => 3108.56, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 35, 'hem_lender_scale_criteria_id' => 47, 'applicable_hems' => 3323.84, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 35, 'hem_lender_scale_criteria_id' => 48, 'applicable_hems' => 3866.72, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 35, 'hem_lender_scale_criteria_id' => 49, 'applicable_hems' => 4369.04, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 35, 'hem_lender_scale_criteria_id' => 50, 'applicable_hems' => 4605.12, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 35, 'hem_lender_scale_criteria_id' => 51, 'applicable_hems' => 4605.12, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 1 dependants
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 36, 'hem_lender_scale_criteria_id' => 37, 'applicable_hems' => 1777.36, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 36, 'hem_lender_scale_criteria_id' => 38, 'applicable_hems' => 1777.36, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 36, 'hem_lender_scale_criteria_id' => 39, 'applicable_hems' => 1848.08, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 36, 'hem_lender_scale_criteria_id' => 40, 'applicable_hems' => 1940.64, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 36, 'hem_lender_scale_criteria_id' => 41, 'applicable_hems' => 2102.88, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 36, 'hem_lender_scale_criteria_id' => 42, 'applicable_hems' => 2352.48, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 36, 'hem_lender_scale_criteria_id' => 43, 'applicable_hems' => 2691.52, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 36, 'hem_lender_scale_criteria_id' => 44, 'applicable_hems' => 3004.56, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 36, 'hem_lender_scale_criteria_id' => 45, 'applicable_hems' => 3414.32, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 36, 'hem_lender_scale_criteria_id' => 46, 'applicable_hems' => 3584.88, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 36, 'hem_lender_scale_criteria_id' => 47, 'applicable_hems' => 3802.24, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 36, 'hem_lender_scale_criteria_id' => 48, 'applicable_hems' => 4349.28, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 36, 'hem_lender_scale_criteria_id' => 49, 'applicable_hems' => 4855.76, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 36, 'hem_lender_scale_criteria_id' => 50, 'applicable_hems' => 5092.88, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 36, 'hem_lender_scale_criteria_id' => 51, 'applicable_hems' => 5092.88, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 2 dependants
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 37, 'hem_lender_scale_criteria_id' => 37, 'applicable_hems' => 2254.72, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 37, 'hem_lender_scale_criteria_id' => 38, 'applicable_hems' => 2254.72, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 37, 'hem_lender_scale_criteria_id' => 39, 'applicable_hems' => 2324.40, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 37, 'hem_lender_scale_criteria_id' => 40, 'applicable_hems' => 2418.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 37, 'hem_lender_scale_criteria_id' => 41, 'applicable_hems' => 2580.24, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 37, 'hem_lender_scale_criteria_id' => 42, 'applicable_hems' => 2829.84, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 37, 'hem_lender_scale_criteria_id' => 43, 'applicable_hems' => 3168.88, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 37, 'hem_lender_scale_criteria_id' => 44, 'applicable_hems' => 3482.96, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 37, 'hem_lender_scale_criteria_id' => 45, 'applicable_hems' => 3893.76, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 37, 'hem_lender_scale_criteria_id' => 46, 'applicable_hems' => 4064.32, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 37, 'hem_lender_scale_criteria_id' => 47, 'applicable_hems' => 4281.68, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 37, 'hem_lender_scale_criteria_id' => 48, 'applicable_hems' => 4829.76, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 37, 'hem_lender_scale_criteria_id' => 49, 'applicable_hems' => 5336.24, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 37, 'hem_lender_scale_criteria_id' => 50, 'applicable_hems' => 5574.40, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 37, 'hem_lender_scale_criteria_id' => 51, 'applicable_hems' => 5574.40, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 3 dependants
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 38, 'hem_lender_scale_criteria_id' => 37, 'applicable_hems' => 2801.76, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 38, 'hem_lender_scale_criteria_id' => 38, 'applicable_hems' => 2801.76, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 38, 'hem_lender_scale_criteria_id' => 39, 'applicable_hems' => 2801.76, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 38, 'hem_lender_scale_criteria_id' => 40, 'applicable_hems' => 2895.36, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 38, 'hem_lender_scale_criteria_id' => 41, 'applicable_hems' => 3057.60, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 38, 'hem_lender_scale_criteria_id' => 42, 'applicable_hems' => 3307.20, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 38, 'hem_lender_scale_criteria_id' => 43, 'applicable_hems' => 3647.28, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 38, 'hem_lender_scale_criteria_id' => 44, 'applicable_hems' => 3961.36, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 38, 'hem_lender_scale_criteria_id' => 45, 'applicable_hems' => 4372.16, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 38, 'hem_lender_scale_criteria_id' => 46, 'applicable_hems' => 4543.76, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 38, 'hem_lender_scale_criteria_id' => 47, 'applicable_hems' => 4761.12, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 38, 'hem_lender_scale_criteria_id' => 48, 'applicable_hems' => 5310.24, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 38, 'hem_lender_scale_criteria_id' => 49, 'applicable_hems' => 5817.76, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 38, 'hem_lender_scale_criteria_id' => 50, 'applicable_hems' => 6055.92, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 38, 'hem_lender_scale_criteria_id' => 51, 'applicable_hems' => 6055.92, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 4 dependants
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 39, 'hem_lender_scale_criteria_id' => 37, 'applicable_hems' => 3108.56, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 39, 'hem_lender_scale_criteria_id' => 38, 'applicable_hems' => 3108.56, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 39, 'hem_lender_scale_criteria_id' => 39, 'applicable_hems' => 3108.56, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 39, 'hem_lender_scale_criteria_id' => 40, 'applicable_hems' => 3233.36, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 39, 'hem_lender_scale_criteria_id' => 41, 'applicable_hems' => 3449.68, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 39, 'hem_lender_scale_criteria_id' => 42, 'applicable_hems' => 3782.48, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 39, 'hem_lender_scale_criteria_id' => 43, 'applicable_hems' => 4123.60, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 39, 'hem_lender_scale_criteria_id' => 44, 'applicable_hems' => 4438.72, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 39, 'hem_lender_scale_criteria_id' => 45, 'applicable_hems' => 4850.56, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 39, 'hem_lender_scale_criteria_id' => 46, 'applicable_hems' => 5022.16, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 39, 'hem_lender_scale_criteria_id' => 47, 'applicable_hems' => 5240.56, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 39, 'hem_lender_scale_criteria_id' => 48, 'applicable_hems' => 5791.76, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 39, 'hem_lender_scale_criteria_id' => 49, 'applicable_hems' => 6301.36, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 39, 'hem_lender_scale_criteria_id' => 50, 'applicable_hems' => 6539.52, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 39, 'hem_lender_scale_criteria_id' => 51, 'applicable_hems' => 6539.52, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 5 dependants
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 40, 'hem_lender_scale_criteria_id' => 37, 'applicable_hems' => 3415.36, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 40, 'hem_lender_scale_criteria_id' => 38, 'applicable_hems' => 3415.36, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 40, 'hem_lender_scale_criteria_id' => 39, 'applicable_hems' => 3415.36, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 40, 'hem_lender_scale_criteria_id' => 40, 'applicable_hems' => 3571.36, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 40, 'hem_lender_scale_criteria_id' => 41, 'applicable_hems' => 3841.76, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 40, 'hem_lender_scale_criteria_id' => 42, 'applicable_hems' => 4257.76, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 40, 'hem_lender_scale_criteria_id' => 43, 'applicable_hems' => 4599.92, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 40, 'hem_lender_scale_criteria_id' => 44, 'applicable_hems' => 4916.08, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 40, 'hem_lender_scale_criteria_id' => 45, 'applicable_hems' => 5328.96, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 40, 'hem_lender_scale_criteria_id' => 46, 'applicable_hems' => 5500.56, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 40, 'hem_lender_scale_criteria_id' => 47, 'applicable_hems' => 5720.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 40, 'hem_lender_scale_criteria_id' => 48, 'applicable_hems' => 6273.28, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 40, 'hem_lender_scale_criteria_id' => 49, 'applicable_hems' => 6784.96, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 40, 'hem_lender_scale_criteria_id' => 50, 'applicable_hems' => 7023.12, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 40, 'hem_lender_scale_criteria_id' => 51, 'applicable_hems' => 7023.12, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 6 dependants
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 41, 'hem_lender_scale_criteria_id' => 37, 'applicable_hems' => 3722.16, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 41, 'hem_lender_scale_criteria_id' => 38, 'applicable_hems' => 3722.16, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 41, 'hem_lender_scale_criteria_id' => 39, 'applicable_hems' => 3722.16, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 41, 'hem_lender_scale_criteria_id' => 40, 'applicable_hems' => 3909.36, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 41, 'hem_lender_scale_criteria_id' => 41, 'applicable_hems' => 4233.84, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 41, 'hem_lender_scale_criteria_id' => 42, 'applicable_hems' => 4733.04, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 41, 'hem_lender_scale_criteria_id' => 43, 'applicable_hems' => 5076.24, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 41, 'hem_lender_scale_criteria_id' => 44, 'applicable_hems' => 5393.44, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 41, 'hem_lender_scale_criteria_id' => 45, 'applicable_hems' => 5807.36, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 41, 'hem_lender_scale_criteria_id' => 46, 'applicable_hems' => 5978.96, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 41, 'hem_lender_scale_criteria_id' => 47, 'applicable_hems' => 6199.44, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 41, 'hem_lender_scale_criteria_id' => 48, 'applicable_hems' => 6754.80, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 41, 'hem_lender_scale_criteria_id' => 49, 'applicable_hems' => 7268.56, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 41, 'hem_lender_scale_criteria_id' => 50, 'applicable_hems' => 7506.72, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 41, 'hem_lender_scale_criteria_id' => 51, 'applicable_hems' => 7506.72, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 7 dependants
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 42, 'hem_lender_scale_criteria_id' => 37, 'applicable_hems' => 4028.96, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 42, 'hem_lender_scale_criteria_id' => 38, 'applicable_hems' => 4028.96, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 42, 'hem_lender_scale_criteria_id' => 39, 'applicable_hems' => 4028.96, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 42, 'hem_lender_scale_criteria_id' => 40, 'applicable_hems' => 4247.36, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 42, 'hem_lender_scale_criteria_id' => 41, 'applicable_hems' => 4625.92, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 42, 'hem_lender_scale_criteria_id' => 42, 'applicable_hems' => 5208.32, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 42, 'hem_lender_scale_criteria_id' => 43, 'applicable_hems' => 5552.56, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 42, 'hem_lender_scale_criteria_id' => 44, 'applicable_hems' => 5870.80, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 42, 'hem_lender_scale_criteria_id' => 45, 'applicable_hems' => 6285.76, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 42, 'hem_lender_scale_criteria_id' => 46, 'applicable_hems' => 6457.36, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 42, 'hem_lender_scale_criteria_id' => 47, 'applicable_hems' => 6678.88, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 42, 'hem_lender_scale_criteria_id' => 48, 'applicable_hems' => 7236.32, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 42, 'hem_lender_scale_criteria_id' => 49, 'applicable_hems' => 7752.16, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 42, 'hem_lender_scale_criteria_id' => 50, 'applicable_hems' => 7990.32, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 42, 'hem_lender_scale_criteria_id' => 51, 'applicable_hems' => 7990.32, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 8 dependants
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 43, 'hem_lender_scale_criteria_id' => 37, 'applicable_hems' => 4335.76, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 43, 'hem_lender_scale_criteria_id' => 38, 'applicable_hems' => 4335.76, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 43, 'hem_lender_scale_criteria_id' => 39, 'applicable_hems' => 4335.76, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 43, 'hem_lender_scale_criteria_id' => 40, 'applicable_hems' => 4585.36, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 43, 'hem_lender_scale_criteria_id' => 41, 'applicable_hems' => 5018.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 43, 'hem_lender_scale_criteria_id' => 42, 'applicable_hems' => 5683.60, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 43, 'hem_lender_scale_criteria_id' => 43, 'applicable_hems' => 6028.88, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 43, 'hem_lender_scale_criteria_id' => 44, 'applicable_hems' => 6348.16, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 43, 'hem_lender_scale_criteria_id' => 45, 'applicable_hems' => 6764.16, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 43, 'hem_lender_scale_criteria_id' => 46, 'applicable_hems' => 6935.76, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 43, 'hem_lender_scale_criteria_id' => 47, 'applicable_hems' => 7158.32, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 43, 'hem_lender_scale_criteria_id' => 48, 'applicable_hems' => 7717.84, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 43, 'hem_lender_scale_criteria_id' => 49, 'applicable_hems' => 8235.76, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 43, 'hem_lender_scale_criteria_id' => 50, 'applicable_hems' => 8473.92, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 43, 'hem_lender_scale_criteria_id' => 51, 'applicable_hems' => 8473.92, 'created_at' => Date::now(), 'updated_at' => Date::now()],
        ]);
    }

    private function seedJointApplicant()
    {
        $this->command->info('Seeding Latitude joint applicant serviceability data.');

        HemServiceability::insert([
            // 0 dependants
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 44, 'hem_lender_scale_criteria_id' => 37, 'applicable_hems' => 2452.32, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 44, 'hem_lender_scale_criteria_id' => 38, 'applicable_hems' => 2452.32, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 44, 'hem_lender_scale_criteria_id' => 39, 'applicable_hems' => 2522.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 44, 'hem_lender_scale_criteria_id' => 40, 'applicable_hems' => 2615.60, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 44, 'hem_lender_scale_criteria_id' => 41, 'applicable_hems' => 2776.80, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 44, 'hem_lender_scale_criteria_id' => 42, 'applicable_hems' => 3024.32, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 44, 'hem_lender_scale_criteria_id' => 43, 'applicable_hems' => 3362.32, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 44, 'hem_lender_scale_criteria_id' => 44, 'applicable_hems' => 3674.32, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 44, 'hem_lender_scale_criteria_id' => 45, 'applicable_hems' => 4082.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 44, 'hem_lender_scale_criteria_id' => 46, 'applicable_hems' => 4252.56, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 44, 'hem_lender_scale_criteria_id' => 47, 'applicable_hems' => 4467.84, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 44, 'hem_lender_scale_criteria_id' => 48, 'applicable_hems' => 5012.80, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 44, 'hem_lender_scale_criteria_id' => 49, 'applicable_hems' => 5517.20, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 44, 'hem_lender_scale_criteria_id' => 50, 'applicable_hems' => 5753.28, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 44, 'hem_lender_scale_criteria_id' => 51, 'applicable_hems' => 5753.28, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 1 dependants
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 45, 'hem_lender_scale_criteria_id' => 37, 'applicable_hems' => 2901.60, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 45, 'hem_lender_scale_criteria_id' => 38, 'applicable_hems' => 2901.60, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 45, 'hem_lender_scale_criteria_id' => 39, 'applicable_hems' => 2901.60, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 45, 'hem_lender_scale_criteria_id' => 40, 'applicable_hems' => 2994.16, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 45, 'hem_lender_scale_criteria_id' => 41, 'applicable_hems' => 3155.36, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 45, 'hem_lender_scale_criteria_id' => 42, 'applicable_hems' => 3402.88, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 45, 'hem_lender_scale_criteria_id' => 43, 'applicable_hems' => 3740.88, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 45, 'hem_lender_scale_criteria_id' => 44, 'applicable_hems' => 4052.88, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 45, 'hem_lender_scale_criteria_id' => 45, 'applicable_hems' => 4460.56, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 45, 'hem_lender_scale_criteria_id' => 46, 'applicable_hems' => 4630.08, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 45, 'hem_lender_scale_criteria_id' => 47, 'applicable_hems' => 4846.40, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 45, 'hem_lender_scale_criteria_id' => 48, 'applicable_hems' => 5390.32, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 45, 'hem_lender_scale_criteria_id' => 49, 'applicable_hems' => 5893.68, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 45, 'hem_lender_scale_criteria_id' => 50, 'applicable_hems' => 6129.76, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 45, 'hem_lender_scale_criteria_id' => 51, 'applicable_hems' => 6129.76, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 2 dependants
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 46, 'hem_lender_scale_criteria_id' => 37, 'applicable_hems' => 3215.68, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 46, 'hem_lender_scale_criteria_id' => 38, 'applicable_hems' => 3215.68, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 46, 'hem_lender_scale_criteria_id' => 39, 'applicable_hems' => 3215.68, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 46, 'hem_lender_scale_criteria_id' => 40, 'applicable_hems' => 3309.28, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 46, 'hem_lender_scale_criteria_id' => 41, 'applicable_hems' => 3470.48, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 46, 'hem_lender_scale_criteria_id' => 42, 'applicable_hems' => 3716.96, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 46, 'hem_lender_scale_criteria_id' => 43, 'applicable_hems' => 4053.92, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 46, 'hem_lender_scale_criteria_id' => 44, 'applicable_hems' => 4365.92, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 46, 'hem_lender_scale_criteria_id' => 45, 'applicable_hems' => 4772.56, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 46, 'hem_lender_scale_criteria_id' => 46, 'applicable_hems' => 4943.12, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 46, 'hem_lender_scale_criteria_id' => 47, 'applicable_hems' => 5158.40, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 46, 'hem_lender_scale_criteria_id' => 48, 'applicable_hems' => 5701.28, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 46, 'hem_lender_scale_criteria_id' => 49, 'applicable_hems' => 6204.64, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 46, 'hem_lender_scale_criteria_id' => 50, 'applicable_hems' => 6440.72, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 46, 'hem_lender_scale_criteria_id' => 51, 'applicable_hems' => 6440.72, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 3 dependants
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 47, 'hem_lender_scale_criteria_id' => 37, 'applicable_hems' => 3570.32, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 47, 'hem_lender_scale_criteria_id' => 38, 'applicable_hems' => 3570.32, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 47, 'hem_lender_scale_criteria_id' => 39, 'applicable_hems' => 3570.32, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 47, 'hem_lender_scale_criteria_id' => 40, 'applicable_hems' => 3570.32, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 47, 'hem_lender_scale_criteria_id' => 41, 'applicable_hems' => 3731.52, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 47, 'hem_lender_scale_criteria_id' => 42, 'applicable_hems' => 3978.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 47, 'hem_lender_scale_criteria_id' => 43, 'applicable_hems' => 4314.96, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 47, 'hem_lender_scale_criteria_id' => 44, 'applicable_hems' => 4626.96, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 47, 'hem_lender_scale_criteria_id' => 45, 'applicable_hems' => 5033.60, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 47, 'hem_lender_scale_criteria_id' => 46, 'applicable_hems' => 5203.12, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 47, 'hem_lender_scale_criteria_id' => 47, 'applicable_hems' => 5418.40, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 47, 'hem_lender_scale_criteria_id' => 48, 'applicable_hems' => 5962.32, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 47, 'hem_lender_scale_criteria_id' => 49, 'applicable_hems' => 6464.64, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 47, 'hem_lender_scale_criteria_id' => 50, 'applicable_hems' => 6700.72, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 47, 'hem_lender_scale_criteria_id' => 51, 'applicable_hems' => 6700.72, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 4 dependants
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 48, 'hem_lender_scale_criteria_id' => 37, 'applicable_hems' => 3943.68, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 48, 'hem_lender_scale_criteria_id' => 38, 'applicable_hems' => 3943.68, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 48, 'hem_lender_scale_criteria_id' => 39, 'applicable_hems' => 3919.76, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 48, 'hem_lender_scale_criteria_id' => 40, 'applicable_hems' => 3888.56, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 48, 'hem_lender_scale_criteria_id' => 41, 'applicable_hems' => 4049.76, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 48, 'hem_lender_scale_criteria_id' => 42, 'applicable_hems' => 4296.24, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 48, 'hem_lender_scale_criteria_id' => 43, 'applicable_hems' => 4633.20, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 48, 'hem_lender_scale_criteria_id' => 44, 'applicable_hems' => 4945.20, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 48, 'hem_lender_scale_criteria_id' => 45, 'applicable_hems' => 5350.80, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 48, 'hem_lender_scale_criteria_id' => 46, 'applicable_hems' => 5520.32, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 48, 'hem_lender_scale_criteria_id' => 47, 'applicable_hems' => 5735.60, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 48, 'hem_lender_scale_criteria_id' => 48, 'applicable_hems' => 6279.52, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 48, 'hem_lender_scale_criteria_id' => 49, 'applicable_hems' => 6780.80, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 48, 'hem_lender_scale_criteria_id' => 50, 'applicable_hems' => 7016.88, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 48, 'hem_lender_scale_criteria_id' => 51, 'applicable_hems' => 7016.88, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 5 dependants
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 49, 'hem_lender_scale_criteria_id' => 37, 'applicable_hems' => 4317.04, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 49, 'hem_lender_scale_criteria_id' => 38, 'applicable_hems' => 4317.04, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 49, 'hem_lender_scale_criteria_id' => 39, 'applicable_hems' => 4269.20, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 49, 'hem_lender_scale_criteria_id' => 40, 'applicable_hems' => 4206.80, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 49, 'hem_lender_scale_criteria_id' => 41, 'applicable_hems' => 4368.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 49, 'hem_lender_scale_criteria_id' => 42, 'applicable_hems' => 4614.48, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 49, 'hem_lender_scale_criteria_id' => 43, 'applicable_hems' => 4951.44, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 49, 'hem_lender_scale_criteria_id' => 44, 'applicable_hems' => 5263.44, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 49, 'hem_lender_scale_criteria_id' => 45, 'applicable_hems' => 5668.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 49, 'hem_lender_scale_criteria_id' => 46, 'applicable_hems' => 5837.52, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 49, 'hem_lender_scale_criteria_id' => 47, 'applicable_hems' => 6052.80, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 49, 'hem_lender_scale_criteria_id' => 48, 'applicable_hems' => 6596.72, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 49, 'hem_lender_scale_criteria_id' => 49, 'applicable_hems' => 7096.96, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 49, 'hem_lender_scale_criteria_id' => 50, 'applicable_hems' => 7333.04, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 49, 'hem_lender_scale_criteria_id' => 51, 'applicable_hems' => 7333.04, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 6 dependants
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 50, 'hem_lender_scale_criteria_id' => 37, 'applicable_hems' => 4690.40, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 50, 'hem_lender_scale_criteria_id' => 38, 'applicable_hems' => 4690.40, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 50, 'hem_lender_scale_criteria_id' => 39, 'applicable_hems' => 4618.64, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 50, 'hem_lender_scale_criteria_id' => 40, 'applicable_hems' => 4525.04, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 50, 'hem_lender_scale_criteria_id' => 41, 'applicable_hems' => 4686.24, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 50, 'hem_lender_scale_criteria_id' => 42, 'applicable_hems' => 4932.72, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 50, 'hem_lender_scale_criteria_id' => 43, 'applicable_hems' => 5269.68, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 50, 'hem_lender_scale_criteria_id' => 44, 'applicable_hems' => 5581.68, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 50, 'hem_lender_scale_criteria_id' => 45, 'applicable_hems' => 5985.20, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 50, 'hem_lender_scale_criteria_id' => 46, 'applicable_hems' => 6154.72, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 50, 'hem_lender_scale_criteria_id' => 47, 'applicable_hems' => 6370.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 50, 'hem_lender_scale_criteria_id' => 48, 'applicable_hems' => 6913.92, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 50, 'hem_lender_scale_criteria_id' => 49, 'applicable_hems' => 7413.12, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 50, 'hem_lender_scale_criteria_id' => 50, 'applicable_hems' => 7649.20, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 50, 'hem_lender_scale_criteria_id' => 51, 'applicable_hems' => 7649.20, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 7 dependants
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 51, 'hem_lender_scale_criteria_id' => 37, 'applicable_hems' => 5063.76, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 51, 'hem_lender_scale_criteria_id' => 38, 'applicable_hems' => 5063.76, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 51, 'hem_lender_scale_criteria_id' => 39, 'applicable_hems' => 4968.08, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 51, 'hem_lender_scale_criteria_id' => 40, 'applicable_hems' => 4843.28, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 51, 'hem_lender_scale_criteria_id' => 41, 'applicable_hems' => 5004.48, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 51, 'hem_lender_scale_criteria_id' => 42, 'applicable_hems' => 5250.96, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 51, 'hem_lender_scale_criteria_id' => 43, 'applicable_hems' => 5587.92, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 51, 'hem_lender_scale_criteria_id' => 44, 'applicable_hems' => 5899.92, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 51, 'hem_lender_scale_criteria_id' => 45, 'applicable_hems' => 6302.40, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 51, 'hem_lender_scale_criteria_id' => 46, 'applicable_hems' => 6471.92, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 51, 'hem_lender_scale_criteria_id' => 47, 'applicable_hems' => 6687.20, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 51, 'hem_lender_scale_criteria_id' => 48, 'applicable_hems' => 7231.12, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 51, 'hem_lender_scale_criteria_id' => 49, 'applicable_hems' => 7729.28, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 51, 'hem_lender_scale_criteria_id' => 50, 'applicable_hems' => 7965.36, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 51, 'hem_lender_scale_criteria_id' => 51, 'applicable_hems' => 7965.36, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 8 dependants
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 52, 'hem_lender_scale_criteria_id' => 37, 'applicable_hems' => 5437.12, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 52, 'hem_lender_scale_criteria_id' => 38, 'applicable_hems' => 5437.12, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 52, 'hem_lender_scale_criteria_id' => 39, 'applicable_hems' => 5317.52, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 52, 'hem_lender_scale_criteria_id' => 40, 'applicable_hems' => 5161.52, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 52, 'hem_lender_scale_criteria_id' => 41, 'applicable_hems' => 5322.72, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 52, 'hem_lender_scale_criteria_id' => 42, 'applicable_hems' => 5569.20, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 52, 'hem_lender_scale_criteria_id' => 43, 'applicable_hems' => 5906.16, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 52, 'hem_lender_scale_criteria_id' => 44, 'applicable_hems' => 6218.16, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 52, 'hem_lender_scale_criteria_id' => 45, 'applicable_hems' => 6619.60, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 52, 'hem_lender_scale_criteria_id' => 46, 'applicable_hems' => 6789.12, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 52, 'hem_lender_scale_criteria_id' => 47, 'applicable_hems' => 7004.40, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 52, 'hem_lender_scale_criteria_id' => 48, 'applicable_hems' => 7548.32, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 52, 'hem_lender_scale_criteria_id' => 49, 'applicable_hems' => 8045.44, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 52, 'hem_lender_scale_criteria_id' => 50, 'applicable_hems' => 8281.52, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 52, 'hem_lender_scale_criteria_id' => 51, 'applicable_hems' => 8281.52, 'created_at' => Date::now(), 'updated_at' => Date::now()],
        ]);
    }
}
