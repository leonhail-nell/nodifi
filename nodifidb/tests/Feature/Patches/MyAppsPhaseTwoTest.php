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

class MyAppsPhaseTwoTest extends TenantedTestCase
{
    /** @test */
    public function it_maps_subs_to_application_with_status_correctly()
    {
        DB::table('applications')->insert([
            ['id' => 1], ['id' => 2], ['id' => 3], ['id' => 4],['id' => 5],['id' => 6],['id' => 7],['id' => 8],
        ]);

        // setup status="Review" and stage = "Application Review" using id 1
        DB::table('subs')->insert([
            'application_id' => 1,
            'sf_lead'        => '5009p00000160snAAA',
            'status'         => null,
            'stage'          => null,
        ]);

        // setup status="Draft" and stage = "Active" using app id 2
        DB::table('subs')->insert([
            'application_id' => 2,
            'sf_lead'        => null,
            'status'         => null,
            'stage'          => null,
        ]);

        DB::table('leads')->insert([
            'application_id' => 2,
            'expanded' => 1,
        ]);

        // setup status="null" and stage = "null" using app id 3
        DB::table('subs')->insert([
            'application_id' => 3,
            'sf_lead'        => null,
            'status'         => null,
            'stage'          => null,
        ]);
        DB::table('leads')->insert([
            'application_id' => 3,
            'expanded' => 0,
            'form' => 'Scenario',
        ]);

        // setup direct mapping of status and stage using app id 4
        DB::table('subs')->insert([
            'application_id' => 4,
            'sf_lead'        => null,
            'status'         => 'Submitted',
            'stage'          => 'Active',
        ]);

        // setup status="Closed - Lost" and stage = "Closed" using app id 5
        DB::table('subs')->insert([
            'application_id' => 5,
            'sf_lead'        => '5009p00000160snAAA',
            'status'         => 'Closed',
            'stage'          => 'Lost',
        ]);

        // setup status="Closed - Won" and stage = "Won" using app id 6
        DB::table('subs')->insert([
            'application_id' => 6,
            'sf_lead'        => '5009p00000160snAAA',
            'status'         => 'Closed',
            'stage'          => 'Won',
        ]);

         // setup status="New" || stage = "Open" using app id 7
         DB::table('subs')->insert([
            'application_id' => 7,
            'sf_lead'        => null,
            'status'         => 'New',
            'stage'          => 'Won',
        ]);

         // setup status="New" || stage = "Open" using app id 8 
         DB::table('subs')->insert([
            'application_id' => 8,
            'sf_lead'        => null,
            'status'         => null,
            'stage'          => 'Open',
        ]);

        $this->seed(MyAppsPhaseTwoPatch::class);

        // setup status="Review" and stage = "Application Review" using id 1
        $application = Application::find(1);
        $this->assertSame('Review', $application->status->value);
        $this->assertSame('Application Review', $application->stage->value);

        // setup status="Draft" and stage = "Active" using app id 2
        $application = Application::find(2);
        $this->assertSame('Draft', $application->status->value);
        $this->assertSame('Active', $application->stage->value);

        // setup status="null" and stage = "null" using app id 3
        $application = Application::find(3);
        $this->assertNull($application->status);
        $this->assertNull($application->stage);

        // setup direct mapping of status and stage using app id 4
        $application = Application::find(4);
        $this->assertSame('Submitted', $application->status->value);
        $this->assertSame('Active', $application->stage->value);

        // setup status="Closed - Lost" and stage = "Closed" using app id 5
        $application = Application::find(5);
        $this->assertSame('Closed - Lost', $application->status->value);
        $this->assertSame('Lost', $application->stage->value);

        // setup status="Closed - Won" and stage = "Won" using app id 6
        $application = Application::find(6);
        $this->assertSame('Closed - Won', $application->status->value);
        $this->assertSame('Won', $application->stage->value);
        
        // setup status="New" || stage = "Open" using app id 7
        $application = Application::find(7);
        $this->assertSame('Review', $application->status->value);
        $this->assertSame('Application Review', $application->stage->value);

        // setup status="New" || stage = "Open" using app id 8 
        $application = Application::find(8);
        $this->assertSame('Review', $application->status->value);
        $this->assertSame('Application Review', $application->stage->value);

        
    }

