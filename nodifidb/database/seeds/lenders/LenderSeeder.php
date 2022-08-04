<?php

use Illuminate\Database\Seeder;
use App\Http\Helpers\Console;
use App\Http\Helpers\DataHelpers;
use Illuminate\Support\Facades\DB;
use App\Http\Helpers\CommonHelpers;
use Database\Seeds\Lenders\Bits\LendersBaseData;
use Database\Seeds\Lenders\Bits\LenderQuoteAlgorithmBaseData;
use Illuminate\Support\Facades\Log;
use App\Models\Application\Lender;
use App\Models\Application\LenderQuoteAlgorithm;

class LenderSeeder extends Seeder
{

    const SLUG_PREFIXES = ['nod-asset-','nod-personal-','api-asset-','api-personal-'];
    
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
     * This will seed the data in db. Update on exist and create if none
     */
    private function seedLenders($lenderData)
    {
        foreach ($lenderData as $data) {
            $matchSlug = ['slug' => $data['slug']];
            Lender::updateOrCreate($matchSlug,$data);
        }
    }

    /**
     * This will seed the data in db. Update on exist and create if none
     * This will associate lenders to lender quote algorithms
     */
    private function seedLenderQuoteAlgorithms($lenderQuoteAlgoData)
    {
        foreach ($lenderQuoteAlgoData as $data) {
            $lender = $this->getLender($data['slug']);
            if($lender){
                $matchSlug = ['slug' => $data['slug']];
                $lender->lenderQuoteAlgorithms()->updateOrCreate($matchSlug,$data);
            }
        }   
    }
    
    /**
     * This will get the specific lender by slug
     * 
     * @param $lenderQuoteAlgoSlug (e.g nod-asset-liberty)
     * 
     * @return App\Models\Application\Lender
     */
    private function getLender($lenderQuoteAlgoSlug)
    {
        $slug = str_replace(LenderQuoteAlgorithm::SLUG_PREFIXES,'',$lenderQuoteAlgoSlug);
        $slugExp = explode("-",$slug);
        $searchLenderSlug = $slugExp[0];
        
        $lenders = Lender::all();
        foreach ($lenders as $lender) {
            if(strpos($lender->slug, $searchLenderSlug) !== false){
                return $lender;
            } else {
                continue;
            }
        }
    }

}
