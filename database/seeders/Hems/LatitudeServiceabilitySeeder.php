<?php

namespace Database\Seeders\Hems;

use App\Models\Central\HemServiceability;
use App\Models\Central\Lender;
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
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 35, 'hem_lender_scale_criteria_id' => 37, 'applicable_hems' => 1525.68, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 35, 'hem_lender_scale_criteria_id' => 38, 'applicable_hems' => 1525.68, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 35, 'hem_lender_scale_criteria_id' => 39, 'applicable_hems' => 1525.68, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 35, 'hem_lender_scale_criteria_id' => 40, 'applicable_hems' => 1525.68, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 35, 'hem_lender_scale_criteria_id' => 41, 'applicable_hems' => 1525.68, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 35, 'hem_lender_scale_criteria_id' => 42, 'applicable_hems' => 1755.52, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 35, 'hem_lender_scale_criteria_id' => 43, 'applicable_hems' => 2074.80, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 35, 'hem_lender_scale_criteria_id' => 44, 'applicable_hems' => 2363.92, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 35, 'hem_lender_scale_criteria_id' => 45, 'applicable_hems' => 2748.72, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 35, 'hem_lender_scale_criteria_id' => 46, 'applicable_hems' => 2884.96, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 35, 'hem_lender_scale_criteria_id' => 47, 'applicable_hems' => 3099.20, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 35, 'hem_lender_scale_criteria_id' => 48, 'applicable_hems' => 3607.76, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 35, 'hem_lender_scale_criteria_id' => 49, 'applicable_hems' => 4128.80, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 35, 'hem_lender_scale_criteria_id' => 50, 'applicable_hems' => 4286.88, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 35, 'hem_lender_scale_criteria_id' => 51, 'applicable_hems' => 4286.88, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 1 dependants
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 36, 'hem_lender_scale_criteria_id' => 37, 'applicable_hems' => 1627.60, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 36, 'hem_lender_scale_criteria_id' => 38, 'applicable_hems' => 1627.60, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 36, 'hem_lender_scale_criteria_id' => 39, 'applicable_hems' => 1685.84, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 36, 'hem_lender_scale_criteria_id' => 40, 'applicable_hems' => 1774.24, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 36, 'hem_lender_scale_criteria_id' => 41, 'applicable_hems' => 1935.44, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 36, 'hem_lender_scale_criteria_id' => 42, 'applicable_hems' => 2164.24, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 36, 'hem_lender_scale_criteria_id' => 43, 'applicable_hems' => 2482.48, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 36, 'hem_lender_scale_criteria_id' => 44, 'applicable_hems' => 2770.56, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 36, 'hem_lender_scale_criteria_id' => 45, 'applicable_hems' => 3153.28, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 36, 'hem_lender_scale_criteria_id' => 46, 'applicable_hems' => 3289.52, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 36, 'hem_lender_scale_criteria_id' => 47, 'applicable_hems' => 3502.72, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 36, 'hem_lender_scale_criteria_id' => 48, 'applicable_hems' => 4010.24, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 36, 'hem_lender_scale_criteria_id' => 49, 'applicable_hems' => 4528.16, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 36, 'hem_lender_scale_criteria_id' => 50, 'applicable_hems' => 4686.24, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 36, 'hem_lender_scale_criteria_id' => 51, 'applicable_hems' => 4686.24, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 2 dependants
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 37, 'hem_lender_scale_criteria_id' => 37, 'applicable_hems' => 2037.36, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 37, 'hem_lender_scale_criteria_id' => 38, 'applicable_hems' => 2037.36, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 37, 'hem_lender_scale_criteria_id' => 39, 'applicable_hems' => 2094.56, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 37, 'hem_lender_scale_criteria_id' => 40, 'applicable_hems' => 2182.96, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 37, 'hem_lender_scale_criteria_id' => 41, 'applicable_hems' => 2344.16, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 37, 'hem_lender_scale_criteria_id' => 42, 'applicable_hems' => 2572.96, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 37, 'hem_lender_scale_criteria_id' => 43, 'applicable_hems' => 2891.20, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 37, 'hem_lender_scale_criteria_id' => 44, 'applicable_hems' => 3179.28, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 37, 'hem_lender_scale_criteria_id' => 45, 'applicable_hems' => 3563.04, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 37, 'hem_lender_scale_criteria_id' => 46, 'applicable_hems' => 3698.24, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 37, 'hem_lender_scale_criteria_id' => 47, 'applicable_hems' => 3911.44, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 37, 'hem_lender_scale_criteria_id' => 48, 'applicable_hems' => 4418.96, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 37, 'hem_lender_scale_criteria_id' => 49, 'applicable_hems' => 4936.88, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 37, 'hem_lender_scale_criteria_id' => 50, 'applicable_hems' => 5094.96, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 37, 'hem_lender_scale_criteria_id' => 51, 'applicable_hems' => 5094.96, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 3 dependants
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 38, 'hem_lender_scale_criteria_id' => 37, 'applicable_hems' => 2545.92, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 38, 'hem_lender_scale_criteria_id' => 38, 'applicable_hems' => 2545.92, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 38, 'hem_lender_scale_criteria_id' => 39, 'applicable_hems' => 2545.92, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 38, 'hem_lender_scale_criteria_id' => 40, 'applicable_hems' => 2636.40, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 38, 'hem_lender_scale_criteria_id' => 41, 'applicable_hems' => 2799.68, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 38, 'hem_lender_scale_criteria_id' => 42, 'applicable_hems' => 3032.64, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 38, 'hem_lender_scale_criteria_id' => 43, 'applicable_hems' => 3356.08, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 38, 'hem_lender_scale_criteria_id' => 44, 'applicable_hems' => 3648.32, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 38, 'hem_lender_scale_criteria_id' => 45, 'applicable_hems' => 4038.32, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 38, 'hem_lender_scale_criteria_id' => 46, 'applicable_hems' => 4176.64, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 38, 'hem_lender_scale_criteria_id' => 47, 'applicable_hems' => 4392.96, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 38, 'hem_lender_scale_criteria_id' => 48, 'applicable_hems' => 4908.80, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 38, 'hem_lender_scale_criteria_id' => 49, 'applicable_hems' => 5436.08, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 38, 'hem_lender_scale_criteria_id' => 50, 'applicable_hems' => 5596.24, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 38, 'hem_lender_scale_criteria_id' => 51, 'applicable_hems' => 5596.24, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 4 dependants
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 39, 'hem_lender_scale_criteria_id' => 37, 'applicable_hems' => 2886.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 39, 'hem_lender_scale_criteria_id' => 38, 'applicable_hems' => 2886.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 39, 'hem_lender_scale_criteria_id' => 39, 'applicable_hems' => 2886.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 39, 'hem_lender_scale_criteria_id' => 40, 'applicable_hems' => 3006.64, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 39, 'hem_lender_scale_criteria_id' => 41, 'applicable_hems' => 3225.04, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 39, 'hem_lender_scale_criteria_id' => 42, 'applicable_hems' => 3459.04, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 39, 'hem_lender_scale_criteria_id' => 43, 'applicable_hems' => 3783.52, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 39, 'hem_lender_scale_criteria_id' => 44, 'applicable_hems' => 4076.80, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 39, 'hem_lender_scale_criteria_id' => 45, 'applicable_hems' => 4468.88, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 39, 'hem_lender_scale_criteria_id' => 46, 'applicable_hems' => 4607.20, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 39, 'hem_lender_scale_criteria_id' => 47, 'applicable_hems' => 4824.56, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 39, 'hem_lender_scale_criteria_id' => 48, 'applicable_hems' => 5342.48, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 39, 'hem_lender_scale_criteria_id' => 49, 'applicable_hems' => 5871.84, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 39, 'hem_lender_scale_criteria_id' => 50, 'applicable_hems' => 6033.04, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 39, 'hem_lender_scale_criteria_id' => 51, 'applicable_hems' => 6033.04, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 5 dependants
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 40, 'hem_lender_scale_criteria_id' => 37, 'applicable_hems' => 3226.08, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 40, 'hem_lender_scale_criteria_id' => 38, 'applicable_hems' => 3226.08, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 40, 'hem_lender_scale_criteria_id' => 39, 'applicable_hems' => 3226.08, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 40, 'hem_lender_scale_criteria_id' => 40, 'applicable_hems' => 3376.88, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 40, 'hem_lender_scale_criteria_id' => 41, 'applicable_hems' => 3650.40, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 40, 'hem_lender_scale_criteria_id' => 42, 'applicable_hems' => 3885.44, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 40, 'hem_lender_scale_criteria_id' => 43, 'applicable_hems' => 4210.96, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 40, 'hem_lender_scale_criteria_id' => 44, 'applicable_hems' => 4505.28, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 40, 'hem_lender_scale_criteria_id' => 45, 'applicable_hems' => 4899.44, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 40, 'hem_lender_scale_criteria_id' => 46, 'applicable_hems' => 5037.76, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 40, 'hem_lender_scale_criteria_id' => 47, 'applicable_hems' => 5256.16, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 40, 'hem_lender_scale_criteria_id' => 48, 'applicable_hems' => 5776.16, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 40, 'hem_lender_scale_criteria_id' => 49, 'applicable_hems' => 6307.60, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 40, 'hem_lender_scale_criteria_id' => 50, 'applicable_hems' => 6469.84, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 40, 'hem_lender_scale_criteria_id' => 51, 'applicable_hems' => 6469.84, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 6 dependants
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 41, 'hem_lender_scale_criteria_id' => 37, 'applicable_hems' => 3566.16, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 41, 'hem_lender_scale_criteria_id' => 38, 'applicable_hems' => 3566.16, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 41, 'hem_lender_scale_criteria_id' => 39, 'applicable_hems' => 3566.16, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 41, 'hem_lender_scale_criteria_id' => 40, 'applicable_hems' => 3747.12, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 41, 'hem_lender_scale_criteria_id' => 41, 'applicable_hems' => 4075.76, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 41, 'hem_lender_scale_criteria_id' => 42, 'applicable_hems' => 4311.84, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 41, 'hem_lender_scale_criteria_id' => 43, 'applicable_hems' => 4638.40, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 41, 'hem_lender_scale_criteria_id' => 44, 'applicable_hems' => 4933.76, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 41, 'hem_lender_scale_criteria_id' => 45, 'applicable_hems' => 5330.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 41, 'hem_lender_scale_criteria_id' => 46, 'applicable_hems' => 5468.32, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 41, 'hem_lender_scale_criteria_id' => 47, 'applicable_hems' => 5687.76, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 41, 'hem_lender_scale_criteria_id' => 48, 'applicable_hems' => 6209.84, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 41, 'hem_lender_scale_criteria_id' => 49, 'applicable_hems' => 6743.36, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 41, 'hem_lender_scale_criteria_id' => 50, 'applicable_hems' => 6906.64, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 41, 'hem_lender_scale_criteria_id' => 51, 'applicable_hems' => 6906.64, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 7 dependants
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 42, 'hem_lender_scale_criteria_id' => 37, 'applicable_hems' => 3906.24, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 42, 'hem_lender_scale_criteria_id' => 38, 'applicable_hems' => 3906.24, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 42, 'hem_lender_scale_criteria_id' => 39, 'applicable_hems' => 3906.24, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 42, 'hem_lender_scale_criteria_id' => 40, 'applicable_hems' => 4117.36, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 42, 'hem_lender_scale_criteria_id' => 41, 'applicable_hems' => 4501.12, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 42, 'hem_lender_scale_criteria_id' => 42, 'applicable_hems' => 4738.24, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 42, 'hem_lender_scale_criteria_id' => 43, 'applicable_hems' => 5065.84, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 42, 'hem_lender_scale_criteria_id' => 44, 'applicable_hems' => 5362.24, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 42, 'hem_lender_scale_criteria_id' => 45, 'applicable_hems' => 5760.56, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 42, 'hem_lender_scale_criteria_id' => 46, 'applicable_hems' => 5898.88, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 42, 'hem_lender_scale_criteria_id' => 47, 'applicable_hems' => 6119.36, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 42, 'hem_lender_scale_criteria_id' => 48, 'applicable_hems' => 6643.52, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 42, 'hem_lender_scale_criteria_id' => 49, 'applicable_hems' => 7179.12, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 42, 'hem_lender_scale_criteria_id' => 50, 'applicable_hems' => 7343.44, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 42, 'hem_lender_scale_criteria_id' => 51, 'applicable_hems' => 7343.44, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 8 dependants
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 43, 'hem_lender_scale_criteria_id' => 37, 'applicable_hems' => 4246.32, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 43, 'hem_lender_scale_criteria_id' => 38, 'applicable_hems' => 4246.32, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 43, 'hem_lender_scale_criteria_id' => 39, 'applicable_hems' => 4246.32, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 43, 'hem_lender_scale_criteria_id' => 40, 'applicable_hems' => 4487.60, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 43, 'hem_lender_scale_criteria_id' => 41, 'applicable_hems' => 4926.48, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 43, 'hem_lender_scale_criteria_id' => 42, 'applicable_hems' => 5164.64, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 43, 'hem_lender_scale_criteria_id' => 43, 'applicable_hems' => 5493.28, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 43, 'hem_lender_scale_criteria_id' => 44, 'applicable_hems' => 5790.72, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 43, 'hem_lender_scale_criteria_id' => 45, 'applicable_hems' => 6191.12, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 43, 'hem_lender_scale_criteria_id' => 46, 'applicable_hems' => 6329.44, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 43, 'hem_lender_scale_criteria_id' => 47, 'applicable_hems' => 6550.96, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 43, 'hem_lender_scale_criteria_id' => 48, 'applicable_hems' => 7077.20, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 43, 'hem_lender_scale_criteria_id' => 49, 'applicable_hems' => 7614.88, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 43, 'hem_lender_scale_criteria_id' => 50, 'applicable_hems' => 7780.24, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 43, 'hem_lender_scale_criteria_id' => 51, 'applicable_hems' => 7780.24, 'created_at' => Date::now(), 'updated_at' => Date::now()],
        ]);
    }

    private function seedJointApplicant()
    {
        $this->command->info('Seeding Latitude joint applicant serviceability data.');

        HemServiceability::insert([
            // 0 dependants
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 44, 'hem_lender_scale_criteria_id' => 37, 'applicable_hems' => 2396.16, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 44, 'hem_lender_scale_criteria_id' => 38, 'applicable_hems' => 2396.16, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 44, 'hem_lender_scale_criteria_id' => 39, 'applicable_hems' => 2396.16, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 44, 'hem_lender_scale_criteria_id' => 40, 'applicable_hems' => 2396.16, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 44, 'hem_lender_scale_criteria_id' => 41, 'applicable_hems' => 2557.36, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 44, 'hem_lender_scale_criteria_id' => 42, 'applicable_hems' => 2787.20, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 44, 'hem_lender_scale_criteria_id' => 43, 'applicable_hems' => 3106.48, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 44, 'hem_lender_scale_criteria_id' => 44, 'applicable_hems' => 3395.60, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 44, 'hem_lender_scale_criteria_id' => 45, 'applicable_hems' => 3780.40, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 44, 'hem_lender_scale_criteria_id' => 46, 'applicable_hems' => 3916.64, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 44, 'hem_lender_scale_criteria_id' => 47, 'applicable_hems' => 4129.84, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 44, 'hem_lender_scale_criteria_id' => 48, 'applicable_hems' => 4639.44, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 44, 'hem_lender_scale_criteria_id' => 49, 'applicable_hems' => 5159.44, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 44, 'hem_lender_scale_criteria_id' => 50, 'applicable_hems' => 5317.52, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 44, 'hem_lender_scale_criteria_id' => 51, 'applicable_hems' => 5317.52, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 1 dependants
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 45, 'hem_lender_scale_criteria_id' => 37, 'applicable_hems' => 2744.56, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 45, 'hem_lender_scale_criteria_id' => 38, 'applicable_hems' => 2744.56, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 45, 'hem_lender_scale_criteria_id' => 39, 'applicable_hems' => 2744.56, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 45, 'hem_lender_scale_criteria_id' => 40, 'applicable_hems' => 2744.56, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 45, 'hem_lender_scale_criteria_id' => 41, 'applicable_hems' => 2905.76, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 45, 'hem_lender_scale_criteria_id' => 42, 'applicable_hems' => 3134.56, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 45, 'hem_lender_scale_criteria_id' => 43, 'applicable_hems' => 3453.84, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 45, 'hem_lender_scale_criteria_id' => 44, 'applicable_hems' => 3741.92, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 45, 'hem_lender_scale_criteria_id' => 45, 'applicable_hems' => 4125.68, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 45, 'hem_lender_scale_criteria_id' => 46, 'applicable_hems' => 4261.92, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 45, 'hem_lender_scale_criteria_id' => 47, 'applicable_hems' => 4475.12, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 45, 'hem_lender_scale_criteria_id' => 48, 'applicable_hems' => 4982.64, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 45, 'hem_lender_scale_criteria_id' => 49, 'applicable_hems' => 5501.60, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 45, 'hem_lender_scale_criteria_id' => 50, 'applicable_hems' => 5660.72, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 45, 'hem_lender_scale_criteria_id' => 51, 'applicable_hems' => 5660.72, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 2 dependants
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 46, 'hem_lender_scale_criteria_id' => 37, 'applicable_hems' => 3016.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 46, 'hem_lender_scale_criteria_id' => 38, 'applicable_hems' => 3016.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 46, 'hem_lender_scale_criteria_id' => 39, 'applicable_hems' => 3016.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 46, 'hem_lender_scale_criteria_id' => 40, 'applicable_hems' => 3016.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 46, 'hem_lender_scale_criteria_id' => 41, 'applicable_hems' => 3178.24, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 46, 'hem_lender_scale_criteria_id' => 42, 'applicable_hems' => 3407.04, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 46, 'hem_lender_scale_criteria_id' => 43, 'applicable_hems' => 3726.32, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 46, 'hem_lender_scale_criteria_id' => 44, 'applicable_hems' => 4015.44, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 46, 'hem_lender_scale_criteria_id' => 45, 'applicable_hems' => 4400.24, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 46, 'hem_lender_scale_criteria_id' => 46, 'applicable_hems' => 4536.48, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 46, 'hem_lender_scale_criteria_id' => 47, 'applicable_hems' => 4750.72, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 46, 'hem_lender_scale_criteria_id' => 48, 'applicable_hems' => 5259.28, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 46, 'hem_lender_scale_criteria_id' => 49, 'applicable_hems' => 5780.32, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 46, 'hem_lender_scale_criteria_id' => 50, 'applicable_hems' => 5938.40, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 46, 'hem_lender_scale_criteria_id' => 51, 'applicable_hems' => 5938.40, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 3 dependants
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 47, 'hem_lender_scale_criteria_id' => 37, 'applicable_hems' => 3289.52, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 47, 'hem_lender_scale_criteria_id' => 38, 'applicable_hems' => 3289.52, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 47, 'hem_lender_scale_criteria_id' => 39, 'applicable_hems' => 3289.52, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 47, 'hem_lender_scale_criteria_id' => 40, 'applicable_hems' => 3289.52, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 47, 'hem_lender_scale_criteria_id' => 41, 'applicable_hems' => 3450.72, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 47, 'hem_lender_scale_criteria_id' => 42, 'applicable_hems' => 3680.56, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 47, 'hem_lender_scale_criteria_id' => 43, 'applicable_hems' => 3998.80, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 47, 'hem_lender_scale_criteria_id' => 44, 'applicable_hems' => 4286.88, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 47, 'hem_lender_scale_criteria_id' => 45, 'applicable_hems' => 4670.64, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 47, 'hem_lender_scale_criteria_id' => 46, 'applicable_hems' => 4806.88, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 47, 'hem_lender_scale_criteria_id' => 47, 'applicable_hems' => 5020.08, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 47, 'hem_lender_scale_criteria_id' => 48, 'applicable_hems' => 5527.60, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 47, 'hem_lender_scale_criteria_id' => 49, 'applicable_hems' => 6046.56, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 47, 'hem_lender_scale_criteria_id' => 50, 'applicable_hems' => 6204.64, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 47, 'hem_lender_scale_criteria_id' => 51, 'applicable_hems' => 6204.64, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 4 dependants
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 48, 'hem_lender_scale_criteria_id' => 37, 'applicable_hems' => 3588.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 48, 'hem_lender_scale_criteria_id' => 38, 'applicable_hems' => 3588.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 48, 'hem_lender_scale_criteria_id' => 39, 'applicable_hems' => 3588.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 48, 'hem_lender_scale_criteria_id' => 40, 'applicable_hems' => 3588.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 48, 'hem_lender_scale_criteria_id' => 41, 'applicable_hems' => 3749.20, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 48, 'hem_lender_scale_criteria_id' => 42, 'applicable_hems' => 3979.04, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 48, 'hem_lender_scale_criteria_id' => 43, 'applicable_hems' => 4296.24, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 48, 'hem_lender_scale_criteria_id' => 44, 'applicable_hems' => 4584.32, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 48, 'hem_lender_scale_criteria_id' => 45, 'applicable_hems' => 4968.08, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 48, 'hem_lender_scale_criteria_id' => 46, 'applicable_hems' => 5104.32, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 48, 'hem_lender_scale_criteria_id' => 47, 'applicable_hems' => 5317.52, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 48, 'hem_lender_scale_criteria_id' => 48, 'applicable_hems' => 5824.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 48, 'hem_lender_scale_criteria_id' => 49, 'applicable_hems' => 6342.96, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 48, 'hem_lender_scale_criteria_id' => 50, 'applicable_hems' => 6501.04, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 48, 'hem_lender_scale_criteria_id' => 51, 'applicable_hems' => 6501.04, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 5 dependants
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 49, 'hem_lender_scale_criteria_id' => 37, 'applicable_hems' => 3886.48, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 49, 'hem_lender_scale_criteria_id' => 38, 'applicable_hems' => 3886.48, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 49, 'hem_lender_scale_criteria_id' => 39, 'applicable_hems' => 3886.48, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 49, 'hem_lender_scale_criteria_id' => 40, 'applicable_hems' => 3886.48, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 49, 'hem_lender_scale_criteria_id' => 41, 'applicable_hems' => 4047.68, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 49, 'hem_lender_scale_criteria_id' => 42, 'applicable_hems' => 4277.52, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 49, 'hem_lender_scale_criteria_id' => 43, 'applicable_hems' => 4593.68, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 49, 'hem_lender_scale_criteria_id' => 44, 'applicable_hems' => 4881.76, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 49, 'hem_lender_scale_criteria_id' => 45, 'applicable_hems' => 5265.52, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 49, 'hem_lender_scale_criteria_id' => 46, 'applicable_hems' => 5401.76, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 49, 'hem_lender_scale_criteria_id' => 47, 'applicable_hems' => 5614.96, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 49, 'hem_lender_scale_criteria_id' => 48, 'applicable_hems' => 6120.40, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 49, 'hem_lender_scale_criteria_id' => 49, 'applicable_hems' => 6639.36, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 49, 'hem_lender_scale_criteria_id' => 50, 'applicable_hems' => 6797.44, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 49, 'hem_lender_scale_criteria_id' => 51, 'applicable_hems' => 6797.44, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 6 dependants
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 50, 'hem_lender_scale_criteria_id' => 37, 'applicable_hems' => 4184.96, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 50, 'hem_lender_scale_criteria_id' => 38, 'applicable_hems' => 4184.96, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 50, 'hem_lender_scale_criteria_id' => 39, 'applicable_hems' => 4184.96, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 50, 'hem_lender_scale_criteria_id' => 40, 'applicable_hems' => 4184.96, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 50, 'hem_lender_scale_criteria_id' => 41, 'applicable_hems' => 4346.16, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 50, 'hem_lender_scale_criteria_id' => 42, 'applicable_hems' => 4576.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 50, 'hem_lender_scale_criteria_id' => 43, 'applicable_hems' => 4891.12, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 50, 'hem_lender_scale_criteria_id' => 44, 'applicable_hems' => 5179.20, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 50, 'hem_lender_scale_criteria_id' => 45, 'applicable_hems' => 5562.96, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 50, 'hem_lender_scale_criteria_id' => 46, 'applicable_hems' => 5699.20, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 50, 'hem_lender_scale_criteria_id' => 47, 'applicable_hems' => 5912.40, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 50, 'hem_lender_scale_criteria_id' => 48, 'applicable_hems' => 6416.80, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 50, 'hem_lender_scale_criteria_id' => 49, 'applicable_hems' => 6935.76, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 50, 'hem_lender_scale_criteria_id' => 50, 'applicable_hems' => 7093.84, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 50, 'hem_lender_scale_criteria_id' => 51, 'applicable_hems' => 7093.84, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 7 dependants
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 51, 'hem_lender_scale_criteria_id' => 37, 'applicable_hems' => 4483.44, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 51, 'hem_lender_scale_criteria_id' => 38, 'applicable_hems' => 4483.44, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 51, 'hem_lender_scale_criteria_id' => 39, 'applicable_hems' => 4483.44, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 51, 'hem_lender_scale_criteria_id' => 40, 'applicable_hems' => 4483.44, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 51, 'hem_lender_scale_criteria_id' => 41, 'applicable_hems' => 4644.64, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 51, 'hem_lender_scale_criteria_id' => 42, 'applicable_hems' => 4874.48, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 51, 'hem_lender_scale_criteria_id' => 43, 'applicable_hems' => 5188.56, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 51, 'hem_lender_scale_criteria_id' => 44, 'applicable_hems' => 5476.64, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 51, 'hem_lender_scale_criteria_id' => 45, 'applicable_hems' => 5860.40, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 51, 'hem_lender_scale_criteria_id' => 46, 'applicable_hems' => 5996.64, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 51, 'hem_lender_scale_criteria_id' => 47, 'applicable_hems' => 6209.84, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 51, 'hem_lender_scale_criteria_id' => 48, 'applicable_hems' => 6713.20, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 51, 'hem_lender_scale_criteria_id' => 49, 'applicable_hems' => 7232.16, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 51, 'hem_lender_scale_criteria_id' => 50, 'applicable_hems' => 7390.24, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 51, 'hem_lender_scale_criteria_id' => 51, 'applicable_hems' => 7390.24, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 8 dependants
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 52, 'hem_lender_scale_criteria_id' => 37, 'applicable_hems' => 4781.92, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 52, 'hem_lender_scale_criteria_id' => 38, 'applicable_hems' => 4781.92, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 52, 'hem_lender_scale_criteria_id' => 39, 'applicable_hems' => 4781.92, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 52, 'hem_lender_scale_criteria_id' => 40, 'applicable_hems' => 4781.92, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 52, 'hem_lender_scale_criteria_id' => 41, 'applicable_hems' => 4943.12, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 52, 'hem_lender_scale_criteria_id' => 42, 'applicable_hems' => 5172.96, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 52, 'hem_lender_scale_criteria_id' => 43, 'applicable_hems' => 5486.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 52, 'hem_lender_scale_criteria_id' => 44, 'applicable_hems' => 5774.08, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 52, 'hem_lender_scale_criteria_id' => 45, 'applicable_hems' => 6157.84, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 52, 'hem_lender_scale_criteria_id' => 46, 'applicable_hems' => 6294.08, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 52, 'hem_lender_scale_criteria_id' => 47, 'applicable_hems' => 6507.28, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 52, 'hem_lender_scale_criteria_id' => 48, 'applicable_hems' => 7009.60, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 52, 'hem_lender_scale_criteria_id' => 49, 'applicable_hems' => 7528.56, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 52, 'hem_lender_scale_criteria_id' => 50, 'applicable_hems' => 7686.64, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::LATITUDE, 'hem_lender_family_situation_id' => 52, 'hem_lender_scale_criteria_id' => 51, 'applicable_hems' => 7686.64, 'created_at' => Date::now(), 'updated_at' => Date::now()],
        ]);
    }
}
