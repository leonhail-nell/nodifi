<?php

use Illuminate\Database\Seeder;

use App\Http\Helpers\JsonApi\Resources;
use App\Http\Helpers\Tests\FactoryHelpers;
use App\Http\Helpers\DataHelpers;

use App\Models\Application\Kind;

class TestQuotesEndpointsDataSeeder extends Seeder
{   
    /**
     * !! This seeder is ONLY TEST data for Quotes Endpoints (proxy service to NOD)
     * 
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->makeLoanApplication("Consumer");
        $this->makeLoanApplication("Commercial");
    }
    
    public function makeLoanApplication($loanProduct)
    {
        $commercial_kinds = [143,144,145,147];
        $purchases_kinds = Kind::where("record_type","purchases")->get()->pluck('id')->toArray();
        
        $application = FactoryHelpers::makeResource('applications');
        
        $loans = FactoryHelpers::makeResource('loans');
        $loans->kind_id = ($loanProduct == "Consumer") ? 146 : $commercial_kinds[$this->getRandomIndex($commercial_kinds)];
        $loans->application()->associate($application);
        $loans->save();
        
        $business = FactoryHelpers::makeResource('businesses');
        $business->application()->associate($application)->save();
        
        $person = FactoryHelpers::makeResource('people');
        $person->application()->associate($application)->save();
        
        $purchase = FactoryHelpers::makeResource('purchases');
        $purchase->kind_id = $purchases_kinds[$this->getRandomIndex($purchases_kinds,1)];
        $purchase->application()->associate($application)->save();
        
        
        for($ctr=1; $ctr<=3; $ctr++) {
            
            $situation = ($ctr == 1) ? "Current" : "Previous";
            
            $income = FactoryHelpers::makeResource('incomes');
            $income->income_situation = $situation;
            $income->application()->associate($application);
            $income->save();
            $income->people()->attach($person);
            $income->businesses()->attach($business);
            
            $occupancy = FactoryHelpers::makeResource('occupancies');
            $occupancy->occupancy_situation = $situation;
            $occupancy->application()->associate($application);
            $occupancy->person()->associate($person);
            $occupancy->save();
            
            if($situation == "Current"){
                $this->makePart($application,$income,$person);
                $this->makePart($application,$occupancy,$person);
            }
        
        }
        
    }
    
    public function makePart($application,$parent,$child)
    {
        $part = FactoryHelpers::makeResource('parts');
        $part->application()->associate($application);
        $part->priority = 1;
        $part->kind_id = 211;
        $part->parent()->associate($parent);
        $part->child()->associate($child);
        $part->save();
        
    }
    
    public function getRandomIndex($array,$start=0)
    {
        $end = count($array) - 1;
        return rand($start,$end);
    }
}
