<?php

declare(strict_types=1);

namespace Database\Seeders\Knowledge;

use App\Models\Knowledge\HemLenderScaleCriteria;
use App\Models\Knowledge\HemScaleCategory;
use App\Models\Knowledge\Lender;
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
                'maximum' => 1908,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 2, 'lender_id' => Lender::MACQUARIE, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 1909,
                'maximum' => 2718,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 3, 'lender_id' => Lender::MACQUARIE, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 2719,
                'maximum' => 3494,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 4, 'lender_id' => Lender::MACQUARIE, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 3495,
                'maximum' => 4226,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 5, 'lender_id' => Lender::MACQUARIE, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 4227,
                'maximum' => 4901,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 6, 'lender_id' => Lender::MACQUARIE, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 4902,
                'maximum' => 6251,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 7, 'lender_id' => Lender::MACQUARIE, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 6252,
                'maximum' => 7597,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 8, 'lender_id' => Lender::MACQUARIE, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 7598,
                'maximum' => 8857,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 9, 'lender_id' => Lender::MACQUARIE, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 8858,
                'maximum' => 10169,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 10, 'lender_id' => Lender::MACQUARIE, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 10170,
                'maximum' => 11336,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 11, 'lender_id' => Lender::MACQUARIE, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 11337,
                'maximum' => 13536,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 12, 'lender_id' => Lender::MACQUARIE, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 13537,
                'maximum' => 16332,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 13, 'lender_id' => Lender::MACQUARIE, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 16333,
                'maximum' => 19082,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 14, 'lender_id' => Lender::MACQUARIE, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 19083,
                'maximum' => 30219,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 15, 'lender_id' => Lender::MACQUARIE, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 30220,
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
        $this->command->info('Seeding Pepper scale criteria');

        HemLenderScaleCriteria::insert([
            ['id' => 24, 'lender_id' => Lender::PEPPER, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 0,
                'maximum' => 2666,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 25, 'lender_id' => Lender::PEPPER, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 2667,
                'maximum' => 3415,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 26, 'lender_id' => Lender::PEPPER, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 3416,
                'maximum' => 4121,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 27, 'lender_id' => Lender::PEPPER, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 4122,
                'maximum' => 4774,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 28, 'lender_id' => Lender::PEPPER, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 4775,
                'maximum' => 6085,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 29, 'lender_id' => Lender::PEPPER, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 6086,
                'maximum' => 7932,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 30, 'lender_id' => Lender::PEPPER, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 7934,
                'maximum' => 8612,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 31, 'lender_id' => Lender::PEPPER, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 8613,
                'maximum' => 9880,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 32, 'lender_id' => Lender::PEPPER, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 9981,
                'maximum' => 11009,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 33, 'lender_id' => Lender::PEPPER, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 11010,
                'maximum' => 13129,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 34, 'lender_id' => Lender::PEPPER, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 13130,
                'maximum' => 15825,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 35, 'lender_id' => Lender::PEPPER, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 15826,
                'maximum' => 18472,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 36, 'lender_id' => Lender::PEPPER, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 18473,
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
                'maximum' => 1908,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 38, 'lender_id' => Lender::LATITUDE, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 1909,
                'maximum' => 2718,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 39, 'lender_id' => Lender::LATITUDE, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 2719,
                'maximum' => 3494,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 40, 'lender_id' => Lender::LATITUDE, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 3495,
                'maximum' => 4226,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 41, 'lender_id' => Lender::LATITUDE, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 4227,
                'maximum' => 4901,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 42, 'lender_id' => Lender::LATITUDE, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 4902,
                'maximum' => 6251,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 43, 'lender_id' => Lender::LATITUDE, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 6252,
                'maximum' => 7597,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 44, 'lender_id' => Lender::LATITUDE, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 7598,
                'maximum' => 8857,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 45, 'lender_id' => Lender::LATITUDE, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 8858,
                'maximum' => 10169,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 46, 'lender_id' => Lender::LATITUDE, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 10170,
                'maximum' => 11336,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 47, 'lender_id' => Lender::LATITUDE, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 11337,
                'maximum' => 13536,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 48, 'lender_id' => Lender::LATITUDE, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 13537,
                'maximum' => 16332,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 49, 'lender_id' => Lender::LATITUDE, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 16333,
                'maximum' => 19082,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 50, 'lender_id' => Lender::LATITUDE, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 19083,
                'maximum' => 30219,
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 51, 'lender_id' => Lender::LATITUDE, 'hem_scale_category_id' => HemScaleCategory::SCALING, 'criteria' => json_encode([
                'minimum' => 30220,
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
                'maximum' => 1905,
                'state' => 'Australian Capital Territory',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 53, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 1906,
                'maximum' => 2666,
                'state' => 'Australian Capital Territory',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 54, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 2667,
                'maximum' => 3415,
                'state' => 'Australian Capital Territory',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 55, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 3416,
                'maximum' => 4121,
                'state' => 'Australian Capital Territory',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 56, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 4122,
                'maximum' => 4774,
                'state' => 'Australian Capital Territory',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 57, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 4775,
                'maximum' => 6085,
                'state' => 'Australian Capital Territory',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 58, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 6086,
                'maximum' => 7932,
                'state' => 'Australian Capital Territory',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 59, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 7933,
                'maximum' => 8612,
                'state' => 'Australian Capital Territory',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 60, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 8613,
                'maximum' => 9880,
                'state' => 'Australian Capital Territory',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 61, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 9881,
                'maximum' => 11009,
                'state' => 'Australian Capital Territory',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 62, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 11010,
                'maximum' => 13129,
                'state' => 'Australian Capital Territory',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 63, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 13130,
                'maximum' => 15825,
                'state' => 'Australian Capital Territory',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 64, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 15826,
                'maximum' => 18472,
                'state' => 'Australian Capital Territory',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 65, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 18473,
                'maximum' => 29206,
                'state' => 'Australian Capital Territory',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 66, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 29207,
                'maximum' => 99999999,
                'state' => 'Australian Capital Territory',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // WISR - Scaling state lookup - NSW
            ['id' => 67, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 0,
                'maximum' => 1905,
                'state' => 'New South Wales',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 68, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 1906,
                'maximum' => 2666,
                'state' => 'New South Wales',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 69, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 2667,
                'maximum' => 3415,
                'state' => 'New South Wales',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 70, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 3416,
                'maximum' => 4121,
                'state' => 'New South Wales',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 71, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 4122,
                'maximum' => 4774,
                'state' => 'New South Wales',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 72, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 4775,
                'maximum' => 6085,
                'state' => 'New South Wales',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 73, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 6086,
                'maximum' => 7932,
                'state' => 'New South Wales',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 74, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 7933,
                'maximum' => 8612,
                'state' => 'New South Wales',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 75, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 8613,
                'maximum' => 9880,
                'state' => 'New South Wales',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 76, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 9881,
                'maximum' => 11009,
                'state' => 'New South Wales',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 77, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 11010,
                'maximum' => 13129,
                'state' => 'New South Wales',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 78, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 13130,
                'maximum' => 15825,
                'state' => 'New South Wales',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 79, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 15826,
                'maximum' => 18472,
                'state' => 'New South Wales',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 80, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 18473,
                'maximum' => 29206,
                'state' => 'New South Wales',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 81, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 29207,
                'maximum' => 99999999,
                'state' => 'New South Wales',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // WISR - Scaling state lookup - NT
            ['id' => 82, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 0,
                'maximum' => 1905,
                'state' => 'Northern Territory',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 83, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 1906,
                'maximum' => 2666,
                'state' => 'Northern Territory',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 84, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 2667,
                'maximum' => 3415,
                'state' => 'Northern Territory',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 85, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 3416,
                'maximum' => 4121,
                'state' => 'Northern Territory',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 86, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 4122,
                'maximum' => 4774,
                'state' => 'Northern Territory',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 87, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 4775,
                'maximum' => 6085,
                'state' => 'Northern Territory',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 88, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 6086,
                'maximum' => 7932,
                'state' => 'Northern Territory',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 89, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 7933,
                'maximum' => 8612,
                'state' => 'Northern Territory',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 90, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 8613,
                'maximum' => 9880,
                'state' => 'Northern Territory',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 91, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 9881,
                'maximum' => 11009,
                'state' => 'Northern Territory',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 92, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 11010,
                'maximum' => 13129,
                'state' => 'Northern Territory',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 93, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 13130,
                'maximum' => 15825,
                'state' => 'Northern Territory',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 94, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 15826,
                'maximum' => 18472,
                'state' => 'Northern Territory',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 95, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 18473,
                'maximum' => 29206,
                'state' => 'Northern Territory',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 96, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 29207,
                'maximum' => 99999999,
                'state' => 'Northern Territory',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // WISR - Scaling state lookup - QLD
            ['id' => 97, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 0,
                'maximum' => 1905,
                'state' => 'Queensland',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 98, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 1906,
                'maximum' => 2666,
                'state' => 'Queensland',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 99, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 2667,
                'maximum' => 3415,
                'state' => 'Queensland',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 100, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 3416,
                'maximum' => 4121,
                'state' => 'Queensland',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 101, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 4122,
                'maximum' => 4774,
                'state' => 'Queensland',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 102, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 4775,
                'maximum' => 6085,
                'state' => 'Queensland',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 103, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 6086,
                'maximum' => 7932,
                'state' => 'Queensland',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 104, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 7933,
                'maximum' => 8612,
                'state' => 'Queensland',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 105, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 8613,
                'maximum' => 9880,
                'state' => 'Queensland',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 106, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 9881,
                'maximum' => 11009,
                'state' => 'Queensland',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 107, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 11010,
                'maximum' => 13129,
                'state' => 'Queensland',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 108, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 13130,
                'maximum' => 15825,
                'state' => 'Queensland',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 109, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 15826,
                'maximum' => 18472,
                'state' => 'Queensland',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 110, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 18473,
                'maximum' => 29206,
                'state' => 'Queensland',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 111, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 29207,
                'maximum' => 99999999,
                'state' => 'Queensland',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // WISR - Scaling state lookup - SA
            ['id' => 112, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 0,
                'maximum' => 1905,
                'state' => 'South Australia',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 113, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 1906,
                'maximum' => 2666,
                'state' => 'South Australia',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 114, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 2667,
                'maximum' => 3415,
                'state' => 'South Australia',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 115, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 3416,
                'maximum' => 4121,
                'state' => 'South Australia',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 116, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 4122,
                'maximum' => 4774,
                'state' => 'South Australia',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 117, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 4775,
                'maximum' => 6085,
                'state' => 'South Australia',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 118, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 6086,
                'maximum' => 7932,
                'state' => 'South Australia',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 119, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 7933,
                'maximum' => 8612,
                'state' => 'South Australia',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 120, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 8613,
                'maximum' => 9880,
                'state' => 'South Australia',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 121, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 9881,
                'maximum' => 11009,
                'state' => 'South Australia',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 122, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 11010,
                'maximum' => 13129,
                'state' => 'South Australia',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 123, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 13130,
                'maximum' => 15825,
                'state' => 'South Australia',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 124, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 15826,
                'maximum' => 18472,
                'state' => 'South Australia',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 125, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 18473,
                'maximum' => 29206,
                'state' => 'South Australia',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 126, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 29207,
                'maximum' => 99999999,
                'state' => 'South Australia',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // WISR - Scaling state lookup - TAS
            ['id' => 127, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 0,
                'maximum' => 1905,
                'state' => 'Tasmania',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 128, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 1906,
                'maximum' => 2666,
                'state' => 'Tasmania',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 129, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 2667,
                'maximum' => 3415,
                'state' => 'Tasmania',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 130, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 3416,
                'maximum' => 4121,
                'state' => 'Tasmania',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 131, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 4122,
                'maximum' => 4774,
                'state' => 'Tasmania',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 132, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 4775,
                'maximum' => 6085,
                'state' => 'Tasmania',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 133, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 6086,
                'maximum' => 7932,
                'state' => 'Tasmania',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 134, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 7933,
                'maximum' => 8612,
                'state' => 'Tasmania',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 135, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 8613,
                'maximum' => 9880,
                'state' => 'Tasmania',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 136, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 9881,
                'maximum' => 11009,
                'state' => 'Tasmania',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 137, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 11010,
                'maximum' => 13129,
                'state' => 'Tasmania',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 138, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 13130,
                'maximum' => 15825,
                'state' => 'Tasmania',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 139, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 15826,
                'maximum' => 18472,
                'state' => 'Tasmania',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 140, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 18473,
                'maximum' => 29206,
                'state' => 'Tasmania',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 141, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 29207,
                'maximum' => 99999999,
                'state' => 'Tasmania',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // WISR - Scaling state lookup - VIC
            ['id' => 142, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 0,
                'maximum' => 1905,
                'state' => 'Victoria',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 143, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 1906,
                'maximum' => 2666,
                'state' => 'Victoria',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 144, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 2667,
                'maximum' => 3415,
                'state' => 'Victoria',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 145, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 3416,
                'maximum' => 4121,
                'state' => 'Victoria',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 146, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 4122,
                'maximum' => 4774,
                'state' => 'Victoria',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 147, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 4775,
                'maximum' => 6085,
                'state' => 'Victoria',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 148, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 6086,
                'maximum' => 7932,
                'state' => 'Victoria',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 149, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 7933,
                'maximum' => 8612,
                'state' => 'Victoria',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 150, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 8613,
                'maximum' => 9880,
                'state' => 'Victoria',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 151, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 9881,
                'maximum' => 11009,
                'state' => 'Victoria',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 152, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 11010,
                'maximum' => 13129,
                'state' => 'Victoria',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 153, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 13130,
                'maximum' => 15825,
                'state' => 'Victoria',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 154, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 15826,
                'maximum' => 18472,
                'state' => 'Victoria',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 155, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 18473,
                'maximum' => 29206,
                'state' => 'Victoria',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 156, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 29207,
                'maximum' => 99999999,
                'state' => 'Victoria',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],

            // WISR - Scaling state lookup - WA
            ['id' => 157, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 0,
                'maximum' => 1905,
                'state' => 'Western Australia',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 158, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 1906,
                'maximum' => 2666,
                'state' => 'Western Australia',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 159, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 2667,
                'maximum' => 3415,
                'state' => 'Western Australia',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 160, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 3416,
                'maximum' => 4121,
                'state' => 'Western Australia',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 161, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 4122,
                'maximum' => 4774,
                'state' => 'Western Australia',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 162, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 4775,
                'maximum' => 6085,
                'state' => 'Western Australia',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 163, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 6086,
                'maximum' => 7932,
                'state' => 'Western Australia',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 164, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 7933,
                'maximum' => 8612,
                'state' => 'Western Australia',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 165, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 8613,
                'maximum' => 9880,
                'state' => 'Western Australia',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 166, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 9881,
                'maximum' => 11009,
                'state' => 'Western Australia',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 167, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 11010,
                'maximum' => 13129,
                'state' => 'Western Australia',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 168, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 13130,
                'maximum' => 15825,
                'state' => 'Western Australia',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 169, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 15826,
                'maximum' => 18472,
                'state' => 'Western Australia',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 170, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 18473,
                'maximum' => 29206,
                'state' => 'Western Australia',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 171, 'lender_id' => Lender::WISR, 'hem_scale_category_id' => HemScaleCategory::SCALING_STATE, 'criteria' => json_encode([
                'minimum' => 29207,
                'maximum' => 99999999,
                'state' => 'Western Australia',
            ]), 'created_at' => Date::now(), 'updated_at' => Date::now()],
        ]);
    }
}
