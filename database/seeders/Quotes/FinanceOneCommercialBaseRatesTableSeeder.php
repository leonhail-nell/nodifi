<?php

declare(strict_types=1);

namespace Database\Seeders\Quotes;

use App\Quotes\Institutions\FinanceOneCommercial\Enums\RateCategory;
use App\Quotes\Models\Rates\FinanceOneBaseRate;
use Illuminate\Database\Seeder;

class FinanceOneCommercialBaseRatesTableSeeder extends Seeder
{
    public function run(): void
    {
        FinanceOneBaseRate::query()->delete();
        FinanceOneBaseRate::insert([
            [
                'category' => RateCategory::Silver,
                'rate' => 20.45,
            ],
            [
                'category' => RateCategory::Gold,
                'rate' => 17.45,
            ],
            [
                'category' => RateCategory::Platinum,
                'rate' => 13.95,
            ],
            [
                'category' => RateCategory::Plus,
                'rate' => 9.95,
            ],
        ]);
    }
}
