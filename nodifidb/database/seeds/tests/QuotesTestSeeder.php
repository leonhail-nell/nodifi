<?php

use Illuminate\Database\Seeder;

use App\Http\Helpers\JsonApi\Resources;
use App\Http\Helpers\Tests\FactoryHelpers;
use App\Http\Helpers\DataHelpers;
use App\Http\Helpers\Console;

use App\Models\Application\Kind;

class QuotesTestSeeder extends Seeder
{
    protected $scenarioCtr = 0;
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
        $this->makeLoanApplication("Consumer");
        $this->makeLoanApplication("Consumer");
        $this->makeLoanApplication("Commercial");
    }

    public function makeLoanApplication($loanProduct)
    {
        $commercial_kinds = ['2-2','2-3','2-4','2-6'];
        $employment_type = ['Full-Time','Part-Time','Casual','Self-Employed - Sole-Trader','Self-Employed - Company'];
        $income_verification_method = ['Full Documentation', 'Self Declaration'];
        $term_months = [12,24,36,48,60,72,84];
        $sale_type = ['Private Sale', 'Dealer'];
        $vehicle_condition = ['Used', 'New'];
        $year = ['2015','2016','2019','2020'];
        $credit_history = ['No Infringements','Paid Infringements'];
        $purchases_kinds = ['9-2','9-10','9-11', '9-12', '9-14', '9-27'];
        $residential_status = ['Renter Agent', 'Mortgage', 'Own Outright'];

        $application = FactoryHelpers::makeResource('applications');
        
        $loans = new App\Models\Application\Loan();
        $loans->kind_id = ($loanProduct == "Consumer") ? '2-5' : $commercial_kinds[$this->getRandomIndex($commercial_kinds)];
        $loans->quoted_term_months = $term_months[$this->getRandomIndex($term_months)];
        $loans->sale_type = $sale_type[$this->getRandomIndex($sale_type)];
        $loans->quoted_broker_fee = 2500;
        $loans->quoted_customer_rate = 30;
        $loans->quoted_payment_terms = 'In Arrears';
        $loans->application()->associate($application);
        $loans->save();

        $business = new App\Models\Application\Business();
        $business->application()->associate($application)->save();

        $person = new App\Models\Application\Person();
        $person->credit_status = $credit_history[$this->getRandomIndex($credit_history)];
        $person->date_of_birth = "1980-12-25";
        $person->application()->associate($application)->save();

        $purchase = new App\Models\Application\Purchase();
        $purchase->kind_id = $purchases_kinds[$this->getRandomIndex($purchases_kinds)];
        $purchase->nvic = null;
        $purchase->purchase_price = 45000;
        $purchase->required_loan_amount = 45000;
        $purchase->condition = $vehicle_condition[$this->getRandomIndex($vehicle_condition)];
        $purchase->year_of_manufacture = $year[$this->getRandomIndex($year)];
        $purchase->application()->associate($application)->save();


        for($ctr=1; $ctr<=2; $ctr++) {

            $situation = ($ctr == 1) ? "Current" : "Previous";

			$income = new App\Models\Application\Income();
            $income->income_situation = $situation;
            $income->employment_job_status = $employment_type[$this->getRandomIndex($employment_type)];
            $income->income_verification_method = $income_verification_method[$this->getRandomIndex($income_verification_method)];
            $income->start_date = '2010-08-05';
            $income->end_date = '2020-10-01';
            $income->application()->associate($application);
            $income->save();
            $income->people()->attach($person);
            $income->businesses()->attach($business);

			$occupancy = new App\Models\Application\Occupancy();
            $occupancy->occupancy_situation = $situation;
            $occupancy->residential_situation = $residential_status[$this->getRandomIndex($residential_status)];
            $occupancy->start_date = '2010-08-05';
            $occupancy->end_date = '2020-10-01';
            $occupancy->application()->associate($application);
            $occupancy->person()->associate($person);
            $occupancy->save();

            if($situation == "Current"){
                $this->makePart($application,$income,$person);
                $this->makePart($application,$occupancy,$person);
            }

        }
        
        $this->scenarioCtr++;
        
        Console::log("Scenario ".$this->scenarioCtr." Application ID: $application->id", true);

    }

    public function makePart($application,$parent,$child)
    {
        $part = new App\Models\Application\Part();
        $part->application()->associate($application);
        $part->priority = 1;
        $part->kind_id = '3-2';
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
