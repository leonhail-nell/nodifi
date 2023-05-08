<?php

namespace Database\Seeders\Lenders;

use App\Models\Application\Lender;
use Illuminate\Database\Seeder;

class LenderSeeder extends Seeder
{
    public function run(): void
    {
        $configLenders = LendersBaseData::DATA;
        $this->seedLenders($configLenders);

        $configLenderQuoteAlgo = LenderQuoteAlgorithmBaseData::DATA;
        $this->seedLenderQuoteAlgorithms($configLenderQuoteAlgo);
    }

    /**
     * This will seed the data in db. Update on exist and create if none.
     */
    private function seedLenders($lenderData)
    {
        foreach ($lenderData as $data) {
            $matchSlug = ['slug' => $data['slug']];
            Lender::updateOrCreate($matchSlug, $data);
        }
    }

    /**
     * This will seed the data in db. Update on exist and create if none
     * This will associate data to lender quote algorithms.
     */
    private function seedLenderQuoteAlgorithms($lenderQuoteAlgoData)
    {
        foreach ($lenderQuoteAlgoData as $data) {
            $lender = Lender::slug($data['lender_slug']);
            if ($lender) {
                unset($data['lender_slug']);
                $matchSlug = ['slug' => $data['slug']];
                $lender->lenderQuoteAlgorithms()->updateOrCreate($matchSlug, $data);
            }
        }
    }
}
