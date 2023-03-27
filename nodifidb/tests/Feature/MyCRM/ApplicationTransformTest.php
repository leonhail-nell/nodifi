<?php

namespace Tests\Feature\MyCRM;

use App\Models\Application\Application;
use App\Models\Application\LenderSubmission;
use App\Models\Application\Loan;
use App\Models\Application\Purchase;
use App\User;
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

        $user = User::factory()->create();

        $application = Application::factory()->create([
            'credit_officer_name' => $user->name,
            'credit_officer_user_id' => $user->id,
            'source_external_reference' => 'Lixi-edcf2e5b-9ddd-4d59-bd90-23413ce82f34 (LoanScenario-4726320-)',
        ]);

        $loan = Loan::factory()
            ->consumerIndividual()
            ->withApplication($application)
            ->create([
                'actual_lender_quote_algorithm_slug' => 'api-personal-now-finance',
            ]);

        $lenderSubmission = LenderSubmission::factory()
             ->activeLenderNowFinance()
             ->withApplication($application)
             ->create([
                 'external_reference' => Uuid::uuid4(),
             ]);

        Purchase::factory()
            ->motorVehicle()
            ->withApplication($loan->application)
            ->create([
                'kind_id' => '9-2',
            ]);

        $response = $this
            ->getJson(route('mycrm.application', [$loan->application->id]))
            ->assertSuccessful()
            ->assertJsonSchema('schemas/mycrm/application.json')
            ->json();

        $this->assertEquals($loan->application->id, data_get($response, 'data.id'));
        $this->assertEquals($loan->application->guid, data_get($response, 'data.guid'));
        $this->assertEquals('edcf2e5b-9ddd-4d59-bd90-23413ce82f34', data_get($response, 'data.lixi-id'));
        $this->assertEquals('LoanScenario-4726320-', data_get($response, 'data.mycrm-external-id'));
        $this->assertEquals('Asset Finance', data_get($response, 'data.type'));
        $this->assertEquals('Draft', data_get($response, 'data.status'));
        $this->assertEquals('Car Loan', data_get($response, 'data.purpose'));
        $this->assertEquals('Motor Vehicle', data_get($response, 'data.security-type'));
        $this->assertEquals('Sample Reference', data_get($response, 'data.lender-reference'));
        $this->assertEquals($lenderSubmission->external_reference, data_get($response, 'data.lender-submission-reference'));
        $this->assertEquals(39000, data_get($response, 'data.loan-amount'));
        $this->assertEquals('Now Finance', data_get($response, 'data.lender'));
        $this->assertEquals(55000, data_get($response, 'data.purchase-price'));
        $this->assertEquals(29000, data_get($response, 'data.repayment-amount'));
        $this->assertEquals('Monthly', data_get($response, 'data.repayment-frequency'));
        $this->assertEquals(60, data_get($response, 'data.loan-term'));
        $this->assertEquals(39000, data_get($response, 'data.referrer-commission'));
        $this->assertEquals(sprintf('nodifi_testing_tenant-%s', $loan->application->id), data_get($response, 'data.referral-id'));
        $this->assertEquals($user->name, data_get($response, 'data.referral-agent'));
    }
}
