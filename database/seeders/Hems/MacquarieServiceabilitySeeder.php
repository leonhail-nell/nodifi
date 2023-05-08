<?php

namespace Database\Seeders\Hems;

use App\Models\Central\HemServiceability;
use App\Models\Central\Lender;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Date;

class MacquarieServiceabilitySeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Macquarie serviceability data.');

        $this->seedSingleApplicant();
        $this->seedJointApplicant();
    }

    private function seedSingleApplicant()
    {
        $this->command->info('Seeding Macquarie single applicant serviceability data.');

        HemServiceability::insert([
            // 0 dependants
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 1, 'hem_lender_scale_criteria_id' => 1, 'applicable_hems' => 1483.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 1, 'hem_lender_scale_criteria_id' => 2, 'applicable_hems' => 1483.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 1, 'hem_lender_scale_criteria_id' => 3, 'applicable_hems' => 1483.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 1, 'hem_lender_scale_criteria_id' => 4, 'applicable_hems' => 1483.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 1, 'hem_lender_scale_criteria_id' => 5, 'applicable_hems' => 1483.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 1, 'hem_lender_scale_criteria_id' => 6, 'applicable_hems' => 1716.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 1, 'hem_lender_scale_criteria_id' => 7, 'applicable_hems' => 2036.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 1, 'hem_lender_scale_criteria_id' => 8, 'applicable_hems' => 2315.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 1, 'hem_lender_scale_criteria_id' => 9, 'applicable_hems' => 2681.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 1, 'hem_lender_scale_criteria_id' => 10, 'applicable_hems' => 2820.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 1, 'hem_lender_scale_criteria_id' => 11, 'applicable_hems' => 3038.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 1, 'hem_lender_scale_criteria_id' => 12, 'applicable_hems' => 3547.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 1, 'hem_lender_scale_criteria_id' => 13, 'applicable_hems' => 4056.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 1, 'hem_lender_scale_criteria_id' => 14, 'applicable_hems' => 4179.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 1, 'hem_lender_scale_criteria_id' => 15, 'applicable_hems' => 4179.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 1 dependants
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 2, 'hem_lender_scale_criteria_id' => 1, 'applicable_hems' => 1580.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 2, 'hem_lender_scale_criteria_id' => 2, 'applicable_hems' => 1580.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 2, 'hem_lender_scale_criteria_id' => 3, 'applicable_hems' => 1643.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 2, 'hem_lender_scale_criteria_id' => 4, 'applicable_hems' => 1729.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 2, 'hem_lender_scale_criteria_id' => 5, 'applicable_hems' => 1877.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 2, 'hem_lender_scale_criteria_id' => 6, 'applicable_hems' => 2109.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 2, 'hem_lender_scale_criteria_id' => 7, 'applicable_hems' => 2427.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 2, 'hem_lender_scale_criteria_id' => 8, 'applicable_hems' => 2704.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 2, 'hem_lender_scale_criteria_id' => 9, 'applicable_hems' => 3068.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 2, 'hem_lender_scale_criteria_id' => 10, 'applicable_hems' => 3205.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 2, 'hem_lender_scale_criteria_id' => 11, 'applicable_hems' => 3422.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 2, 'hem_lender_scale_criteria_id' => 12, 'applicable_hems' => 3928.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 2, 'hem_lender_scale_criteria_id' => 13, 'applicable_hems' => 4433.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 2, 'hem_lender_scale_criteria_id' => 14, 'applicable_hems' => 4555.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 2, 'hem_lender_scale_criteria_id' => 15, 'applicable_hems' => 4555.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 2 dependants
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 3, 'hem_lender_scale_criteria_id' => 1, 'applicable_hems' => 2007.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 3, 'hem_lender_scale_criteria_id' => 2, 'applicable_hems' => 2007.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 3, 'hem_lender_scale_criteria_id' => 3, 'applicable_hems' => 2069.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 3, 'hem_lender_scale_criteria_id' => 4, 'applicable_hems' => 2157.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 3, 'hem_lender_scale_criteria_id' => 5, 'applicable_hems' => 2305.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 3, 'hem_lender_scale_criteria_id' => 6, 'applicable_hems' => 2537.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 3, 'hem_lender_scale_criteria_id' => 7, 'applicable_hems' => 2856.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 3, 'hem_lender_scale_criteria_id' => 8, 'applicable_hems' => 3133.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 3, 'hem_lender_scale_criteria_id' => 9, 'applicable_hems' => 3498.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 3, 'hem_lender_scale_criteria_id' => 10, 'applicable_hems' => 3636.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 3, 'hem_lender_scale_criteria_id' => 11, 'applicable_hems' => 3853.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 3, 'hem_lender_scale_criteria_id' => 12, 'applicable_hems' => 4360.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 3, 'hem_lender_scale_criteria_id' => 13, 'applicable_hems' => 4867.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 3, 'hem_lender_scale_criteria_id' => 14, 'applicable_hems' => 4989.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 3, 'hem_lender_scale_criteria_id' => 15, 'applicable_hems' => 4989.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 3 dependants
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 4, 'hem_lender_scale_criteria_id' => 1, 'applicable_hems' => 2540.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 4, 'hem_lender_scale_criteria_id' => 2, 'applicable_hems' => 2540.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 4, 'hem_lender_scale_criteria_id' => 3, 'applicable_hems' => 2540.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 4, 'hem_lender_scale_criteria_id' => 4, 'applicable_hems' => 2629.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 4, 'hem_lender_scale_criteria_id' => 5, 'applicable_hems' => 2780.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 4, 'hem_lender_scale_criteria_id' => 6, 'applicable_hems' => 3016.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 4, 'hem_lender_scale_criteria_id' => 7, 'applicable_hems' => 3341.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 4, 'hem_lender_scale_criteria_id' => 8, 'applicable_hems' => 3624.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 4, 'hem_lender_scale_criteria_id' => 9, 'applicable_hems' => 3996.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 4, 'hem_lender_scale_criteria_id' => 10, 'applicable_hems' => 4136.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 4, 'hem_lender_scale_criteria_id' => 11, 'applicable_hems' => 4358.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 4, 'hem_lender_scale_criteria_id' => 12, 'applicable_hems' => 4875.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 4, 'hem_lender_scale_criteria_id' => 13, 'applicable_hems' => 5391.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 4, 'hem_lender_scale_criteria_id' => 14, 'applicable_hems' => 5515.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 4, 'hem_lender_scale_criteria_id' => 15, 'applicable_hems' => 5515.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 4 dependants
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 5, 'hem_lender_scale_criteria_id' => 1, 'applicable_hems' => 2893.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 5, 'hem_lender_scale_criteria_id' => 2, 'applicable_hems' => 2893.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 5, 'hem_lender_scale_criteria_id' => 3, 'applicable_hems' => 2893.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 5, 'hem_lender_scale_criteria_id' => 4, 'applicable_hems' => 3011.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 5, 'hem_lender_scale_criteria_id' => 5, 'applicable_hems' => 3213.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 5, 'hem_lender_scale_criteria_id' => 6, 'applicable_hems' => 3450.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 5, 'hem_lender_scale_criteria_id' => 7, 'applicable_hems' => 3776.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 5, 'hem_lender_scale_criteria_id' => 8, 'applicable_hems' => 4061.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 5, 'hem_lender_scale_criteria_id' => 9, 'applicable_hems' => 4435.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 5, 'hem_lender_scale_criteria_id' => 10, 'applicable_hems' => 4575.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 5, 'hem_lender_scale_criteria_id' => 11, 'applicable_hems' => 4798.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 5, 'hem_lender_scale_criteria_id' => 12, 'applicable_hems' => 5318.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 5, 'hem_lender_scale_criteria_id' => 13, 'applicable_hems' => 5836.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 5, 'hem_lender_scale_criteria_id' => 14, 'applicable_hems' => 5961.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 5, 'hem_lender_scale_criteria_id' => 15, 'applicable_hems' => 5961.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 5 dependants
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 6, 'hem_lender_scale_criteria_id' => 1, 'applicable_hems' => 3246.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 6, 'hem_lender_scale_criteria_id' => 2, 'applicable_hems' => 3246.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 6, 'hem_lender_scale_criteria_id' => 3, 'applicable_hems' => 3246.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 6, 'hem_lender_scale_criteria_id' => 4, 'applicable_hems' => 3393.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 6, 'hem_lender_scale_criteria_id' => 5, 'applicable_hems' => 3646.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 6, 'hem_lender_scale_criteria_id' => 6, 'applicable_hems' => 3884.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 6, 'hem_lender_scale_criteria_id' => 7, 'applicable_hems' => 4211.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 6, 'hem_lender_scale_criteria_id' => 8, 'applicable_hems' => 4498.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 6, 'hem_lender_scale_criteria_id' => 9, 'applicable_hems' => 4874.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 6, 'hem_lender_scale_criteria_id' => 10, 'applicable_hems' => 5014.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 6, 'hem_lender_scale_criteria_id' => 11, 'applicable_hems' => 5238.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 6, 'hem_lender_scale_criteria_id' => 12, 'applicable_hems' => 5761.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 6, 'hem_lender_scale_criteria_id' => 13, 'applicable_hems' => 6281.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 6, 'hem_lender_scale_criteria_id' => 14, 'applicable_hems' => 6407.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 6, 'hem_lender_scale_criteria_id' => 15, 'applicable_hems' => 6407.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 6 dependants
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 7, 'hem_lender_scale_criteria_id' => 1, 'applicable_hems' => 3599.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 7, 'hem_lender_scale_criteria_id' => 2, 'applicable_hems' => 3599.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 7, 'hem_lender_scale_criteria_id' => 3, 'applicable_hems' => 3599.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 7, 'hem_lender_scale_criteria_id' => 4, 'applicable_hems' => 3775.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 7, 'hem_lender_scale_criteria_id' => 5, 'applicable_hems' => 4079.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 7, 'hem_lender_scale_criteria_id' => 6, 'applicable_hems' => 4318.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 7, 'hem_lender_scale_criteria_id' => 7, 'applicable_hems' => 4646.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 7, 'hem_lender_scale_criteria_id' => 8, 'applicable_hems' => 4935.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 7, 'hem_lender_scale_criteria_id' => 9, 'applicable_hems' => 5313.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 7, 'hem_lender_scale_criteria_id' => 10, 'applicable_hems' => 5453.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 7, 'hem_lender_scale_criteria_id' => 11, 'applicable_hems' => 5678.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 7, 'hem_lender_scale_criteria_id' => 12, 'applicable_hems' => 6204.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 7, 'hem_lender_scale_criteria_id' => 13, 'applicable_hems' => 6726.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 7, 'hem_lender_scale_criteria_id' => 14, 'applicable_hems' => 6853.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 7, 'hem_lender_scale_criteria_id' => 15, 'applicable_hems' => 6853.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 7 dependants
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 8, 'hem_lender_scale_criteria_id' => 1, 'applicable_hems' => 3952.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 8, 'hem_lender_scale_criteria_id' => 2, 'applicable_hems' => 3952.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 8, 'hem_lender_scale_criteria_id' => 3, 'applicable_hems' => 3952.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 8, 'hem_lender_scale_criteria_id' => 4, 'applicable_hems' => 4157.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 8, 'hem_lender_scale_criteria_id' => 5, 'applicable_hems' => 4512.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 8, 'hem_lender_scale_criteria_id' => 6, 'applicable_hems' => 4752.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 8, 'hem_lender_scale_criteria_id' => 7, 'applicable_hems' => 5081.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 8, 'hem_lender_scale_criteria_id' => 8, 'applicable_hems' => 5372.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 8, 'hem_lender_scale_criteria_id' => 9, 'applicable_hems' => 5752.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 8, 'hem_lender_scale_criteria_id' => 10, 'applicable_hems' => 5892.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 8, 'hem_lender_scale_criteria_id' => 11, 'applicable_hems' => 6118.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 8, 'hem_lender_scale_criteria_id' => 12, 'applicable_hems' => 6647.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 8, 'hem_lender_scale_criteria_id' => 13, 'applicable_hems' => 7171.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 8, 'hem_lender_scale_criteria_id' => 14, 'applicable_hems' => 7299.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 8, 'hem_lender_scale_criteria_id' => 15, 'applicable_hems' => 7299.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 8 dependants
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 9, 'hem_lender_scale_criteria_id' => 1, 'applicable_hems' => 4305.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 9, 'hem_lender_scale_criteria_id' => 2, 'applicable_hems' => 4305.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 9, 'hem_lender_scale_criteria_id' => 3, 'applicable_hems' => 4305.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 9, 'hem_lender_scale_criteria_id' => 4, 'applicable_hems' => 4539.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 9, 'hem_lender_scale_criteria_id' => 5, 'applicable_hems' => 4945.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 9, 'hem_lender_scale_criteria_id' => 6, 'applicable_hems' => 5186.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 9, 'hem_lender_scale_criteria_id' => 7, 'applicable_hems' => 5516.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 9, 'hem_lender_scale_criteria_id' => 8, 'applicable_hems' => 5809.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 9, 'hem_lender_scale_criteria_id' => 9, 'applicable_hems' => 6191.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 9, 'hem_lender_scale_criteria_id' => 10, 'applicable_hems' => 6331.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 9, 'hem_lender_scale_criteria_id' => 11, 'applicable_hems' => 6558.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 9, 'hem_lender_scale_criteria_id' => 12, 'applicable_hems' => 7090.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 9, 'hem_lender_scale_criteria_id' => 13, 'applicable_hems' => 7616.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 9, 'hem_lender_scale_criteria_id' => 14, 'applicable_hems' => 7745.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 9, 'hem_lender_scale_criteria_id' => 15, 'applicable_hems' => 7745.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
        ]);
    }

    private function seedJointApplicant()
    {
        $this->command->info('Seeding Macquarie joint applicant serviceability data.');

        HemServiceability::insert([
            // 0 dependants
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 10, 'hem_lender_scale_criteria_id' => 1, 'applicable_hems' => 2729.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 10, 'hem_lender_scale_criteria_id' => 2, 'applicable_hems' => 2729.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 10, 'hem_lender_scale_criteria_id' => 3, 'applicable_hems' => 2729.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 10, 'hem_lender_scale_criteria_id' => 4, 'applicable_hems' => 2729.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 10, 'hem_lender_scale_criteria_id' => 5, 'applicable_hems' => 2729.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 10, 'hem_lender_scale_criteria_id' => 6, 'applicable_hems' => 2729.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 10, 'hem_lender_scale_criteria_id' => 7, 'applicable_hems' => 3050.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 10, 'hem_lender_scale_criteria_id' => 8, 'applicable_hems' => 3330.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 10, 'hem_lender_scale_criteria_id' => 9, 'applicable_hems' => 3696.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 10, 'hem_lender_scale_criteria_id' => 10, 'applicable_hems' => 3835.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 10, 'hem_lender_scale_criteria_id' => 11, 'applicable_hems' => 4054.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 10, 'hem_lender_scale_criteria_id' => 12, 'applicable_hems' => 4564.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 10, 'hem_lender_scale_criteria_id' => 13, 'applicable_hems' => 5073.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 10, 'hem_lender_scale_criteria_id' => 14, 'applicable_hems' => 5196.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 10, 'hem_lender_scale_criteria_id' => 15, 'applicable_hems' => 5196.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 1 dependants
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 11, 'hem_lender_scale_criteria_id' => 1, 'applicable_hems' => 3066.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 11, 'hem_lender_scale_criteria_id' => 2, 'applicable_hems' => 3066.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 11, 'hem_lender_scale_criteria_id' => 3, 'applicable_hems' => 3066.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 11, 'hem_lender_scale_criteria_id' => 4, 'applicable_hems' => 3066.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 11, 'hem_lender_scale_criteria_id' => 5, 'applicable_hems' => 3066.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 11, 'hem_lender_scale_criteria_id' => 6, 'applicable_hems' => 3066.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 11, 'hem_lender_scale_criteria_id' => 7, 'applicable_hems' => 3386.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 11, 'hem_lender_scale_criteria_id' => 8, 'applicable_hems' => 3664.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 11, 'hem_lender_scale_criteria_id' => 9, 'applicable_hems' => 4030.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 11, 'hem_lender_scale_criteria_id' => 10, 'applicable_hems' => 4168.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 11, 'hem_lender_scale_criteria_id' => 11, 'applicable_hems' => 4387.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 11, 'hem_lender_scale_criteria_id' => 12, 'applicable_hems' => 4895.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 11, 'hem_lender_scale_criteria_id' => 13, 'applicable_hems' => 5404.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 11, 'hem_lender_scale_criteria_id' => 14, 'applicable_hems' => 5526.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 11, 'hem_lender_scale_criteria_id' => 15, 'applicable_hems' => 5526.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 2 dependants
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 12, 'hem_lender_scale_criteria_id' => 1, 'applicable_hems' => 3347.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 12, 'hem_lender_scale_criteria_id' => 2, 'applicable_hems' => 3347.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 12, 'hem_lender_scale_criteria_id' => 3, 'applicable_hems' => 3347.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 12, 'hem_lender_scale_criteria_id' => 4, 'applicable_hems' => 3347.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 12, 'hem_lender_scale_criteria_id' => 5, 'applicable_hems' => 3347.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 12, 'hem_lender_scale_criteria_id' => 6, 'applicable_hems' => 3347.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 12, 'hem_lender_scale_criteria_id' => 7, 'applicable_hems' => 3667.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 12, 'hem_lender_scale_criteria_id' => 8, 'applicable_hems' => 3946.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 12, 'hem_lender_scale_criteria_id' => 9, 'applicable_hems' => 4312.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 12, 'hem_lender_scale_criteria_id' => 10, 'applicable_hems' => 4451.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 12, 'hem_lender_scale_criteria_id' => 11, 'applicable_hems' => 4669.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 12, 'hem_lender_scale_criteria_id' => 12, 'applicable_hems' => 5179.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 12, 'hem_lender_scale_criteria_id' => 13, 'applicable_hems' => 5687.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 12, 'hem_lender_scale_criteria_id' => 14, 'applicable_hems' => 5810.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 12, 'hem_lender_scale_criteria_id' => 15, 'applicable_hems' => 5810.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 3 dependants
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 13, 'hem_lender_scale_criteria_id' => 1, 'applicable_hems' => 3614.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 13, 'hem_lender_scale_criteria_id' => 2, 'applicable_hems' => 3614.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 13, 'hem_lender_scale_criteria_id' => 3, 'applicable_hems' => 3614.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 13, 'hem_lender_scale_criteria_id' => 4, 'applicable_hems' => 3614.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 13, 'hem_lender_scale_criteria_id' => 5, 'applicable_hems' => 3614.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 13, 'hem_lender_scale_criteria_id' => 6, 'applicable_hems' => 3614.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 13, 'hem_lender_scale_criteria_id' => 7, 'applicable_hems' => 3935.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 13, 'hem_lender_scale_criteria_id' => 8, 'applicable_hems' => 4215.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 13, 'hem_lender_scale_criteria_id' => 9, 'applicable_hems' => 4582.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 13, 'hem_lender_scale_criteria_id' => 10, 'applicable_hems' => 4721.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 13, 'hem_lender_scale_criteria_id' => 11, 'applicable_hems' => 4940.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 13, 'hem_lender_scale_criteria_id' => 12, 'applicable_hems' => 5451.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 13, 'hem_lender_scale_criteria_id' => 13, 'applicable_hems' => 5961.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 13, 'hem_lender_scale_criteria_id' => 14, 'applicable_hems' => 6084.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 13, 'hem_lender_scale_criteria_id' => 15, 'applicable_hems' => 6084.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 4 dependants
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 14, 'hem_lender_scale_criteria_id' => 1, 'applicable_hems' => 3909.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 14, 'hem_lender_scale_criteria_id' => 2, 'applicable_hems' => 3909.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 14, 'hem_lender_scale_criteria_id' => 3, 'applicable_hems' => 3909.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 14, 'hem_lender_scale_criteria_id' => 4, 'applicable_hems' => 3909.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 14, 'hem_lender_scale_criteria_id' => 5, 'applicable_hems' => 3909.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 14, 'hem_lender_scale_criteria_id' => 6, 'applicable_hems' => 3909.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 14, 'hem_lender_scale_criteria_id' => 7, 'applicable_hems' => 4230.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 14, 'hem_lender_scale_criteria_id' => 8, 'applicable_hems' => 4510.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 14, 'hem_lender_scale_criteria_id' => 9, 'applicable_hems' => 4878.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 14, 'hem_lender_scale_criteria_id' => 10, 'applicable_hems' => 5017.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 14, 'hem_lender_scale_criteria_id' => 11, 'applicable_hems' => 5236.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 14, 'hem_lender_scale_criteria_id' => 12, 'applicable_hems' => 5747.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 14, 'hem_lender_scale_criteria_id' => 13, 'applicable_hems' => 6257.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 14, 'hem_lender_scale_criteria_id' => 14, 'applicable_hems' => 6380.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 14, 'hem_lender_scale_criteria_id' => 15, 'applicable_hems' => 6380.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 5 dependants
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 15, 'hem_lender_scale_criteria_id' => 1, 'applicable_hems' => 4204.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 15, 'hem_lender_scale_criteria_id' => 2, 'applicable_hems' => 4204.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 15, 'hem_lender_scale_criteria_id' => 3, 'applicable_hems' => 4204.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 15, 'hem_lender_scale_criteria_id' => 4, 'applicable_hems' => 4204.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 15, 'hem_lender_scale_criteria_id' => 5, 'applicable_hems' => 4204.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 15, 'hem_lender_scale_criteria_id' => 6, 'applicable_hems' => 4204.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 15, 'hem_lender_scale_criteria_id' => 7, 'applicable_hems' => 4525.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 15, 'hem_lender_scale_criteria_id' => 8, 'applicable_hems' => 4805.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 15, 'hem_lender_scale_criteria_id' => 9, 'applicable_hems' => 5174.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 15, 'hem_lender_scale_criteria_id' => 10, 'applicable_hems' => 5313.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 15, 'hem_lender_scale_criteria_id' => 11, 'applicable_hems' => 5532.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 15, 'hem_lender_scale_criteria_id' => 12, 'applicable_hems' => 6043.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 15, 'hem_lender_scale_criteria_id' => 13, 'applicable_hems' => 6553.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 15, 'hem_lender_scale_criteria_id' => 14, 'applicable_hems' => 6676.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 15, 'hem_lender_scale_criteria_id' => 15, 'applicable_hems' => 6676.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 6 dependants
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 16, 'hem_lender_scale_criteria_id' => 1, 'applicable_hems' => 4499.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 16, 'hem_lender_scale_criteria_id' => 2, 'applicable_hems' => 4499.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 16, 'hem_lender_scale_criteria_id' => 3, 'applicable_hems' => 4499.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 16, 'hem_lender_scale_criteria_id' => 4, 'applicable_hems' => 4499.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 16, 'hem_lender_scale_criteria_id' => 5, 'applicable_hems' => 4499.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 16, 'hem_lender_scale_criteria_id' => 6, 'applicable_hems' => 4499.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 16, 'hem_lender_scale_criteria_id' => 7, 'applicable_hems' => 4820.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 16, 'hem_lender_scale_criteria_id' => 8, 'applicable_hems' => 5100.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 16, 'hem_lender_scale_criteria_id' => 9, 'applicable_hems' => 5470.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 16, 'hem_lender_scale_criteria_id' => 10, 'applicable_hems' => 5609.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 16, 'hem_lender_scale_criteria_id' => 11, 'applicable_hems' => 5828.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 16, 'hem_lender_scale_criteria_id' => 12, 'applicable_hems' => 6339.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 16, 'hem_lender_scale_criteria_id' => 13, 'applicable_hems' => 6849.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 16, 'hem_lender_scale_criteria_id' => 14, 'applicable_hems' => 6972.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 16, 'hem_lender_scale_criteria_id' => 15, 'applicable_hems' => 6972.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 7 dependants
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 17, 'hem_lender_scale_criteria_id' => 1, 'applicable_hems' => 4794.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 17, 'hem_lender_scale_criteria_id' => 2, 'applicable_hems' => 4794.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 17, 'hem_lender_scale_criteria_id' => 3, 'applicable_hems' => 4794.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 17, 'hem_lender_scale_criteria_id' => 4, 'applicable_hems' => 4794.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 17, 'hem_lender_scale_criteria_id' => 5, 'applicable_hems' => 4794.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 17, 'hem_lender_scale_criteria_id' => 6, 'applicable_hems' => 4794.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 17, 'hem_lender_scale_criteria_id' => 7, 'applicable_hems' => 5115.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 17, 'hem_lender_scale_criteria_id' => 8, 'applicable_hems' => 5395.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 17, 'hem_lender_scale_criteria_id' => 9, 'applicable_hems' => 5766.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 17, 'hem_lender_scale_criteria_id' => 10, 'applicable_hems' => 5905.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 17, 'hem_lender_scale_criteria_id' => 11, 'applicable_hems' => 6124.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 17, 'hem_lender_scale_criteria_id' => 12, 'applicable_hems' => 6635.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 17, 'hem_lender_scale_criteria_id' => 13, 'applicable_hems' => 7145.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 17, 'hem_lender_scale_criteria_id' => 14, 'applicable_hems' => 7268.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 17, 'hem_lender_scale_criteria_id' => 15, 'applicable_hems' => 7268.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 8 dependants
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 18, 'hem_lender_scale_criteria_id' => 1, 'applicable_hems' => 5089.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 18, 'hem_lender_scale_criteria_id' => 2, 'applicable_hems' => 5089.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 18, 'hem_lender_scale_criteria_id' => 3, 'applicable_hems' => 5089.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 18, 'hem_lender_scale_criteria_id' => 4, 'applicable_hems' => 5089.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 18, 'hem_lender_scale_criteria_id' => 5, 'applicable_hems' => 5089.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 18, 'hem_lender_scale_criteria_id' => 6, 'applicable_hems' => 5089.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 18, 'hem_lender_scale_criteria_id' => 7, 'applicable_hems' => 5410.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 18, 'hem_lender_scale_criteria_id' => 8, 'applicable_hems' => 5690.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 18, 'hem_lender_scale_criteria_id' => 9, 'applicable_hems' => 6062.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 18, 'hem_lender_scale_criteria_id' => 10, 'applicable_hems' => 6201.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 18, 'hem_lender_scale_criteria_id' => 11, 'applicable_hems' => 6420.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 18, 'hem_lender_scale_criteria_id' => 12, 'applicable_hems' => 6931.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 18, 'hem_lender_scale_criteria_id' => 13, 'applicable_hems' => 7441.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 18, 'hem_lender_scale_criteria_id' => 14, 'applicable_hems' => 7564.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 18, 'hem_lender_scale_criteria_id' => 15, 'applicable_hems' => 7564.00, 'created_at' => Date::now(), 'updated_at' => Date::now()],
        ]);
    }
}
