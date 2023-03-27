<?php

namespace Tests\Feature\MyCRM;

use App\Models\Application\LenderSubmission;
use App\Models\Application\Loan;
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
        Passport::actingAs($actor = $this->resolveActor('admin'));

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

        LenderSubmission::factory()
            ->activeLenderAngle()
            ->withApplication($loan->application)
            ->create([
                'external_reference' => Uuid::uuid4(),
            ]);

        $response = $this
            ->getJson(route('mycrm.application', $loan->application->id))
            ->assertSuccessful()
            ->json();

        dump($response);

        $this->assertEquals('Lixi-edcf2e5b-9ddd-4d59-bd90-23413ce82f34', data_get($response, 'data.lixi-id'));
        $this->assertEquals('4726320', data_get($response, 'data.loan-scenario-id'));
        $this->assertEquals('Motor Vehicle', data_get($response, 'data.security-type'));
        $this->assertEquals('Lixi-edcf2e5b-9ddd-4d59-bd90-23413ce82f34', data_get($response, 'data.lixi-id'));
        $this->assertEquals('Lixi-edcf2e5b-9ddd-4d59-bd90-23413ce82f34', data_get($response, 'data.lixi-id'));
        $this->assertEquals('Lixi-edcf2e5b-9ddd-4d59-bd90-23413ce82f34', data_get($response, 'data.lixi-id'));
    }
}
