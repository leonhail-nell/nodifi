<?php

namespace Database\Seeders\Lenders;

use App\Models\Application\Lender;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;

class LenderQuoteAlgorithmSeeder extends Seeder
{
    public function run(): void
    {
        foreach (LenderQuoteAlgorithmBaseData::DATA as $data) {
            if (! $lender = Lender::firstWhere('slug', $data['lender_slug'])) {
                continue;
            }

            $lender->lenderQuoteAlgorithms()->updateOrCreate([
                'slug' => $data['slug'],
            ], Arr::except($data, ['lender_slug']));
        }
    }
}
