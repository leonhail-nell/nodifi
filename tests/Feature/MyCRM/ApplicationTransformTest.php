<?php

namespace Tests\Feature\MyCRM;

use App\Models\Application\Application;
use App\Models\Application\Lender;
use App\Models\Application\LenderSubmission;
use App\Models\Application\Loan;
use App\Models\Application\Purchase;
use App\User;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

class ApplicationTransformTest extends TenantedTestCase
{
    /** @test */
    public function it_uses_null_values_as_defaults_instead_of_0(): void
    {
        Passport::actingAs($this->resolveActor('admin'));

        $user = User::factory()->create();

        $application = Application::factory()->create([
            'credit_officer_name' => $user->name,
            'credit_officer_user_id' => $user->id,
            'source_external_reference' => 'Lixi-edcf2e5b-9ddd-4d59-bd90-23413ce82f34 (LoanScenario-4726320-)',
        ]);

        $application->loan()->save(
            $loan = Loan::factory()->null()->make([])
        );

        $loan->update(['loan_type' => 'Asset Finance', 'actual_term_months' => 0]);

        $response = $this
            ->getJson(route('mycrm.application', [$application->id]))
            ->assertSuccessful()
            ->assertJsonSchema('schemas/mycrm/application.json')
            ->json();

        $data = $response['data'];

        $this->assertEquals($application->id, data_get($response, 'data.id'));
        $this->assertEquals($application->guid, data_get($response, 'data.guid'));
        $this->assertEquals('edcf2e5b-9ddd-4d59-bd90-23413ce82f34', data_get($response, 'data.lixi-id'));
        $this->assertEquals('LoanScenario-4726320-', data_get($response, 'data.mycrm-external-id'));
        $this->assertEquals('Asset Finance', data_get($response, 'data.type'));
        $this->assertEquals('Draft', data_get($response, 'data.status'));
        $this->assertNull($data['purpose']);
        $this->assertNull($data['security-type']);
        $this->assertNull($data['lender-reference']);
        $this->assertNull($data['loan-amount']);
        $this->assertNull($data['lender']);
        $this->assertNull($data['purchase-price']);
        $this->assertNull($data['repayment-amount']);
        $this->assertNull($data['repayment-frequency']);
        $this->assertNull($data['loan-term']);
        $this->assertNull($data['referrer-commission']);
        $this->assertEquals(sprintf('nodifitestingtenant-%s', $loan->application->id), data_get($response, 'data.referral-id'));
        $this->assertEquals($user->name, data_get($response, 'data.referral-agent'));
    }