    /** @test */
    public function it_maps_subs_to_application_fields_correctly()
    {
        $application = FactoryHelpers::factory('applications')->create();
        $subs = FactoryHelpers::factory('subs')->create([
            'application_id'           => $application->id,
            'credit_officer_name'      => 'John Doe',
            'settlement_officer_name'  => 'John Doe',
            'settlement_date'          => '2022-01-20',
            'application_created_date' => '2022-01-21',
            'approval_date'            => '2022-01-22',
            'closed_date'              => '2022-01-23',
            'approval_conditions'      => 'Approval conditions',
            'settlement_docs_req'      => 'Settlement document required',
        ]);

        $this->seed(MyAppsPhaseTwoPatch::class);

        $this->assertEquals($subs->fresh()->credit_officer_name, $application->fresh()->credit_officer_name);
        $this->assertEquals($subs->fresh()->settlement_officer_name, $application->fresh()->settlement_officer_name);
        $this->assertEquals($subs->fresh()->settlement_date, $application->fresh()->settlement_date);
        $this->assertEquals($subs->fresh()->application_created_date, $application->fresh()->created_at);
        $this->assertEquals($subs->fresh()->approval_date, $application->fresh()->approval_date);
        $this->assertEquals($subs->fresh()->closed_date, $application->fresh()->closed_date);
        $this->assertEquals($subs->fresh()->approval_conditions, $application->fresh()->approval_condition);
        $this->assertEquals($subs->fresh()->settlement_docs_req, $application->fresh()->settlement_docs_req);
    }

    /** @test */
    public function it_maps_subs_to_calculations_fields_correctly()
    {
        $application = FactoryHelpers::factory('applications')->create();
        $subs = FactoryHelpers::factory('subs')->create([
             'application_id'         => $application->id,
             'application_type'       => 'Consumer - Individual - Non Borrowing Spouse',
             'primary_applicant_name' => 'Marcus Smith',
             'loan_product'           => 'Commercial Asset',
         ]);

        DB::table('calculations')->insert(['id'=>1, 'application_id'=> $application->id]);

        $this->seed(MyAppsPhaseTwoPatch::class);
        $calcs = Calculation::find(1);

        $this->assertEquals($subs->application_type, $calcs->application_type);
        $this->assertEquals($subs->primary_applicant_name, $calcs->application_name);
        $this->assertEquals($subs->loan_product, $calcs->app_loan_type);
    }

    /** @test */
    public function it_maps_subs_to_assister_submissions_fields_correctly()
    {
        $application = FactoryHelpers::factory('applications')->create();
        $sf = [
            'sf-lead'              => '00Q9p000001QesVEAS',
            'sf-case'              => '5009p00000160snAAA',
            'sf-application-number' => '00563739',
            'sf-opportunity'       => null,
         ];
        FactoryHelpers::factory('subs')->create([
            'application_id'       => $application->id,
            'sf_lead'              => $sf['sf-lead'],
            'sf_scenario'          => $sf['sf-case'],
            'application_number'   => $sf['sf-application-number'],
            'sf_opportunity'       => $sf['sf-opportunity'],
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
              'brokerage_inc_gst' => null,
              'sale_type' => 'Dealer',
              'quoted_bank_fees' => null,
              'unsecured_loan_reason' => null,
              'loan_term' => 60,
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
        $this->assertEquals($subs->appbrokerage_inc_gstlication_type, $loan->actual_broker_commission_inc_gst);
        $this->assertEquals($subs->sale_type, $loan->sale_type);
        $this->assertEquals($subs->quoted_bank_fees, $loan->quoted_bank_fees);
        $this->assertEquals($subs->unsecured_loan_reason, $loan->personal_loan_reason);
        $this->assertEquals($subs->loan_term, $loan->actual_term_months);
        $this->assertEquals($subs->total_amount_financed, $loan->actual_naf);
        $this->assertEquals($subs->total_bank_fees, $loan->actual_bank_fees);
    }
}
