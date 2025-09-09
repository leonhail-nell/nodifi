<?php

declare(strict_types=1);

namespace Database\Seeders\Knowledge;

use App\Models\Knowledge\HemFamilySituation;
use App\Models\Knowledge\HemLenderFamilySituation;
use App\Models\Knowledge\Lender;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Date;

class HemLenderFamilySituationSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedMacquarie();
        $this->seedPlenti();
        $this->seedPepper();
        $this->seedLatitude();
        $this->seedWisr();
    }

    private function seedMacquarie()
    {
        $this->command->info('Seeding Macquarie lender family situations');

        HemLenderFamilySituation::insert([
            // Single
            ['id' => 1, 'lender_id' => Lender::MACQUARIE, 'hem_family_situation_id' => HemFamilySituation::SINGLE_0_DEPENDANTS, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 2, 'lender_id' => Lender::MACQUARIE, 'hem_family_situation_id' => HemFamilySituation::SINGLE_1_DEPENDANT, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 3, 'lender_id' => Lender::MACQUARIE, 'hem_family_situation_id' => HemFamilySituation::SINGLE_2_DEPENDANTS, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 4, 'lender_id' => Lender::MACQUARIE, 'hem_family_situation_id' => HemFamilySituation::SINGLE_3_DEPENDANTS, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 5, 'lender_id' => Lender::MACQUARIE, 'hem_family_situation_id' => HemFamilySituation::SINGLE_4_DEPENDANTS, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 6, 'lender_id' => Lender::MACQUARIE, 'hem_family_situation_id' => HemFamilySituation::SINGLE_5_DEPENDANTS, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 7, 'lender_id' => Lender::MACQUARIE, 'hem_family_situation_id' => HemFamilySituation::SINGLE_6_DEPENDANTS, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 8, 'lender_id' => Lender::MACQUARIE, 'hem_family_situation_id' => HemFamilySituation::SINGLE_7_DEPENDANTS, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 9, 'lender_id' => Lender::MACQUARIE, 'hem_family_situation_id' => HemFamilySituation::SINGLE_8_DEPENDANTS, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // Partnered
            ['id' => 10, 'lender_id' => Lender::MACQUARIE, 'hem_family_situation_id' => HemFamilySituation::PARTNERED_0_DEPENDANTS, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 11, 'lender_id' => Lender::MACQUARIE, 'hem_family_situation_id' => HemFamilySituation::PARTNERED_1_DEPENDANT, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 12, 'lender_id' => Lender::MACQUARIE, 'hem_family_situation_id' => HemFamilySituation::PARTNERED_2_DEPENDANTS, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 13, 'lender_id' => Lender::MACQUARIE, 'hem_family_situation_id' => HemFamilySituation::PARTNERED_3_DEPENDANTS, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 14, 'lender_id' => Lender::MACQUARIE, 'hem_family_situation_id' => HemFamilySituation::PARTNERED_4_DEPENDANTS, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 15, 'lender_id' => Lender::MACQUARIE, 'hem_family_situation_id' => HemFamilySituation::PARTNERED_5_DEPENDANTS, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 16, 'lender_id' => Lender::MACQUARIE, 'hem_family_situation_id' => HemFamilySituation::PARTNERED_6_DEPENDANTS, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 17, 'lender_id' => Lender::MACQUARIE, 'hem_family_situation_id' => HemFamilySituation::PARTNERED_7_DEPENDANTS, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 18, 'lender_id' => Lender::MACQUARIE, 'hem_family_situation_id' => HemFamilySituation::PARTNERED_8_DEPENDANTS, 'created_at' => Date::now(), 'updated_at' => Date::now()],
        ]);
    }

    private function seedPlenti()
    {
        $this->command->info('Seeding Plenti lender family situations');

        HemLenderFamilySituation::insert([
            // Single
            ['id' => 19, 'lender_id' => Lender::PLENTI, 'hem_family_situation_id' => HemFamilySituation::SINGLE_0_DEPENDANTS, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 20, 'lender_id' => Lender::PLENTI, 'hem_family_situation_id' => HemFamilySituation::SINGLE_1_DEPENDANT, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 21, 'lender_id' => Lender::PLENTI, 'hem_family_situation_id' => HemFamilySituation::SINGLE_2_DEPENDANTS, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 22, 'lender_id' => Lender::PLENTI, 'hem_family_situation_id' => HemFamilySituation::SINGLE_3_DEPENDANTS, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // Partnered
            ['id' => 23, 'lender_id' => Lender::PLENTI, 'hem_family_situation_id' => HemFamilySituation::PARTNERED_0_DEPENDANTS, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 24, 'lender_id' => Lender::PLENTI, 'hem_family_situation_id' => HemFamilySituation::PARTNERED_1_DEPENDANT, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 25, 'lender_id' => Lender::PLENTI, 'hem_family_situation_id' => HemFamilySituation::PARTNERED_2_DEPENDANTS, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 26, 'lender_id' => Lender::PLENTI, 'hem_family_situation_id' => HemFamilySituation::PARTNERED_3_DEPENDANTS, 'created_at' => Date::now(), 'updated_at' => Date::now()],
        ]);
    }

    private function seedPepper()
    {
        $this->command->info('Seeding Pepper lender family situations');

        HemLenderFamilySituation::insert([
            // Single
            ['id' => 27, 'lender_id' => Lender::PEPPER, 'hem_family_situation_id' => HemFamilySituation::SINGLE_0_DEPENDANTS, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 28, 'lender_id' => Lender::PEPPER, 'hem_family_situation_id' => HemFamilySituation::SINGLE_1_DEPENDANT, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 29, 'lender_id' => Lender::PEPPER, 'hem_family_situation_id' => HemFamilySituation::SINGLE_2_DEPENDANTS, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 30, 'lender_id' => Lender::PEPPER, 'hem_family_situation_id' => HemFamilySituation::SINGLE_3_DEPENDANTS, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // Partnered
            ['id' => 31, 'lender_id' => Lender::PEPPER, 'hem_family_situation_id' => HemFamilySituation::PARTNERED_0_DEPENDANTS, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 32, 'lender_id' => Lender::PEPPER, 'hem_family_situation_id' => HemFamilySituation::PARTNERED_1_DEPENDANT, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 33, 'lender_id' => Lender::PEPPER, 'hem_family_situation_id' => HemFamilySituation::PARTNERED_2_DEPENDANTS, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 34, 'lender_id' => Lender::PEPPER, 'hem_family_situation_id' => HemFamilySituation::PARTNERED_3_DEPENDANTS, 'created_at' => Date::now(), 'updated_at' => Date::now()],
        ]);
    }

    private function seedLatitude()
    {
        $this->command->info('Seeding Latitude lender family situations');

        HemLenderFamilySituation::insert([
            // Single
            ['id' => 35, 'lender_id' => Lender::LATITUDE, 'hem_family_situation_id' => HemFamilySituation::SINGLE_0_DEPENDANTS, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 36, 'lender_id' => Lender::LATITUDE, 'hem_family_situation_id' => HemFamilySituation::SINGLE_1_DEPENDANT, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 37, 'lender_id' => Lender::LATITUDE, 'hem_family_situation_id' => HemFamilySituation::SINGLE_2_DEPENDANTS, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 38, 'lender_id' => Lender::LATITUDE, 'hem_family_situation_id' => HemFamilySituation::SINGLE_3_DEPENDANTS, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 39, 'lender_id' => Lender::LATITUDE, 'hem_family_situation_id' => HemFamilySituation::SINGLE_4_DEPENDANTS, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 40, 'lender_id' => Lender::LATITUDE, 'hem_family_situation_id' => HemFamilySituation::SINGLE_5_DEPENDANTS, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 41, 'lender_id' => Lender::LATITUDE, 'hem_family_situation_id' => HemFamilySituation::SINGLE_6_DEPENDANTS, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 42, 'lender_id' => Lender::LATITUDE, 'hem_family_situation_id' => HemFamilySituation::SINGLE_7_DEPENDANTS, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 43, 'lender_id' => Lender::LATITUDE, 'hem_family_situation_id' => HemFamilySituation::SINGLE_8_DEPENDANTS, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // Partnered
            ['id' => 44, 'lender_id' => Lender::LATITUDE, 'hem_family_situation_id' => HemFamilySituation::PARTNERED_0_DEPENDANTS, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 45, 'lender_id' => Lender::LATITUDE, 'hem_family_situation_id' => HemFamilySituation::PARTNERED_1_DEPENDANT, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 46, 'lender_id' => Lender::LATITUDE, 'hem_family_situation_id' => HemFamilySituation::PARTNERED_2_DEPENDANTS, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 47, 'lender_id' => Lender::LATITUDE, 'hem_family_situation_id' => HemFamilySituation::PARTNERED_3_DEPENDANTS, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 48, 'lender_id' => Lender::LATITUDE, 'hem_family_situation_id' => HemFamilySituation::PARTNERED_4_DEPENDANTS, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 49, 'lender_id' => Lender::LATITUDE, 'hem_family_situation_id' => HemFamilySituation::PARTNERED_5_DEPENDANTS, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 50, 'lender_id' => Lender::LATITUDE, 'hem_family_situation_id' => HemFamilySituation::PARTNERED_6_DEPENDANTS, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 51, 'lender_id' => Lender::LATITUDE, 'hem_family_situation_id' => HemFamilySituation::PARTNERED_7_DEPENDANTS, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 52, 'lender_id' => Lender::LATITUDE, 'hem_family_situation_id' => HemFamilySituation::PARTNERED_8_DEPENDANTS, 'created_at' => Date::now(), 'updated_at' => Date::now()],
        ]);
    }

    private function seedWisr()
    {
        $this->command->info('Seeding WISR lender family situations');

        HemLenderFamilySituation::insert([
            // Single
            ['id' => 53, 'lender_id' => Lender::WISR, 'hem_family_situation_id' => HemFamilySituation::SINGLE_0_DEPENDANTS, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 54, 'lender_id' => Lender::WISR, 'hem_family_situation_id' => HemFamilySituation::SINGLE_1_DEPENDANT, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 55, 'lender_id' => Lender::WISR, 'hem_family_situation_id' => HemFamilySituation::SINGLE_2_DEPENDANTS, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 56, 'lender_id' => Lender::WISR, 'hem_family_situation_id' => HemFamilySituation::SINGLE_3_DEPENDANTS, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 57, 'lender_id' => Lender::WISR, 'hem_family_situation_id' => HemFamilySituation::SINGLE_4_DEPENDANTS, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 58, 'lender_id' => Lender::WISR, 'hem_family_situation_id' => HemFamilySituation::SINGLE_5_DEPENDANTS, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 59, 'lender_id' => Lender::WISR, 'hem_family_situation_id' => HemFamilySituation::SINGLE_6_DEPENDANTS, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 60, 'lender_id' => Lender::WISR, 'hem_family_situation_id' => HemFamilySituation::SINGLE_7_DEPENDANTS, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 61, 'lender_id' => Lender::WISR, 'hem_family_situation_id' => HemFamilySituation::SINGLE_8_DEPENDANTS, 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // Partnered
            ['id' => 62, 'lender_id' => Lender::WISR, 'hem_family_situation_id' => HemFamilySituation::PARTNERED_0_DEPENDANTS, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 63, 'lender_id' => Lender::WISR, 'hem_family_situation_id' => HemFamilySituation::PARTNERED_1_DEPENDANT, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 64, 'lender_id' => Lender::WISR, 'hem_family_situation_id' => HemFamilySituation::PARTNERED_2_DEPENDANTS, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 65, 'lender_id' => Lender::WISR, 'hem_family_situation_id' => HemFamilySituation::PARTNERED_3_DEPENDANTS, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 66, 'lender_id' => Lender::WISR, 'hem_family_situation_id' => HemFamilySituation::PARTNERED_4_DEPENDANTS, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 67, 'lender_id' => Lender::WISR, 'hem_family_situation_id' => HemFamilySituation::PARTNERED_5_DEPENDANTS, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 68, 'lender_id' => Lender::WISR, 'hem_family_situation_id' => HemFamilySituation::PARTNERED_6_DEPENDANTS, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 69, 'lender_id' => Lender::WISR, 'hem_family_situation_id' => HemFamilySituation::PARTNERED_7_DEPENDANTS, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 70, 'lender_id' => Lender::WISR, 'hem_family_situation_id' => HemFamilySituation::PARTNERED_8_DEPENDANTS, 'created_at' => Date::now(), 'updated_at' => Date::now()],
        ]);
    }
}
