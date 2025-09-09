<?php

declare(strict_types=1);

namespace Database\Seeders\Knowledge;

use App\Models\Knowledge\HemServiceability;
use App\Models\Knowledge\Lender;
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
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 19, 'hem_lender_scale_criteria_id' => 16, 'applicable_hems' => 1619, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 20, 'hem_lender_scale_criteria_id' => 16, 'applicable_hems' => 2168, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 21, 'hem_lender_scale_criteria_id' => 16, 'applicable_hems' => 2624, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 22, 'hem_lender_scale_criteria_id' => 16, 'applicable_hems' => 3154, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // NSW
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 19, 'hem_lender_scale_criteria_id' => 17, 'applicable_hems' => 1401, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 20, 'hem_lender_scale_criteria_id' => 17, 'applicable_hems' => 1952, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 21, 'hem_lender_scale_criteria_id' => 17, 'applicable_hems' => 2407, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 22, 'hem_lender_scale_criteria_id' => 17, 'applicable_hems' => 2931, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // NT
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 19, 'hem_lender_scale_criteria_id' => 18, 'applicable_hems' => 1619, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 20, 'hem_lender_scale_criteria_id' => 18, 'applicable_hems' => 2168, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 21, 'hem_lender_scale_criteria_id' => 18, 'applicable_hems' => 2624, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 22, 'hem_lender_scale_criteria_id' => 18, 'applicable_hems' => 3154, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // QLD
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 19, 'hem_lender_scale_criteria_id' => 19, 'applicable_hems' => 1389, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 20, 'hem_lender_scale_criteria_id' => 19, 'applicable_hems' => 1940, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 21, 'hem_lender_scale_criteria_id' => 19, 'applicable_hems' => 2394, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 22, 'hem_lender_scale_criteria_id' => 19, 'applicable_hems' => 2918, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // SA
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 19, 'hem_lender_scale_criteria_id' => 20, 'applicable_hems' => 1546, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 20, 'hem_lender_scale_criteria_id' => 20, 'applicable_hems' => 2095, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 21, 'hem_lender_scale_criteria_id' => 20, 'applicable_hems' => 2550, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 22, 'hem_lender_scale_criteria_id' => 20, 'applicable_hems' => 3078, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // TAS
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 19, 'hem_lender_scale_criteria_id' => 21, 'applicable_hems' => 1602, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 20, 'hem_lender_scale_criteria_id' => 21, 'applicable_hems' => 2151, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 21, 'hem_lender_scale_criteria_id' => 21, 'applicable_hems' => 2607, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 22, 'hem_lender_scale_criteria_id' => 21, 'applicable_hems' => 3137, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // VIC
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 19, 'hem_lender_scale_criteria_id' => 22, 'applicable_hems' => 1505, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 20, 'hem_lender_scale_criteria_id' => 22, 'applicable_hems' => 2054, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 21, 'hem_lender_scale_criteria_id' => 22, 'applicable_hems' => 2510, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 22, 'hem_lender_scale_criteria_id' => 22, 'applicable_hems' => 3037, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // WA
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 19, 'hem_lender_scale_criteria_id' => 23, 'applicable_hems' => 1311, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 20, 'hem_lender_scale_criteria_id' => 23, 'applicable_hems' => 1863, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 21, 'hem_lender_scale_criteria_id' => 23, 'applicable_hems' => 2317, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 22, 'hem_lender_scale_criteria_id' => 23, 'applicable_hems' => 2839, 'created_at' => Date::now(), 'updated_at' => Date::now()],
        ]);
    }

    private function seedJointApplicant()
    {
        $this->command->info('Seeding Plenti joint applicant serviceability data.');

        HemServiceability::insert([
            // ACT
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 23, 'hem_lender_scale_criteria_id' => 16, 'applicable_hems' => 3202, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 24, 'hem_lender_scale_criteria_id' => 16, 'applicable_hems' => 4129, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 25, 'hem_lender_scale_criteria_id' => 16, 'applicable_hems' => 4468, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 26, 'hem_lender_scale_criteria_id' => 16, 'applicable_hems' => 4711, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // NSW
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 23, 'hem_lender_scale_criteria_id' => 17, 'applicable_hems' => 2985, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 24, 'hem_lender_scale_criteria_id' => 17, 'applicable_hems' => 3911, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 25, 'hem_lender_scale_criteria_id' => 17, 'applicable_hems' => 4250, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 26, 'hem_lender_scale_criteria_id' => 17, 'applicable_hems' => 4495, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // NT
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 23, 'hem_lender_scale_criteria_id' => 18, 'applicable_hems' => 3202, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 24, 'hem_lender_scale_criteria_id' => 18, 'applicable_hems' => 4129, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 25, 'hem_lender_scale_criteria_id' => 18, 'applicable_hems' => 4468, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 26, 'hem_lender_scale_criteria_id' => 18, 'applicable_hems' => 4711, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // QLD
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 23, 'hem_lender_scale_criteria_id' => 19, 'applicable_hems' => 2973, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 24, 'hem_lender_scale_criteria_id' => 19, 'applicable_hems' => 3898, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 25, 'hem_lender_scale_criteria_id' => 19, 'applicable_hems' => 4238, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 26, 'hem_lender_scale_criteria_id' => 19, 'applicable_hems' => 4483, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // SA
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 23, 'hem_lender_scale_criteria_id' => 20, 'applicable_hems' => 3129, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 24, 'hem_lender_scale_criteria_id' => 20, 'applicable_hems' => 4055, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 25, 'hem_lender_scale_criteria_id' => 20, 'applicable_hems' => 4394, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 26, 'hem_lender_scale_criteria_id' => 20, 'applicable_hems' => 4638, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // TAS
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 23, 'hem_lender_scale_criteria_id' => 21, 'applicable_hems' => 3185, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 24, 'hem_lender_scale_criteria_id' => 21, 'applicable_hems' => 4112, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 25, 'hem_lender_scale_criteria_id' => 21, 'applicable_hems' => 4451, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 26, 'hem_lender_scale_criteria_id' => 21, 'applicable_hems' => 4695, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // VIC
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 23, 'hem_lender_scale_criteria_id' => 22, 'applicable_hems' => 3088, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 24, 'hem_lender_scale_criteria_id' => 22, 'applicable_hems' => 4014, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 25, 'hem_lender_scale_criteria_id' => 22, 'applicable_hems' => 4353, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 26, 'hem_lender_scale_criteria_id' => 22, 'applicable_hems' => 4598, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // WA
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 23, 'hem_lender_scale_criteria_id' => 23, 'applicable_hems' => 2896, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 24, 'hem_lender_scale_criteria_id' => 23, 'applicable_hems' => 3821, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 25, 'hem_lender_scale_criteria_id' => 23, 'applicable_hems' => 4160, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::PLENTI, 'hem_lender_family_situation_id' => 26, 'hem_lender_scale_criteria_id' => 23, 'applicable_hems' => 4405, 'created_at' => Date::now(), 'updated_at' => Date::now()],
        ]);
    }
}
