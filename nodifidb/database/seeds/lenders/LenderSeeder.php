<?php

use App\Models\Application\Lender;
use Database\Seeds\Lenders\Bits\LenderQuoteAlgorithmBaseData;
use Database\Seeds\Lenders\Bits\LendersBaseData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class LenderSeeder extends Seeder
{
    public function run()
    {
        Log::debug('LenderSeeder: Start seed.');

        $configLenders = LendersBaseData::lenders();
        $this->seedLenders($configLenders);

        $configLenderQuoteAlgo = LenderQuoteAlgorithmBaseData::lenderSlugs();
        $this->seedLenderQuoteAlgorithms($configLenderQuoteAlgo);

        Log::debug('LenderSeeder: Seed complete.');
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
     * This will associate lenders to lender quote algorithms.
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
