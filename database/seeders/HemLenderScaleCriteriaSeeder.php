<?php

namespace Database\Seeders;

use App\Models\Central\HemLenderScaleCriteria;
use App\Models\Central\HemScaleCategory;
use App\Models\Central\Lender;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Date;

class HemLenderScaleCriteriaSeeder extends Seeder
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
        $this->command->info('Seeding Macquarie scale criteria');

        HemLenderScaleCriteria::insert([
            // Macquarie - Scaling lookup
            ['id' => 1, 'lender_id' => Lender::MACQUARIE, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 0,
                'maximum' => 1772,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 2, 'lender_id' => Lender::MACQUARIE, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 1773.17,
                'maximum' => 2583.17,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 3, 'lender_id' => Lender::MACQUARIE, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 2583.17,
                'maximum' => 3325.67,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 4, 'lender_id' => Lender::MACQUARIE, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 3325.67,
                'maximum' => 3944.42,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 5, 'lender_id' => Lender::MACQUARIE, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 3944.42,
                'maximum' => 4563.17,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 6, 'lender_id' => Lender::MACQUARIE, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 4563.17,
                'maximum' => 5856.92,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 7, 'lender_id' => Lender::MACQUARIE, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 5856.92,
                'maximum' => 7094.42,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 8, 'lender_id' => Lender::MACQUARIE, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 7094.42,
                'maximum' => 8331.92,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 9, 'lender_id' => Lender::MACQUARIE, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 8331.92,
                'maximum' => 9486.92,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 10, 'lender_id' => Lender::MACQUARIE, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 9486.92,
                'maximum' => 10694.42,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 11, 'lender_id' => Lender::MACQUARIE, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 10694.42,
                'maximum' => 12756.92,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 12, 'lender_id' => Lender::MACQUARIE, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 12756.92,
                'maximum' => 15323.58,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 13, 'lender_id' => Lender::MACQUARIE, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 15323.58,
                'maximum' => 17890.25,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 14, 'lender_id' => Lender::MACQUARIE, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 17890.25,
                'maximum' => 28202.75,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 15, 'lender_id' => Lender::MACQUARIE, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 28202.75,
                'maximum' => 99999999,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
        ]);
    }

    private function seedPlenti()
    {
        $this->command->info('Seeding Plenti scale criteria');

        HemLenderScaleCriteria::insert([
            ['id' => 16, 'lender_id' => Lender::PLENTI, 'hem_scale_category_id' => HemScaleCategory::STATE, 'criteria' => json_encode([
                'state' => 'Australian Capital Territory',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 17, 'lender_id' => Lender::PLENTI, 'hem_scale_category_id' => HemScaleCategory::STATE, 'criteria' => json_encode([
                'state' => 'New South Wales',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 18, 'lender_id' => Lender::PLENTI, 'hem_scale_category_id' => HemScaleCategory::STATE, 'criteria' => json_encode([
                'state' => 'Northern Territory',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 19, 'lender_id' => Lender::PLENTI, 'hem_scale_category_id' => HemScaleCategory::STATE, 'criteria' => json_encode([
                'state' => 'Queensland',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 20, 'lender_id' => Lender::PLENTI, 'hem_scale_category_id' => HemScaleCategory::STATE, 'criteria' => json_encode([
                'state' => 'South Australia',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 21, 'lender_id' => Lender::PLENTI, 'hem_scale_category_id' => HemScaleCategory::STATE, 'criteria' => json_encode([
                'state' => 'Tasmania',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 22, 'lender_id' => Lender::PLENTI, 'hem_scale_category_id' => HemScaleCategory::STATE, 'criteria' => json_encode([
                'state' => 'Victoria',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 23, 'lender_id' => Lender::PLENTI, 'hem_scale_category_id' => HemScaleCategory::STATE, 'criteria' => json_encode([
                'state' => 'Western Australia',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
        ]);
    }

    private function seedPepper()
    {
        $this->command->info('Seeding Macquarie scale criteria');

        HemLenderScaleCriteria::insert([
            ['id' => 24, 'lender_id' => Lender::PEPPER, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 0,
                'maximum' => 3124,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 25, 'lender_id' => Lender::PEPPER, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 3125,
                'maximum' => 3723,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 26, 'lender_id' => Lender::PEPPER, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 3742,
                'maximum' => 4336,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 27, 'lender_id' => Lender::PEPPER, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 4337,
                'maximum' => 5484,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 28, 'lender_id' => Lender::PEPPER, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 5485,
                'maximum' => 6685,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 29, 'lender_id' => Lender::PEPPER, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 6686,
                'maximum' => 7798,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 30, 'lender_id' => Lender::PEPPER, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 7799,
                'maximum' => 8916,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 31, 'lender_id' => Lender::PEPPER, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 8917,
                'maximum' => 9981,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 32, 'lender_id' => Lender::PEPPER, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 9982,
                'maximum' => 11935,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 33, 'lender_id' => Lender::PEPPER, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 11936,
                'maximum' => 14320,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 34, 'lender_id' => Lender::PEPPER, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 14321,
                'maximum' => 16706,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 35, 'lender_id' => Lender::PEPPER, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 16707,
                'maximum' => 26199,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 36, 'lender_id' => Lender::PEPPER, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 26200,
                'maximum' => 99999999,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
        ]);
    }

    private function seedLatitude()
    {
        $this->command->info('Seeding Latitude scale criteria');

        HemLenderScaleCriteria::insert([
            // Latitude - Scaling lookup
            ['id' => 37, 'lender_id' => Lender::LATITUDE, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 0,
                'maximum' => 1773,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 38, 'lender_id' => Lender::LATITUDE, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 1773,
                'maximum' => 2516.00,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 39, 'lender_id' => Lender::LATITUDE, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 2516,
                'maximum' => 3258,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 40, 'lender_id' => Lender::LATITUDE, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 3258,
                'maximum' => 3888,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 41, 'lender_id' => Lender::LATITUDE, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 3888,
                'maximum' => 4507,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 42, 'lender_id' => Lender::LATITUDE, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 4507,
                'maximum' => 5744,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 43, 'lender_id' => Lender::LATITUDE, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 5744,
                'maximum' => 6982,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 44, 'lender_id' => Lender::LATITUDE, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 6982,
                'maximum' => 8174,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 45, 'lender_id' => Lender::LATITUDE, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 8174,
                'maximum' => 9329,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 46, 'lender_id' => Lender::LATITUDE, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 9329,
                'maximum' => 10484,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 47, 'lender_id' => Lender::LATITUDE, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 10484,
                'maximum' => 12528,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 48, 'lender_id' => Lender::LATITUDE, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 12528,
                'maximum' => 15049,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 49, 'lender_id' => Lender::LATITUDE, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 15049,
                'maximum' => 17569,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 50, 'lender_id' => Lender::LATITUDE, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 17569,
                'maximum' => 27653,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 51, 'lender_id' => Lender::LATITUDE, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 27653,
                'maximum' => 99999999,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
        ]);
    }

    private function seedWisr()
    {
        $this->command->info('Seeding WISR scale criteria');

        HemLenderScaleCriteria::insert([
            // WISR - Scaling state lookup - ACT
            ['id' => 52, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 0,
                'maximum' => 1781.00,
                'state' => 'Australian Capital Territory',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 53, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 1781.00,
                'maximum' => 2468.00,
                'state' => 'Australian Capital Territory',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 54, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 2468.00,
                'maximum' => 3185.00,
                'state' => 'Australian Capital Territory',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 55, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 3185.00,
                'maximum' => 3794.00,
                'state' => 'Australian Capital Territory',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 56, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 3794.00,
                'maximum' => 4395.00,
                'state' => 'Australian Capital Territory',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 57, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 4395.00,
                'maximum' => 5538.00,
                'state' => 'Australian Capital Territory',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 58, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 5538.00,
                'maximum' => 6739.00,
                'state' => 'Australian Capital Territory',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 59, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 6739.00,
                'maximum' => 7900.00,
                'state' => 'Australian Capital Territory',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 60, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 7900.00,
                'maximum' => 9019.00,
                'state' => 'Australian Capital Territory',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 61, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 9019.00,
                'maximum' => 10137.00,
                'state' => 'Australian Capital Territory',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 62, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 10137.00,
                'maximum' => 12069.00,
                'state' => 'Australian Capital Territory',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 63, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 12069.00,
                'maximum' => 14499.00,
                'state' => 'Australian Capital Territory',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 64, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 14499.00,
                'maximum' => 16929.00,
                'state' => 'Australian Capital Territory',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 65, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 16929.00,
                'maximum' => 26555.00,
                'state' => 'Australian Capital Territory',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 66, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 26555.00,
                'maximum' => 99999999,
                'state' => 'Australian Capital Territory',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // WISR - Scaling state lookup - NSW
            ['id' => 67, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 0,
                'maximum' => 1781.00,
                'state' => 'New South Wales',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 68, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 1781.00,
                'maximum' => 2468.00,
                'state' => 'New South Wales',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 69, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 2468.00,
                'maximum' => 3185.00,
                'state' => 'New South Wales',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 70, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 3185.00,
                'maximum' => 3794.00,
                'state' => 'New South Wales',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 71, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 3794.00,
                'maximum' => 4395.00,
                'state' => 'New South Wales',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 72, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 4395.00,
                'maximum' => 5538.00,
                'state' => 'New South Wales',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 73, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 5538.00,
                'maximum' => 6739.00,
                'state' => 'New South Wales',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 74, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 6739.00,
                'maximum' => 7900.00,
                'state' => 'New South Wales',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 75, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 7900.00,
                'maximum' => 9019.00,
                'state' => 'New South Wales',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 76, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 9019.00,
                'maximum' => 10137.00,
                'state' => 'New South Wales',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 77, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 10137.00,
                'maximum' => 12069.00,
                'state' => 'New South Wales',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 78, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 12069.00,
                'maximum' => 14499.00,
                'state' => 'New South Wales',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 79, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 14499.00,
                'maximum' => 16929.00,
                'state' => 'New South Wales',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 80, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 16929.00,
                'maximum' => 26555.00,
                'state' => 'New South Wales',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 81, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 26555.00,
                'maximum' => 99999999,
                'state' => 'New South Wales',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // WISR - Scaling state lookup - NT
            ['id' => 82, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 0,
                'maximum' => 1781.00,
                'state' => 'Northern Territory',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 83, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 1781.00,
                'maximum' => 2468.00,
                'state' => 'Northern Territory',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 84, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 2468.00,
                'maximum' => 3185.00,
                'state' => 'Northern Territory',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 85, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 3185.00,
                'maximum' => 3794.00,
                'state' => 'Northern Territory',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 86, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 3794.00,
                'maximum' => 4395.00,
                'state' => 'Northern Territory',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 87, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 4395.00,
                'maximum' => 5538.00,
                'state' => 'Northern Territory',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 88, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 5538.00,
                'maximum' => 6739.00,
                'state' => 'Northern Territory',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 89, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 6739.00,
                'maximum' => 7900.00,
                'state' => 'Northern Territory',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 90, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 7900.00,
                'maximum' => 9019.00,
                'state' => 'Northern Territory',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 91, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 9019.00,
                'maximum' => 10137.00,
                'state' => 'Northern Territory',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 92, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 10137.00,
                'maximum' => 12069.00,
                'state' => 'Northern Territory',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 93, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 12069.00,
                'maximum' => 14499.00,
                'state' => 'Northern Territory',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 94, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 14499.00,
                'maximum' => 16929.00,
                'state' => 'Northern Territory',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 95, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 16929.00,
                'maximum' => 26555.00,
                'state' => 'Northern Territory',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 96, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 26555.00,
                'maximum' => 99999999,
                'state' => 'Northern Territory',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // WISR - Scaling state lookup - QLD
            ['id' => 97, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 0,
                'maximum' => 1781.00,
                'state' => 'Queensland',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 98, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 1781.00,
                'maximum' => 2468.00,
                'state' => 'Queensland',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 99, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 2468.00,
                'maximum' => 3185.00,
                'state' => 'Queensland',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 100, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 3185.00,
                'maximum' => 3794.00,
                'state' => 'Queensland',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 101, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 3794.00,
                'maximum' => 4395.00,
                'state' => 'Queensland',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 102, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 4395.00,
                'maximum' => 5538.00,
                'state' => 'Queensland',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 103, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 5538.00,
                'maximum' => 6739.00,
                'state' => 'Queensland',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 104, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 6739.00,
                'maximum' => 7900.00,
                'state' => 'Queensland',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 105, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 7900.00,
                'maximum' => 9019.00,
                'state' => 'Queensland',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 106, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 9019.00,
                'maximum' => 10137.00,
                'state' => 'Queensland',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 107, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 10137.00,
                'maximum' => 12069.00,
                'state' => 'Queensland',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 108, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 12069.00,
                'maximum' => 14499.00,
                'state' => 'Queensland',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 109, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 14499.00,
                'maximum' => 16929.00,
                'state' => 'Queensland',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 110, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 16929.00,
                'maximum' => 26555.00,
                'state' => 'Queensland',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 111, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 26555.00,
                'maximum' => 99999999,
                'state' => 'Queensland',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // WISR - Scaling state lookup - SA
            ['id' => 112, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 0,
                'maximum' => 1781.00,
                'state' => 'South Australia',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 113, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 1781.00,
                'maximum' => 2468.00,
                'state' => 'South Australia',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 114, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 2468.00,
                'maximum' => 3185.00,
                'state' => 'South Australia',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 115, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 3185.00,
                'maximum' => 3794.00,
                'state' => 'South Australia',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 116, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 3794.00,
                'maximum' => 4395.00,
                'state' => 'South Australia',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 117, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 4395.00,
                'maximum' => 5538.00,
                'state' => 'South Australia',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 118, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 5538.00,
                'maximum' => 6739.00,
                'state' => 'South Australia',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 119, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 6739.00,
                'maximum' => 7900.00,
                'state' => 'South Australia',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 120, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 7900.00,
                'maximum' => 9019.00,
                'state' => 'South Australia',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 121, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 9019.00,
                'maximum' => 10137.00,
                'state' => 'South Australia',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 122, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 10137.00,
                'maximum' => 12069.00,
                'state' => 'South Australia',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 123, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 12069.00,
                'maximum' => 14499.00,
                'state' => 'South Australia',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 124, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 14499.00,
                'maximum' => 16929.00,
                'state' => 'South Australia',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 125, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 16929.00,
                'maximum' => 26555.00,
                'state' => 'South Australia',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 126, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 26555.00,
                'maximum' => 99999999,
                'state' => 'South Australia',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // WISR - Scaling state lookup - TAS
            ['id' => 127, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 0,
                'maximum' => 1781.00,
                'state' => 'Tasmania',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 128, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 1781.00,
                'maximum' => 2468.00,
                'state' => 'Tasmania',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 129, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 2468.00,
                'maximum' => 3185.00,
                'state' => 'Tasmania',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 130, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 3185.00,
                'maximum' => 3794.00,
                'state' => 'Tasmania',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 131, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 3794.00,
                'maximum' => 4395.00,
                'state' => 'Tasmania',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 132, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 4395.00,
                'maximum' => 5538.00,
                'state' => 'Tasmania',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 133, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 5538.00,
                'maximum' => 6739.00,
                'state' => 'Tasmania',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 134, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 6739.00,
                'maximum' => 7900.00,
                'state' => 'Tasmania',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 135, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 7900.00,
                'maximum' => 9019.00,
                'state' => 'Tasmania',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 136, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 9019.00,
                'maximum' => 10137.00,
                'state' => 'Tasmania',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 137, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 10137.00,
                'maximum' => 12069.00,
                'state' => 'Tasmania',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 138, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 12069.00,
                'maximum' => 14499.00,
                'state' => 'Tasmania',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 139, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 14499.00,
                'maximum' => 16929.00,
                'state' => 'Tasmania',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 140, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 16929.00,
                'maximum' => 26555.00,
                'state' => 'Tasmania',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 141, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 26555.00,
                'maximum' => 99999999,
                'state' => 'Tasmania',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // WISR - Scaling state lookup - VIC
            ['id' => 142, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 0.00,
                'maximum' => 1781.00,
                'state' => 'Victoria',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 143, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 1781.00,
                'maximum' => 2468.00,
                'state' => 'Victoria',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 144, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 2468.00,
                'maximum' => 3185.00,
                'state' => 'Victoria',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 145, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 3185.00,
                'maximum' => 3794.00,
                'state' => 'Victoria',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 146, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 3794.00,
                'maximum' => 4395.00,
                'state' => 'Victoria',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 147, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 4395.00,
                'maximum' => 5538.00,
                'state' => 'Victoria',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 148, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 5538.00,
                'maximum' => 6739.00,
                'state' => 'Victoria',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 149, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 6739.00,
                'maximum' => 7900.00,
                'state' => 'Victoria',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 150, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 7900.00,
                'maximum' => 9019.00,
                'state' => 'Victoria',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 151, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 9019.00,
                'maximum' => 10137.00,
                'state' => 'Victoria',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 152, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 10137.00,
                'maximum' => 12069.00,
                'state' => 'Victoria',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 153, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 12069.00,
                'maximum' => 14499.00,
                'state' => 'Victoria',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 154, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 14499.00,
                'maximum' => 16929.00,
                'state' => 'Victoria',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 155, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 16929.00,
                'maximum' => 26555.00,
                'state' => 'Victoria',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 156, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 26555.00,
                'maximum' => 99999999,
                'state' => 'Victoria',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // WISR - Scaling state lookup - WA
            ['id' => 157, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 0,
                'maximum' => 1781.00,
                'state' => 'Western Australia',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 158, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 1781.00,
                'maximum' => 2468.00,
                'state' => 'Western Australia',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 159, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 2468.00,
                'maximum' => 3185.00,
                'state' => 'Western Australia',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 160, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 3185.00,
                'maximum' => 3794.00,
                'state' => 'Western Australia',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 161, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 3794.00,
                'maximum' => 4395.00,
                'state' => 'Western Australia',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 162, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 4395.00,
                'maximum' => 5538.00,
                'state' => 'Western Australia',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 163, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 5538.00,
                'maximum' => 6739.00,
                'state' => 'Western Australia',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 164, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 6739.00,
                'maximum' => 7900.00,
                'state' => 'Western Australia',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 165, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 7900.00,
                'maximum' => 9019.00,
                'state' => 'Western Australia',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 166, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 9019.00,
                'maximum' => 10137.00,
                'state' => 'Western Australia',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 167, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 10137.00,
                'maximum' => 12069.00,
                'state' => 'Western Australia',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 168, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 12069.00,
                'maximum' => 14499.00,
                'state' => 'Western Australia',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 169, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 14499.00,
                'maximum' => 16929.00,
                'state' => 'Western Australia',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 170, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 16929.00,
                'maximum' => 26555.00,
                'state' => 'Western Australia',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 171, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 26555.00,
                'maximum' => 99999999,
                'state' => 'Western Australia',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
        ]);
    }
}
