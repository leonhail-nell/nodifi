<?php

namespace Tests\Feature\Patches;

use App\Models\Application\Application;
use App\Models\Application\AssisterSubmission;
use App\Models\Application\Calculation;
use App\Models\Application\Loan;
use Illuminate\Support\Facades\DB;
use MyAppsPhaseTwoPatch;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;
use App\Nodifi\Enum\Values\ApplicationTarget;

class MyAppsPhaseTwoTest extends TenantedTestCase
{
    /** @test */
    public function checks_when_status_is_NULL_or_stage_is_NULL_and_sflead_is_NOT_NULL()
    {

         // setup status="Review" and stage = "Application Review" 
        $application = FactoryHelpers::factory('applications')->create();
        DB::table('subs')->insert([
            'application_id' => $application->getKey(),
            'sf_lead'        => '5009p00000160snAAA',
            'status'         => null,
            'stage'          => null,
        ]);
        
        $this->seed(MyAppsPhaseTwoPatch::class);
        
        $this->assertSame('Review', $application->fresh()->status->value);
        $this->assertSame('Application Review', $application->fresh()->stage->value);
    }


    /** @test */
    public function checks_when_lead_expanded_is_NOT_1_and_lead_form_is_SCENARIO_and_sflead_is_NULL()
    {
        // setup status="Draft" and stage = "Active" 
        $application = FactoryHelpers::factory('applications')->create();
        DB::table('subs')->insert([
            'application_id' => $application->getKey(),
            'sf_lead'        => null,
            'status'         => null,
            'stage'          => null,
        ]);
        DB::table('leads')->insert([
            'application_id' => $application->getKey(),
            'expanded' => 0,
            'form' => 'Scenario'
        ]);

        $application2 = FactoryHelpers::factory('applications')->create();
        DB::table('subs')->insert([
            'application_id' => $application2->getKey(),
            'sf_lead'        => null,
            'status'         => null,
            'stage'          => null,
        ]);
        DB::table('leads')->insert([
            'application_id' => $application2->getKey(),
            'expanded' => null,
            'form' => 'Scenario'
        ]);


        $this->seed(MyAppsPhaseTwoPatch::class);

        $this->assertNull($application->refresh()->status);
        $this->assertNull($application->refresh()->stage);
        $this->assertNull($application2->refresh()->status);
        $this->assertNull($application2->refresh()->stage);
    }

     /** @test */
     public function checks_when_lead_expanded_is_1_and_lead_form_is_SCENARIO_and_sflead_is_NULL()
     {
         // setup status="Draft" and stage = "Active" 
         $application = FactoryHelpers::factory('applications')->create();
         DB::table('subs')->insert([
             'application_id' => $application->getKey(),
             'sf_lead'        => null,
             'status'         => null,
             'stage'          => null,
         ]);
         DB::table('leads')->insert([
             'application_id' => $application->getKey(),
             'expanded' => 1,
             'form' => 'Scenario'
         ]);
 
         $this->seed(MyAppsPhaseTwoPatch::class);
 
         $this->assertSame('Draft', $application->refresh()->status->value);
         $this->assertSame('Active', $application->refresh()->stage->value);
     }

     /** @test */
     public function checks_when_status_has_value_and_stage_has_value_should_retain_the_same_value()
     {
         $application = FactoryHelpers::factory('applications')->create();
         DB::table('subs')->insert([
            'application_id' => $application->getKey(),
            'sf_lead'        => null,
            'status'         => 'Submitted',
            'stage'          => 'Active',
        ]);

 
         $this->seed(MyAppsPhaseTwoPatch::class);
 
         $this->assertSame('Submitted', $application->refresh()->status->value);
        $this->assertSame('Active', $application->refresh()->stage->value);
     }

      /** @test */
      public function checks_when_status_is_CLOSED_and_stage_is_LOST()
      {
          $application = FactoryHelpers::factory('applications')->create();
          DB::table('subs')->insert([
             'application_id' => $application->getKey(),
             'sf_lead'        => '5009p00000160snAAA',
             'status'         => 'Closed',
             'stage'          => 'Lost',
         ]);
 

        $this->seed(MyAppsPhaseTwoPatch::class);

        $this->assertSame('Closed - Lost', $application->refresh()->status->value);
        $this->assertSame('Lost', $application->refresh()->stage->value);
      }
      
       /** @test */
       public function checks_when_status_is_CLOSED_and_stage_is_WON()
       {
           $application = FactoryHelpers::factory('applications')->create();
           DB::table('subs')->insert([
              'application_id' => $application->getKey(),
              'sf_lead'        => '5009p00000160snAAA',
              'status'         => 'Closed',
              'stage'          => 'Won',
          ]);
  
 
         $this->seed(MyAppsPhaseTwoPatch::class);
 
         $this->assertSame('Closed - Won', $application->refresh()->status->value);
         $this->assertSame('Won', $application->refresh()->stage->value);
       }

