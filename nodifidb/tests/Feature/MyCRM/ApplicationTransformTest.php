<?php

namespace Tests\Feature\MyCRM;

use App\Models\Application\LenderSubmission;
use App\Models\Application\Loan;
use App\Models\Application\Purchase;
use Laravel\Passport\Passport;
use Ramsey\Uuid\Uuid;
use Tests\TenantedTestCase;

class ApplicationTransformTest extends TenantedTestCase
{
    /**
     * @test
     */
    public function it_transforms_application_to_mycrm_format()
    {
        Passport::actingAs($this->resolveActor('admin'));

        $loan = Loan::factory()
            ->consumerIndividual()
            ->withApplication([
                'credit_officer_name' => 'Sam Greenwood',
                'source_external_reference' => 'Lixi-edcf2e5b-9ddd-4d59-bd90-23413ce82f34 (LoanScenario-4726320-)',
            ])
            ->create([
                'kind_id' => '9-2',
                'actual_lender_quote_algorithm_slug' => 'nod-asset-angle',
            ]);

        $lenderSubmission = LenderSubmission::factory()
             ->activeLenderAngle()
             ->withApplication($loan->application)
             ->create([
                 'external_reference' => Uuid::uuid4(),
             ]);

        Purchase::factory()->motorVehicle()->withApplication($loan->application)->create();

        $response = $this
            ->getJson(route('mycrm.application', $loan->application->id))
            ->assertSuccessful()
            ->json();

        dump($response);

        $this->assertEquals($loan->application->id, data_get($response, 'data.id'));
        $this->assertEquals($loan->application->guid, data_get($response, 'data.guid'));
        $this->assertEquals('Lixi-edcf2e5b-9ddd-4d59-bd90-23413ce82f34', data_get($response, 'data.lixi-id'));
        $this->assertEquals('4726320', data_get($response, 'data.loan-scenario-id'));
        $this->assertEquals('Asset Finance', data_get($response, 'data.type'));
        $this->assertEquals('Draft', data_get($response, 'data.status'));
        $this->assertEquals('Car Loan', data_get($response, 'data.purpose'));
        $this->assertEquals('Motor Vehicle', data_get($response, 'data.security-type'));
        $this->assertEquals('Sample Reference', data_get($response, 'data.lender-reference'));
        $this->assertEquals($lenderSubmission->external_reference, data_get($response, 'data.lender-submission-reference'));
        $this->assertEquals(39000, data_get($response, 'data.loan-amount'));
        $this->assertEquals('Angle', data_get($response, 'data.lender'));
        $this->assertEquals(55000, data_get($response, 'data.purchase-price'));
        $this->assertEquals(29000, data_get($response, 'data.repayment-amount'));
        $this->assertEquals('Monthly', data_get($response, 'data.repayment-frequency'));
        $this->assertEquals(60, data_get($response, 'data.loan-term'));
        $this->assertEquals(39000, data_get($response, 'data.referrer-commission'));
        $this->assertEquals(sprintf('nodifi_testing_tenant-%s', $loan->application->id), data_get($response, 'data.referral-id'));
        $this->assertEquals('Sam Greenwood', data_get($response, 'data.referral-agent'));
    }
}