    /**
     * @test
     */
    public function it_transforms_application_to_mycrm_format(): void
    {
        Passport::actingAs($this->resolveActor('admin'));

        $user = User::factory()->create();

        $lender = Lender::factory()->create();

        $application = Application::factory()->create([
            'credit_officer_name' => $user->name,
            'credit_officer_user_id' => $user->id,
            'source_external_reference' => 'Lixi-edcf2e5b-9ddd-4d59-bd90-23413ce82f34 (LoanScenario-4726320-)',
        ]);

        $loan = Loan::factory()
            ->consumerIndividual()
            ->withApplication($application)
            ->create([
                'actual_lender_id' => $lender->id,
            ]);

        LenderSubmission::factory()
            ->activeLenderNowFinance()
            ->withApplication($application)
            ->create([
                'external_reference' => 'edcf2e5b-9ddd-4d59-bd90-23413ce82f34',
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
        $this->assertEquals('edcf2e5b-9ddd-4d59-bd90-23413ce82f34', data_get($response, 'data.lender-submission-reference'));
        $this->assertEquals(39000, data_get($response, 'data.loan-amount'));
        $this->assertEquals($lender->name, data_get($response, 'data.lender'));
        $this->assertEquals(88296, data_get($response, 'data.purchase-price'));
        $this->assertEquals(29000, data_get($response, 'data.repayment-amount'));
        $this->assertEquals('Monthly', data_get($response, 'data.repayment-frequency'));
        $this->assertEquals(60, data_get($response, 'data.loan-term'));
        $this->assertEquals(39000, data_get($response, 'data.referrer-commission'));
        $this->assertEquals(sprintf('nodifitestingtenant-%s', $loan->application->id), data_get($response, 'data.referral-id'));
        $this->assertEquals($user->name, data_get($response, 'data.referral-agent'));
    }

    /** @test */
    public function it_needs_authentication(): void
    {
        $application = Application::factory()->create();

        $this
            ->getJson(route('mycrm.application', $application))
            ->assertUnauthorized();
    }

    /** @test */
    public function it_needs_permissions_to_read_application(): void
    {
        $application = Application::factory()->owned()->create();

        $this->actingAs($this->resolveActor('user'));

        $this
            ->getJson(route('mycrm.application', $application))
            ->assertUnauthorized();
    }

    /**
     * @test
     */
    public function it_can_read_owned_application(): void
    {
        $application = Application::factory()->owned()->consumerIndividual()->withActiveLenderSubmissionsNowFinance()->create();
        $application->loan->actual_lender_quote_algorithm_slug = 'nod-asset-angle';
        $application->loan->save();

        Passport::actingAs($application->owner);

        $this
            ->getJson(route('mycrm.application', $application))
            ->assertSuccessful();
    }

    /** @test */
    public function it_errors_when_no_loan(): void
    {
        $application = Application::factory()->create();

        Passport::actingAs($this->resolveActor('admin'));

        $this
            ->getJson(route('mycrm.application', $application))
            ->assertStatus(500);
    }

    /** @test */
    public function it_doesnt_error_with_no_purchase()
    {
        /** @var Application $application */
        $application = Application::factory()->create();
        $application->purchases()->delete();

        Loan::factory()
            ->consumerIndividual()
            ->withApplication($application)
            ->create([
                'actual_lender_quote_algorithm_slug' => 'api-personal-now-finance',
            ]);

        Passport::actingAs($this->resolveActor('admin'));

        $this
            ->getJson(route('mycrm.application', $application))
            ->assertStatus(200);
    }

    /** @test */
    public function it_doesnt_error_with_no_lender()
    {
        /** @var Application $application */
        $application = Application::factory()->create();

        Loan::factory()
            ->consumerIndividual()
            ->withApplication($application)
            ->create();

        Passport::actingAs($this->resolveActor('admin'));

        $this
            ->getJson(route('mycrm.application', $application))
            ->assertStatus(200);
    }

    /** @test */
    public function it_doesnt_error_with_no_repayment_information()
    {
        /** @var Application $application */
        $application = Application::factory()->create();

        Loan::factory()
            ->consumerIndividual()
            ->withApplication($application)
            ->create(['actual_monthly_payments' => null, 'actual_payment_frequency' => null]);

        Passport::actingAs($this->resolveActor('admin'));

        $this
            ->getJson(route('mycrm.application', $application))
            ->assertStatus(200);
    }

    /** @test */
    public function it_doesnt_resolve_parent_kind_if_motor_vehicle()
    {
        Passport::actingAs($this->resolveActor('admin'));

        $user = User::factory()->create();

        $application = Application::factory()->create([
            'credit_officer_name' => $user->name,
            'credit_officer_user_id' => $user->id,
            'source_external_reference' => 'Lixi-edcf2e5b-9ddd-4d59-bd90-23413ce82f34 (LoanScenario-4726320-)',
        ]);

        Loan::factory()
            ->consumerIndividual()
            ->withApplication($application)
            ->create([
                'actual_lender_quote_algorithm_slug' => 'api-personal-now-finance',
            ]);

        Purchase::factory()
            ->motorVehicle()
            ->withApplication($application)
            ->create([
                'kind_id' => '9-2',
            ]);

        $response = $this
            ->getJson(route('mycrm.application', [$application->id]))
            ->assertSuccessful();

        $this->assertEquals('Motor Vehicle', $response->json('data.security-type'));

    }

    /** @test */
    public function it_uses_parent_kind_for_not_motor_vehicle()
    {
        $this->withoutExceptionHandling();

        Passport::actingAs($this->resolveActor('admin'));

        $user = User::factory()->create();

        $application = Application::factory()->create([
            'credit_officer_name' => $user->name,
            'credit_officer_user_id' => $user->id,
            'source_external_reference' => 'Lixi-edcf2e5b-9ddd-4d59-bd90-23413ce82f34 (LoanScenario-4726320-)',
        ]);

        Loan::factory()
            ->consumerIndividual()
            ->withApplication($application)
            ->create([
                'actual_lender_quote_algorithm_slug' => 'api-personal-now-finance',
            ]);

        Purchase::factory()
            ->motorVehicle()
            ->withApplication($application)
            ->create([
                'kind_id' => '9-38',
            ]);

        $response = $this
            ->getJson(route('mycrm.application', [$application->id]))
            ->assertSuccessful();

        $this->assertEquals('Real Estate - Established', $response->json('data.security-type'));
    }
}