       /** @test */
       public function checks_when_status_is_NEW_OR_stage_is_OPEN()
       {
           $application = FactoryHelpers::factory('applications')->create();
           DB::table('subs')->insert([
              'application_id' => $application->getKey(),
              'sf_lead'        => '5009p00000160snAAA',
              'status'         => 'New',
              'stage'          => 'Won',
          ]);

          $application2 = FactoryHelpers::factory('applications')->create();
           DB::table('subs')->insert([
              'application_id' => $application2->getKey(),
              'sf_lead'        => '5009p00000160snAAA',
              'status'         => null,
              'stage'          => 'Open',
          ]);
  
 
         $this->seed(MyAppsPhaseTwoPatch::class);
 
         $this->assertSame('Review', $application->refresh()->status->value);
         $this->assertSame('Application Review', $application->refresh()->stage->value);

         $this->assertSame('Review', $application2->refresh()->status->value);
         $this->assertSame('Application Review', $application2->refresh()->stage->value);
       }

    /** @test */
    public function it_maps_application_to_application_fields_correctly()
    {
        $application1 = FactoryHelpers::factory('applications')->create([
            'created_at' => "2021-05-27 23:58:45"
        ]);

        $application2 = FactoryHelpers::factory('applications')->create([
            'created_at' => null
        ]);

        $this->seed(MyAppsPhaseTwoPatch::class);

        $this->assertSame('2021-05-27', $application1->refresh()->submitted_to_assister_date->format('Y-m-d'));
        $this->assertNull($application2->submitted_to_assister_date);
        
    }

    /** @test */
    public function it_maps_subs_to_application_fields_correctly()
    {
        $application = FactoryHelpers::factory('applications')->create();
        $subs = FactoryHelpers::factory('subs')->create([
            'application_id'           => $application->id,
            'credit_officer_name'      => 'John Doe',
            'settlement_officer_name'  => 'Jane Doe',
            'settlement_date'          => '2022-01-20',
            'application_created_date' => '2022-01-21',
            'approval_date'            => '2022-01-22',
            'closed_date'              => '2022-01-23',
            'approval_conditions'      => 'Approval conditions',
            'settlement_docs_req'      => 'Settlement document required',
            'sf_lead'                  => null,
            'sf_scenario'              => null,
        ]);

        $applicationWithLead = FactoryHelpers::factory('applications')->create();
        $subsWithLead = FactoryHelpers::factory('subs')->create([
            'application_id'           => $applicationWithLead->id,
            'sf_lead'                  => 'Any Value'
        ]);

        $applicationWithScenario = FactoryHelpers::factory('applications')->create();
        $subsWithScenario = FactoryHelpers::factory('subs')->create([
            'application_id'           => $applicationWithScenario->id,
            'sf_scenario'              => 'Any Value'
        ]);

        $applicationWithScenarioAndLead = FactoryHelpers::factory('applications')->create();
        $subsWithScenarioAndLead = FactoryHelpers::factory('subs')->create([
            'application_id'           => $applicationWithScenarioAndLead->id,
            'sf_scenario'              => 'Any Value',
            'sf_lead'                  => 'Any Value'
        ]);

        $this->seed(MyAppsPhaseTwoPatch::class);

        $this->assertEquals($subs->fresh()->credit_officer_name, $application->fresh()->credit_officer_name);
        $this->assertEquals($subs->fresh()->settlement_officer_name, $application->fresh()->settlement_officer_name);
        $this->assertEquals($subs->fresh()->settlement_date, $application->fresh()->settlement_date);
        $this->assertEquals($subs->fresh()->approval_date, $application->fresh()->approval_date);
        $this->assertEquals($subs->fresh()->closed_date, $application->fresh()->closed_date);
        $this->assertEquals($subs->fresh()->approval_conditions, $application->fresh()->approval_condition);
        $this->assertEquals($subs->fresh()->settlement_docs_req, $application->fresh()->settlement_docs_req);

        // target

        $this->assertNull($application->fresh()->target);
        $this->assertTrue($applicationWithLead->fresh()->target->isAssister());
        $this->assertNull($applicationWithScenario->fresh()->target);
        $this->assertTrue($applicationWithScenarioAndLead->fresh()->target->isAssister());

        // locked

        $this->assertSame(0, $application->fresh()->locked);
        $this->assertSame(1, $applicationWithLead->fresh()->locked);
        $this->assertSame(0, $applicationWithScenario->fresh()->locked);
        $this->assertSame(1, $applicationWithScenarioAndLead->fresh()->locked);
    }

