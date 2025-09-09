<?php

declare(strict_types=1);

namespace Database\Seeders\Knowledge;

use App\Models\Knowledge\HemServiceability;
use App\Models\Knowledge\Lender;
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
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 1, 'hem_lender_scale_criteria_id' => 1, 'applicable_hems' => 1811, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 1, 'hem_lender_scale_criteria_id' => 2, 'applicable_hems' => 1811, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 1, 'hem_lender_scale_criteria_id' => 3, 'applicable_hems' => 1811, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 1, 'hem_lender_scale_criteria_id' => 4, 'applicable_hems' => 1811, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 1, 'hem_lender_scale_criteria_id' => 5, 'applicable_hems' => 1811, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 1, 'hem_lender_scale_criteria_id' => 6, 'applicable_hems' => 1811, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 1, 'hem_lender_scale_criteria_id' => 7, 'applicable_hems' => 2135, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 1, 'hem_lender_scale_criteria_id' => 8, 'applicable_hems' => 2434, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 1, 'hem_lender_scale_criteria_id' => 9, 'applicable_hems' => 2826, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 1, 'hem_lender_scale_criteria_id' => 10, 'applicable_hems' => 2989, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 1, 'hem_lender_scale_criteria_id' => 11, 'applicable_hems' => 3196, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 1, 'hem_lender_scale_criteria_id' => 12, 'applicable_hems' => 3718, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 1, 'hem_lender_scale_criteria_id' => 13, 'applicable_hems' => 4201, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 1, 'hem_lender_scale_criteria_id' => 14, 'applicable_hems' => 4428, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 1, 'hem_lender_scale_criteria_id' => 15, 'applicable_hems' => 4428, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 1 dependants
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 2, 'hem_lender_scale_criteria_id' => 1, 'applicable_hems' => 1709, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 2, 'hem_lender_scale_criteria_id' => 2, 'applicable_hems' => 1709, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 2, 'hem_lender_scale_criteria_id' => 3, 'applicable_hems' => 1777, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 2, 'hem_lender_scale_criteria_id' => 4, 'applicable_hems' => 1866, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 2, 'hem_lender_scale_criteria_id' => 5, 'applicable_hems' => 2022, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 2, 'hem_lender_scale_criteria_id' => 6, 'applicable_hems' => 2262, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 2, 'hem_lender_scale_criteria_id' => 7, 'applicable_hems' => 2588, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 2, 'hem_lender_scale_criteria_id' => 8, 'applicable_hems' => 2889, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 2, 'hem_lender_scale_criteria_id' => 9, 'applicable_hems' => 3283, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 2, 'hem_lender_scale_criteria_id' => 10, 'applicable_hems' => 3447, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 2, 'hem_lender_scale_criteria_id' => 11, 'applicable_hems' => 3656, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 2, 'hem_lender_scale_criteria_id' => 12, 'applicable_hems' => 4182, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 2, 'hem_lender_scale_criteria_id' => 13, 'applicable_hems' => 4669, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 2, 'hem_lender_scale_criteria_id' => 14, 'applicable_hems' => 4897, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 2, 'hem_lender_scale_criteria_id' => 15, 'applicable_hems' => 4897, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 2 dependants
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 3, 'hem_lender_scale_criteria_id' => 1, 'applicable_hems' => 2168, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 3, 'hem_lender_scale_criteria_id' => 2, 'applicable_hems' => 2168, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 3, 'hem_lender_scale_criteria_id' => 3, 'applicable_hems' => 2235, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 3, 'hem_lender_scale_criteria_id' => 4, 'applicable_hems' => 2325, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 3, 'hem_lender_scale_criteria_id' => 5, 'applicable_hems' => 2481, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 3, 'hem_lender_scale_criteria_id' => 6, 'applicable_hems' => 2721, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 3, 'hem_lender_scale_criteria_id' => 7, 'applicable_hems' => 3047, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 3, 'hem_lender_scale_criteria_id' => 8, 'applicable_hems' => 3349, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 3, 'hem_lender_scale_criteria_id' => 9, 'applicable_hems' => 3744, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 3, 'hem_lender_scale_criteria_id' => 10, 'applicable_hems' => 3908, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 3, 'hem_lender_scale_criteria_id' => 11, 'applicable_hems' => 4117, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 3, 'hem_lender_scale_criteria_id' => 12, 'applicable_hems' => 4644, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 3, 'hem_lender_scale_criteria_id' => 13, 'applicable_hems' => 5131, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 3, 'hem_lender_scale_criteria_id' => 14, 'applicable_hems' => 5360, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 3, 'hem_lender_scale_criteria_id' => 15, 'applicable_hems' => 5360, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 3 dependants
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 4, 'hem_lender_scale_criteria_id' => 1, 'applicable_hems' => 2694, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 4, 'hem_lender_scale_criteria_id' => 2, 'applicable_hems' => 2694, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 4, 'hem_lender_scale_criteria_id' => 3, 'applicable_hems' => 2694, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 4, 'hem_lender_scale_criteria_id' => 4, 'applicable_hems' => 2784, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 4, 'hem_lender_scale_criteria_id' => 5, 'applicable_hems' => 2940, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 4, 'hem_lender_scale_criteria_id' => 6, 'applicable_hems' => 3180, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 4, 'hem_lender_scale_criteria_id' => 7, 'applicable_hems' => 3507, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 4, 'hem_lender_scale_criteria_id' => 8, 'applicable_hems' => 3809, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 4, 'hem_lender_scale_criteria_id' => 9, 'applicable_hems' => 4204, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 4, 'hem_lender_scale_criteria_id' => 10, 'applicable_hems' => 4369, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 4, 'hem_lender_scale_criteria_id' => 11, 'applicable_hems' => 4578, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 4, 'hem_lender_scale_criteria_id' => 12, 'applicable_hems' => 5106, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 4, 'hem_lender_scale_criteria_id' => 13, 'applicable_hems' => 5594, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 4, 'hem_lender_scale_criteria_id' => 14, 'applicable_hems' => 5823, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 4, 'hem_lender_scale_criteria_id' => 15, 'applicable_hems' => 5823, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 4 dependants
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 5, 'hem_lender_scale_criteria_id' => 1, 'applicable_hems' => 2989, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 5, 'hem_lender_scale_criteria_id' => 2, 'applicable_hems' => 2989, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 5, 'hem_lender_scale_criteria_id' => 3, 'applicable_hems' => 2989, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 5, 'hem_lender_scale_criteria_id' => 4, 'applicable_hems' => 3109, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 5, 'hem_lender_scale_criteria_id' => 5, 'applicable_hems' => 3317, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 5, 'hem_lender_scale_criteria_id' => 6, 'applicable_hems' => 3637, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 5, 'hem_lender_scale_criteria_id' => 7, 'applicable_hems' => 3965, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 5, 'hem_lender_scale_criteria_id' => 8, 'applicable_hems' => 4268, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 5, 'hem_lender_scale_criteria_id' => 9, 'applicable_hems' => 4664, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 5, 'hem_lender_scale_criteria_id' => 10, 'applicable_hems' => 4829, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 5, 'hem_lender_scale_criteria_id' => 11, 'applicable_hems' => 5039, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 5, 'hem_lender_scale_criteria_id' => 12, 'applicable_hems' => 5569, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 5, 'hem_lender_scale_criteria_id' => 13, 'applicable_hems' => 6059, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 5, 'hem_lender_scale_criteria_id' => 14, 'applicable_hems' => 6288, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 5, 'hem_lender_scale_criteria_id' => 15, 'applicable_hems' => 6288, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 5 dependants
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 6, 'hem_lender_scale_criteria_id' => 1, 'applicable_hems' => 3284, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 6, 'hem_lender_scale_criteria_id' => 2, 'applicable_hems' => 3284, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 6, 'hem_lender_scale_criteria_id' => 3, 'applicable_hems' => 3284, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 6, 'hem_lender_scale_criteria_id' => 4, 'applicable_hems' => 3434, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 6, 'hem_lender_scale_criteria_id' => 5, 'applicable_hems' => 3694, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 6, 'hem_lender_scale_criteria_id' => 6, 'applicable_hems' => 4094, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 6, 'hem_lender_scale_criteria_id' => 7, 'applicable_hems' => 4423, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 6, 'hem_lender_scale_criteria_id' => 8, 'applicable_hems' => 4727, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 6, 'hem_lender_scale_criteria_id' => 9, 'applicable_hems' => 5124, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 6, 'hem_lender_scale_criteria_id' => 10, 'applicable_hems' => 5289, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 6, 'hem_lender_scale_criteria_id' => 11, 'applicable_hems' => 5500, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 6, 'hem_lender_scale_criteria_id' => 12, 'applicable_hems' => 6032, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 6, 'hem_lender_scale_criteria_id' => 13, 'applicable_hems' => 6524, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 6, 'hem_lender_scale_criteria_id' => 14, 'applicable_hems' => 6753, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 6, 'hem_lender_scale_criteria_id' => 15, 'applicable_hems' => 6753, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 6 dependants
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 7, 'hem_lender_scale_criteria_id' => 1, 'applicable_hems' => 3579, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 7, 'hem_lender_scale_criteria_id' => 2, 'applicable_hems' => 3579, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 7, 'hem_lender_scale_criteria_id' => 3, 'applicable_hems' => 3579, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 7, 'hem_lender_scale_criteria_id' => 4, 'applicable_hems' => 3759, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 7, 'hem_lender_scale_criteria_id' => 5, 'applicable_hems' => 4071, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 7, 'hem_lender_scale_criteria_id' => 6, 'applicable_hems' => 4551, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 7, 'hem_lender_scale_criteria_id' => 7, 'applicable_hems' => 4881, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 7, 'hem_lender_scale_criteria_id' => 8, 'applicable_hems' => 5186, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 7, 'hem_lender_scale_criteria_id' => 9, 'applicable_hems' => 5584, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 7, 'hem_lender_scale_criteria_id' => 10, 'applicable_hems' => 5749, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 7, 'hem_lender_scale_criteria_id' => 11, 'applicable_hems' => 5961, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 7, 'hem_lender_scale_criteria_id' => 12, 'applicable_hems' => 6495, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 7, 'hem_lender_scale_criteria_id' => 13, 'applicable_hems' => 6989, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 7, 'hem_lender_scale_criteria_id' => 14, 'applicable_hems' => 7218, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 7, 'hem_lender_scale_criteria_id' => 15, 'applicable_hems' => 7218, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 7 dependants
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 8, 'hem_lender_scale_criteria_id' => 1, 'applicable_hems' => 3874, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 8, 'hem_lender_scale_criteria_id' => 2, 'applicable_hems' => 3874, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 8, 'hem_lender_scale_criteria_id' => 3, 'applicable_hems' => 3874, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 8, 'hem_lender_scale_criteria_id' => 4, 'applicable_hems' => 4084, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 8, 'hem_lender_scale_criteria_id' => 5, 'applicable_hems' => 4448, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 8, 'hem_lender_scale_criteria_id' => 6, 'applicable_hems' => 5008, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 8, 'hem_lender_scale_criteria_id' => 7, 'applicable_hems' => 5339, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 8, 'hem_lender_scale_criteria_id' => 8, 'applicable_hems' => 5645, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 8, 'hem_lender_scale_criteria_id' => 9, 'applicable_hems' => 6044, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 8, 'hem_lender_scale_criteria_id' => 10, 'applicable_hems' => 6209, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 8, 'hem_lender_scale_criteria_id' => 11, 'applicable_hems' => 6422, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 8, 'hem_lender_scale_criteria_id' => 12, 'applicable_hems' => 6958, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 8, 'hem_lender_scale_criteria_id' => 13, 'applicable_hems' => 7454, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 8, 'hem_lender_scale_criteria_id' => 14, 'applicable_hems' => 7683, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 8, 'hem_lender_scale_criteria_id' => 15, 'applicable_hems' => 7683, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 8 dependants
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 9, 'hem_lender_scale_criteria_id' => 1, 'applicable_hems' => 4169, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 9, 'hem_lender_scale_criteria_id' => 2, 'applicable_hems' => 4169, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 9, 'hem_lender_scale_criteria_id' => 3, 'applicable_hems' => 4169, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 9, 'hem_lender_scale_criteria_id' => 4, 'applicable_hems' => 4409, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 9, 'hem_lender_scale_criteria_id' => 5, 'applicable_hems' => 4825, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 9, 'hem_lender_scale_criteria_id' => 6, 'applicable_hems' => 5465, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 9, 'hem_lender_scale_criteria_id' => 7, 'applicable_hems' => 5797, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 9, 'hem_lender_scale_criteria_id' => 8, 'applicable_hems' => 6104, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 9, 'hem_lender_scale_criteria_id' => 9, 'applicable_hems' => 6504, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 9, 'hem_lender_scale_criteria_id' => 10, 'applicable_hems' => 6669, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 9, 'hem_lender_scale_criteria_id' => 11, 'applicable_hems' => 6883, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 9, 'hem_lender_scale_criteria_id' => 12, 'applicable_hems' => 7421, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 9, 'hem_lender_scale_criteria_id' => 13, 'applicable_hems' => 7919, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 9, 'hem_lender_scale_criteria_id' => 14, 'applicable_hems' => 8148, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 9, 'hem_lender_scale_criteria_id' => 15, 'applicable_hems' => 8148, 'created_at' => Date::now(), 'updated_at' => Date::now()],
        ]);
    }

    private function seedJointApplicant()
    {
        $this->command->info('Seeding Macquarie joint applicant serviceability data.');

        HemServiceability::insert([
            // 0 dependants
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 10, 'hem_lender_scale_criteria_id' => 1, 'applicable_hems' => 2358, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 10, 'hem_lender_scale_criteria_id' => 2, 'applicable_hems' => 2358, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 10, 'hem_lender_scale_criteria_id' => 3, 'applicable_hems' => 2425, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 10, 'hem_lender_scale_criteria_id' => 4, 'applicable_hems' => 2515, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 10, 'hem_lender_scale_criteria_id' => 5, 'applicable_hems' => 2670, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 10, 'hem_lender_scale_criteria_id' => 6, 'applicable_hems' => 2908, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 10, 'hem_lender_scale_criteria_id' => 7, 'applicable_hems' => 3233, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 10, 'hem_lender_scale_criteria_id' => 8, 'applicable_hems' => 3533, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 10, 'hem_lender_scale_criteria_id' => 9, 'applicable_hems' => 3925, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 10, 'hem_lender_scale_criteria_id' => 10, 'applicable_hems' => 4089, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 10, 'hem_lender_scale_criteria_id' => 11, 'applicable_hems' => 4296, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 10, 'hem_lender_scale_criteria_id' => 12, 'applicable_hems' => 4820, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 10, 'hem_lender_scale_criteria_id' => 13, 'applicable_hems' => 5305, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 10, 'hem_lender_scale_criteria_id' => 14, 'applicable_hems' => 5532, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 10, 'hem_lender_scale_criteria_id' => 15, 'applicable_hems' => 5532, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 1 dependants
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 11, 'hem_lender_scale_criteria_id' => 1, 'applicable_hems' => 2790, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 11, 'hem_lender_scale_criteria_id' => 2, 'applicable_hems' => 2790, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 11, 'hem_lender_scale_criteria_id' => 3, 'applicable_hems' => 2790, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 11, 'hem_lender_scale_criteria_id' => 4, 'applicable_hems' => 2879, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 11, 'hem_lender_scale_criteria_id' => 5, 'applicable_hems' => 3034, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 11, 'hem_lender_scale_criteria_id' => 6, 'applicable_hems' => 3272, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 11, 'hem_lender_scale_criteria_id' => 7, 'applicable_hems' => 3597, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 11, 'hem_lender_scale_criteria_id' => 8, 'applicable_hems' => 3897, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 11, 'hem_lender_scale_criteria_id' => 9, 'applicable_hems' => 4289, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 11, 'hem_lender_scale_criteria_id' => 10, 'applicable_hems' => 4452, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 11, 'hem_lender_scale_criteria_id' => 11, 'applicable_hems' => 4660, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 11, 'hem_lender_scale_criteria_id' => 12, 'applicable_hems' => 5183, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 11, 'hem_lender_scale_criteria_id' => 13, 'applicable_hems' => 5667, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 11, 'hem_lender_scale_criteria_id' => 14, 'applicable_hems' => 5894, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 11, 'hem_lender_scale_criteria_id' => 15, 'applicable_hems' => 5894, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 2 dependants
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 12, 'hem_lender_scale_criteria_id' => 1, 'applicable_hems' => 3092, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 12, 'hem_lender_scale_criteria_id' => 2, 'applicable_hems' => 3092, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 12, 'hem_lender_scale_criteria_id' => 3, 'applicable_hems' => 3092, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 12, 'hem_lender_scale_criteria_id' => 4, 'applicable_hems' => 3182, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 12, 'hem_lender_scale_criteria_id' => 5, 'applicable_hems' => 3337, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 12, 'hem_lender_scale_criteria_id' => 6, 'applicable_hems' => 3574, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 12, 'hem_lender_scale_criteria_id' => 7, 'applicable_hems' => 3898, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 12, 'hem_lender_scale_criteria_id' => 8, 'applicable_hems' => 4198, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 12, 'hem_lender_scale_criteria_id' => 9, 'applicable_hems' => 4589, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 12, 'hem_lender_scale_criteria_id' => 10, 'applicable_hems' => 4753, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 12, 'hem_lender_scale_criteria_id' => 11, 'applicable_hems' => 4960, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 12, 'hem_lender_scale_criteria_id' => 12, 'applicable_hems' => 5482, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 12, 'hem_lender_scale_criteria_id' => 13, 'applicable_hems' => 5966, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 12, 'hem_lender_scale_criteria_id' => 14, 'applicable_hems' => 6193, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 12, 'hem_lender_scale_criteria_id' => 15, 'applicable_hems' => 6193, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 3 dependants
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 13, 'hem_lender_scale_criteria_id' => 1, 'applicable_hems' => 3433, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 13, 'hem_lender_scale_criteria_id' => 2, 'applicable_hems' => 3433, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 13, 'hem_lender_scale_criteria_id' => 3, 'applicable_hems' => 3433, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 13, 'hem_lender_scale_criteria_id' => 4, 'applicable_hems' => 3433, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 13, 'hem_lender_scale_criteria_id' => 5, 'applicable_hems' => 3588, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 13, 'hem_lender_scale_criteria_id' => 6, 'applicable_hems' => 3825, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 13, 'hem_lender_scale_criteria_id' => 7, 'applicable_hems' => 4149, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 13, 'hem_lender_scale_criteria_id' => 8, 'applicable_hems' => 4449, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 13, 'hem_lender_scale_criteria_id' => 9, 'applicable_hems' => 4840, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 13, 'hem_lender_scale_criteria_id' => 10, 'applicable_hems' => 5003, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 13, 'hem_lender_scale_criteria_id' => 11, 'applicable_hems' => 5210, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 13, 'hem_lender_scale_criteria_id' => 12, 'applicable_hems' => 5733, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 13, 'hem_lender_scale_criteria_id' => 13, 'applicable_hems' => 6216, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 13, 'hem_lender_scale_criteria_id' => 14, 'applicable_hems' => 6443, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 13, 'hem_lender_scale_criteria_id' => 15, 'applicable_hems' => 6443, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 4 dependants
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 14, 'hem_lender_scale_criteria_id' => 1, 'applicable_hems' => 3792, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 14, 'hem_lender_scale_criteria_id' => 2, 'applicable_hems' => 3792, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 14, 'hem_lender_scale_criteria_id' => 3, 'applicable_hems' => 3769, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 14, 'hem_lender_scale_criteria_id' => 4, 'applicable_hems' => 3739, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 14, 'hem_lender_scale_criteria_id' => 5, 'applicable_hems' => 3894, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 14, 'hem_lender_scale_criteria_id' => 6, 'applicable_hems' => 4131, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 14, 'hem_lender_scale_criteria_id' => 7, 'applicable_hems' => 4455, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 14, 'hem_lender_scale_criteria_id' => 8, 'applicable_hems' => 4755, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 14, 'hem_lender_scale_criteria_id' => 9, 'applicable_hems' => 5145, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 14, 'hem_lender_scale_criteria_id' => 10, 'applicable_hems' => 5308, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 14, 'hem_lender_scale_criteria_id' => 11, 'applicable_hems' => 5515, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 14, 'hem_lender_scale_criteria_id' => 12, 'applicable_hems' => 6038, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 14, 'hem_lender_scale_criteria_id' => 13, 'applicable_hems' => 6520, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 14, 'hem_lender_scale_criteria_id' => 14, 'applicable_hems' => 6747, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 14, 'hem_lender_scale_criteria_id' => 15, 'applicable_hems' => 6747, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 5 dependants
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 15, 'hem_lender_scale_criteria_id' => 1, 'applicable_hems' => 4151, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 15, 'hem_lender_scale_criteria_id' => 2, 'applicable_hems' => 4151, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 15, 'hem_lender_scale_criteria_id' => 3, 'applicable_hems' => 4105, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 15, 'hem_lender_scale_criteria_id' => 4, 'applicable_hems' => 4045, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 15, 'hem_lender_scale_criteria_id' => 5, 'applicable_hems' => 4200, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 15, 'hem_lender_scale_criteria_id' => 6, 'applicable_hems' => 4437, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 15, 'hem_lender_scale_criteria_id' => 7, 'applicable_hems' => 4761, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 15, 'hem_lender_scale_criteria_id' => 8, 'applicable_hems' => 5061, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 15, 'hem_lender_scale_criteria_id' => 9, 'applicable_hems' => 5450, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 15, 'hem_lender_scale_criteria_id' => 10, 'applicable_hems' => 5613, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 15, 'hem_lender_scale_criteria_id' => 11, 'applicable_hems' => 5820, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 15, 'hem_lender_scale_criteria_id' => 12, 'applicable_hems' => 6343, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 15, 'hem_lender_scale_criteria_id' => 13, 'applicable_hems' => 6824, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 15, 'hem_lender_scale_criteria_id' => 14, 'applicable_hems' => 7051, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 15, 'hem_lender_scale_criteria_id' => 15, 'applicable_hems' => 7051, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 6 dependants
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 16, 'hem_lender_scale_criteria_id' => 1, 'applicable_hems' => 4510, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 16, 'hem_lender_scale_criteria_id' => 2, 'applicable_hems' => 4510, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 16, 'hem_lender_scale_criteria_id' => 3, 'applicable_hems' => 4441, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 16, 'hem_lender_scale_criteria_id' => 4, 'applicable_hems' => 4351, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 16, 'hem_lender_scale_criteria_id' => 5, 'applicable_hems' => 4506, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 16, 'hem_lender_scale_criteria_id' => 6, 'applicable_hems' => 4743, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 16, 'hem_lender_scale_criteria_id' => 7, 'applicable_hems' => 5067, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 16, 'hem_lender_scale_criteria_id' => 8, 'applicable_hems' => 5367, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 16, 'hem_lender_scale_criteria_id' => 9, 'applicable_hems' => 5755, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 16, 'hem_lender_scale_criteria_id' => 10, 'applicable_hems' => 5918, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 16, 'hem_lender_scale_criteria_id' => 11, 'applicable_hems' => 6125, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 16, 'hem_lender_scale_criteria_id' => 12, 'applicable_hems' => 6648, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 16, 'hem_lender_scale_criteria_id' => 13, 'applicable_hems' => 7128, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 16, 'hem_lender_scale_criteria_id' => 14, 'applicable_hems' => 7355, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 16, 'hem_lender_scale_criteria_id' => 15, 'applicable_hems' => 7355, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 7 dependants
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 17, 'hem_lender_scale_criteria_id' => 1, 'applicable_hems' => 4869, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 17, 'hem_lender_scale_criteria_id' => 2, 'applicable_hems' => 4869, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 17, 'hem_lender_scale_criteria_id' => 3, 'applicable_hems' => 4777, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 17, 'hem_lender_scale_criteria_id' => 4, 'applicable_hems' => 4657, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 17, 'hem_lender_scale_criteria_id' => 5, 'applicable_hems' => 4812, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 17, 'hem_lender_scale_criteria_id' => 6, 'applicable_hems' => 5049, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 17, 'hem_lender_scale_criteria_id' => 7, 'applicable_hems' => 5373, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 17, 'hem_lender_scale_criteria_id' => 8, 'applicable_hems' => 5673, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 17, 'hem_lender_scale_criteria_id' => 9, 'applicable_hems' => 6060, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 17, 'hem_lender_scale_criteria_id' => 10, 'applicable_hems' => 6223, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 17, 'hem_lender_scale_criteria_id' => 11, 'applicable_hems' => 6430, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 17, 'hem_lender_scale_criteria_id' => 12, 'applicable_hems' => 6953, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 17, 'hem_lender_scale_criteria_id' => 13, 'applicable_hems' => 7432, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 17, 'hem_lender_scale_criteria_id' => 14, 'applicable_hems' => 7659, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 17, 'hem_lender_scale_criteria_id' => 15, 'applicable_hems' => 7659, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // 8 dependants
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 18, 'hem_lender_scale_criteria_id' => 1, 'applicable_hems' => 5228, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 18, 'hem_lender_scale_criteria_id' => 2, 'applicable_hems' => 5228, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 18, 'hem_lender_scale_criteria_id' => 3, 'applicable_hems' => 5113, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 18, 'hem_lender_scale_criteria_id' => 4, 'applicable_hems' => 4963, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 18, 'hem_lender_scale_criteria_id' => 5, 'applicable_hems' => 5118, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 18, 'hem_lender_scale_criteria_id' => 6, 'applicable_hems' => 5355, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 18, 'hem_lender_scale_criteria_id' => 7, 'applicable_hems' => 5679, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 18, 'hem_lender_scale_criteria_id' => 8, 'applicable_hems' => 5979, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 18, 'hem_lender_scale_criteria_id' => 9, 'applicable_hems' => 6365, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 18, 'hem_lender_scale_criteria_id' => 10, 'applicable_hems' => 6528, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 18, 'hem_lender_scale_criteria_id' => 11, 'applicable_hems' => 6735, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 18, 'hem_lender_scale_criteria_id' => 12, 'applicable_hems' => 7258, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 18, 'hem_lender_scale_criteria_id' => 13, 'applicable_hems' => 7736, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 18, 'hem_lender_scale_criteria_id' => 14, 'applicable_hems' => 7963, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['lender_id' => Lender::MACQUARIE, 'hem_lender_family_situation_id' => 18, 'hem_lender_scale_criteria_id' => 15, 'applicable_hems' => 7963, 'created_at' => Date::now(), 'updated_at' => Date::now()],
        ]);
    }
}