    /** @test */
    public function it_maps_subs_to_calculations_fields_correctly()
    {
        $application = FactoryHelpers::factory('applications')->create([]);
        $subs = FactoryHelpers::factory('subs')->create([
             'application_id'         => $application->id,
             'application_type'       => 'Consumer - Individual - Non Borrowing Spouse',
             'primary_applicant_name' => 'Marcus Smith',
             'loan_product'           => 'Commercial Asset',
         ]);

        DB::table('calculations')->insert([
            'id'=>1, 
            'application_id'=> $application->id,
            'application_type' => 'Commercial - Company',
        ]);

        $this->seed(MyAppsPhaseTwoPatch::class);
        $calcs = Calculation::find(1);

        $this->assertEquals($subs->primary_applicant_name, $calcs->application_name);
        $this->assertEquals($subs->loan_product, $calcs->app_loan_type);

        // application_type should not change
        // this valueis already calculated and populated on PROD records 
        // (excluding a few records, but none that aren't tests or older than a month, so probably not active)
        $this->assertEquals('Commercial - Company', $calcs->application_type); 
    }

    /** @test */
    public function it_maps_subs_to_assister_submissions_fields_correctly()
    {
        $application = FactoryHelpers::factory('applications')->create();
        $sf = [
            'sf-lead'              => '00Q9p000001QesVEAS',
            'sf-case'              => '5009p00000160snAAA',
            'sf-application-number' => '00563739',
         ];
        FactoryHelpers::factory('subs')->create([
            'application_id'       => $application->id,
            'sf_lead'              => $sf['sf-lead'],
            'sf_scenario'          => $sf['sf-case'],
            'application_number'   => $sf['sf-application-number'],
            'sf_opportunity'       => null,
         ]);

        $this->seed(MyAppsPhaseTwoPatch::class);
        $assister = AssisterSubmission::first();

        $this->assertNotNull($assister->external_data);
        $this->assertEmpty(array_merge(array_diff($sf, $assister->external_data), array_diff($assister->external_data, $sf)));
        $this->assertSame(1, $assister->assister_id);
        $this->assertSame(1, $assister->active);
    }

    /** @test */
    public function it_maps_subs_to_loans_fields_correctly()
    {
        $application = FactoryHelpers::factory('applications')->create();
        $subs = FactoryHelpers::factory('subs')->create([
              'application_id'         => $application->id,
              'required_loan_amount' => 1200,
              'payment_frequency' => 'Daily',
              'regular_monthly_payment' =>  831.51,
              'payment_terms' => 'In Arrears',
              'balloon' => 0,
              'base_rate' => 23,
              'loan_rate' => 25,
              'brokerage_inc_gst' => 123.45,
              'sale_type' => 'Dealer',
              'total_bank_fees' => 234.45,
              'unsecured_loan_reason' => 'Vehicle Repairs',
              'loan_term' => '60 months',
              'total_amount_financed' => 145,
              'total_bank_fees' => 1500.0,
          ]);
        DB::table('loans')->insert(['id'=>1, 'application_id'=> $application->id]);

        $this->seed(MyAppsPhaseTwoPatch::class);
        $loan = Loan::find(1);
        
        $this->assertEquals($subs->required_loan_amount, $loan->actual_required_loan_amount);
        $this->assertEquals($subs->payment_frequency, $loan->actual_payment_frequency);
        $this->assertEquals($subs->regular_monthly_payment, $loan->actual_monthly_payments);
        $this->assertEquals($subs->payment_terms, $loan->actual_payment_terms);
        $this->assertEquals($subs->balloon, $loan->actual_balloon);
        $this->assertEquals($subs->base_rate, $loan->actual_base_rate);
        $this->assertEquals($subs->loan_rate, $loan->actual_customer_rate);
        $this->assertEquals($subs->brokerage_inc_gst, $loan->actual_broker_commission_inc_gst);
        $this->assertEquals($subs->sale_type, $loan->sale_type);
        $this->assertEquals($subs->unsecured_loan_reason, $loan->personal_loan_reason);
        $this->assertSame(60, $loan->actual_term_months);
        $this->assertEquals($subs->total_amount_financed, $loan->actual_naf);
        $this->assertEquals($subs->total_bank_fees, $loan->actual_bank_fees);
    }

    /** @test */
    public function it_does_not_overwrite_existing_loan_fields_with_null_subs_values()
    {
        $application = FactoryHelpers::factory('applications')->create([

        ]);
        $loan = FactoryHelpers::factory('loans')->create([
              'application_id' => $application->id,
              'sale_type' => 'Dealer',
              'quoted_bank_fees' => 123.45,
              'personal_loan_reason' => 'Education',
              'actual_term_months' => 24,
        ]);
        $subs = FactoryHelpers::factory('subs')->create([
              'application_id' => $application->id,
              'sale_type' => null,
              'quoted_bank_fees' => null,
              'unsecured_loan_reason' => null,
              'loan_term' => null
        ]);
        
        $this->seed(MyAppsPhaseTwoPatch::class);

        $this->assertEquals('Dealer', $loan->fresh()->sale_type);
        $this->assertEquals(123.45, $loan->fresh()->quoted_bank_fees);
        $this->assertEquals('Education', $loan->fresh()->personal_loan_reason);
        $this->assertEquals(24, $loan->fresh()->actual_term_months);

    }
}


