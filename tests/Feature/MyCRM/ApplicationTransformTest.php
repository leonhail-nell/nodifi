<?php

namespace Tests\Feature\MyCRM;

use App\Enums\Applications as Nodifi;
use App\Enums\MyCRM;
use App\Models\Application\Application;
use App\Models\Application\Lender;
use App\Models\Application\LenderSubmission;
use App\Models\Application\Loan;
use App\Models\Application\Purchase;
use App\Models\Model;
use App\Nodifi\CalculationEngine;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\Frequency;
use App\User;
use DateTime;
use Illuminate\Support\Facades\Storage;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Tests\TenantedTestCase;

#[Group('MyCRM')]
class ApplicationTransformTest extends TenantedTestCase
{
    #[Test]
    public function it_uses_null_values_as_defaults_instead_of_0(): void
    {
        Passport::actingAs($this->resolveActor('admin'));

        $user = User::factory()->create();

        $application = Application::factory()->owned()->create([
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

        $this->assertEquals($application->id, $response['data']['id']);
        $this->assertEquals($application->guid, $response['data']['guid']);
        $this->assertEquals('edcf2e5b-9ddd-4d59-bd90-23413ce82f34', $response['data']['lixi-id']);
        $this->assertEquals('LoanScenario-4726320-', $response['data']['mycrm-external-id']);
        $this->assertEquals('Asset Finance', $response['data']['type']);
        $this->assertEquals('Draft', $response['data']['status']);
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
        $this->assertEquals(sprintf('nodifi-%s', $loan->application->id), $response['data']['referral-id']);
        $this->assertEquals($user->name, $response['data']['referral-agent']);
        $this->assertEquals($application->updated_at->toDateString(), $response['data']['updated-at']);
    }

    #[Test]
    public function it_transforms_application_to_mycrm_format(): void
    {
        Passport::actingAs($this->resolveActor('admin'));

        $user = User::factory()->create();

        $lender = Lender::firstOrCreate(['name' => 'Pepper', 'slug' => 'pepper']);

        $application = Application::factory()->owned()->create([
            'credit_officer_name' => $user->name,
            'credit_officer_user_id' => $user->id,
            'source_external_reference' => 'Lixi-edcf2e5b-9ddd-4d59-bd90-23413ce82f34 (LoanScenario-4726320-)',
            'target' => 'Assister',
            'submitted_to_assister_date' => new DateTime('2023-01-01'),
        ]);

        $loan = Loan::factory()
            ->consumerIndividual()
            ->withApplication($application)
            ->create([
                'actual_lender_id' => $lender->id,
                'actual_total_amount_financed' => 12345,
                'actual_required_loan_amount' => 456789,
            ]);

        LenderSubmission::factory()
            ->activeLenderNowFinance()
            ->withApplication($application)
            ->create([
                'external_reference' => 'edcf2e5b-9ddd-4d59-bd90-23413ce82f34',
            ]);

        $purchase = Purchase::factory()
            ->motorVehicle()
            ->withApplication($loan->application)
            ->create([
                'kind_id' => '9-2',
                'make' => 'BMW',
                'model' => 'M5',
                'variant' => 'Competition',
                'year_of_manufacture' => 2022,
                'purchase_price' => 150000,
                'cash_deposit' => null,
                'payout_amount' => 100000,
            ]);

        CalculationEngine::calculateValuesInApplication($application);

        $response = $this
            ->getJson(route('mycrm.application', [$loan->application->id]))
            ->assertSuccessful()
            ->assertJsonSchema('schemas/mycrm/application.json')
            ->json();

        $this->assertEquals($loan->application->id, $response['data']['id']);
        $this->assertEquals($loan->application->guid, $response['data']['guid']);
        $this->assertEquals('edcf2e5b-9ddd-4d59-bd90-23413ce82f34', $response['data']['lixi-id']);
        $this->assertEquals('LoanScenario-4726320-', $response['data']['mycrm-external-id']);
        $this->assertEquals('Asset Finance', $response['data']['type']);
        $this->assertEquals('Draft', $response['data']['status']);
        $this->assertEquals('Car Loan', $response['data']['purpose']);
        $this->assertEquals('Motor Vehicle', $response['data']['security-type']);
        $this->assertEquals('Sample Reference', $response['data']['lender-reference']);
        $this->assertEquals('edcf2e5b-9ddd-4d59-bd90-23413ce82f34', $response['data']['lender-submission-reference']);
        $this->assertEquals(235000, $response['data']['required-loan-amount']);
        $this->assertEquals(236113, $response['data']['loan-amount']);
        $this->assertEquals($lender->slug, $response['data']['lender']);
        $this->assertEquals(150000, $response['data']['purchase-price']);
        $this->assertEquals(29000, $response['data']['repayment-amount']);
        $this->assertEquals('Monthly', $response['data']['repayment-frequency']);
        $this->assertEquals(60, $response['data']['loan-term']);
        $this->assertEquals(39000, $response['data']['referrer-commission']);
        $this->assertEquals(sprintf('nodifi-%s', $loan->application->id), $response['data']['referral-id']);
        $this->assertEquals($user->name, $response['data']['referral-agent']);
        $this->assertEquals($loan->actual_broker_commission_inc_gst, $response['data']['brokerage']);
        $this->assertEquals($loan->actual_broker_fee, $response['data']['origination-fee']);
        $this->assertEquals($loan->actual_bank_fees, $response['data']['lender-fees']);
        $this->assertEquals('Fixed', $response['data']['rate-type']);
        $this->assertEquals($loan->actual_base_rate, $response['data']['base-rate']);
        $this->assertEquals($loan->actual_customer_rate, $response['data']['writing-rate']);
        $this->assertEquals($loan->actual_balloon, $response['data']['balloon-amount']);
        $this->assertEquals('In Arrears', $response['data']['repayment-terms']);
        $this->assertEquals('Principal and Interest', $response['data']['repayment-type']);
        $this->assertIsArray($response['data']['purchases']);
        $this->assertCount(1, $response['data']['purchases']);
        $this->assertEquals('2022 BMW M5 Competition', $response['data']['purchases'][0]['description']);
        $this->assertEquals(150000, $response['data']['purchases'][0]['price']);
        $this->assertNull($response['data']['purchases'][0]['deposit']);
        $this->assertEquals($purchase->trade_in_amount, $response['data']['purchases'][0]['trade-in-amount']);
        $this->assertEquals(100000, $response['data']['purchases'][0]['payout']);
        $this->assertEquals($purchase->required_loan_amount, $response['data']['purchases'][0]['required-loan-amount']);
        $this->assertEquals($application->calculation->app_loan_type, $response['data']['loan-type']);
        $this->assertEquals($application->calculation->application_type, $response['data']['application-type']);
        $this->assertEquals('2023-01-01', $response['data']['submitted-date']);
    }

    #[Test]
    public function it_needs_authentication(): void
    {
        $application = Application::factory()->owned()->create();

        $this
            ->getJson(route('mycrm.application', $application))
            ->assertUnauthorized();
    }

    #[Test]
    public function it_needs_permissions_to_read_application(): void
    {
        $application = Application::factory()->owned()->withLoan()->create();

        Passport::actingAs($this->resolveActor('user'));

        $this
            ->getJson(route('mycrm.application', $application))
            ->assertForbidden();
    }

    #[Test]
    public function it_needs_permissions_to_update_application(): void
    {
        $application = Application::factory()->owned()->withLoan()->create();

        Passport::actingAs($this->resolveActor('user'));

        $this
            ->putJson(route('mycrm.application.update', $application))
            ->assertForbidden();
    }

    #[Test]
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

    #[Test]
    public function it_errors_when_no_loan(): void
    {
        $application = Application::factory()->owned()->create();

        Passport::actingAs($this->resolveActor('admin'));

        $this
            ->getJson(route('mycrm.application', $application))
            ->assertJsonValidationErrors('application');
    }

    #[Test]
    public function it_doesnt_error_with_no_purchase(): void
    {
        /** @var Application $application */
        $application = Application::factory()->owned()->create();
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

    #[Test]
    public function it_doesnt_error_with_no_lender(): void
    {
        /** @var Application $application */
        $application = Application::factory()->owned()->create();

        Loan::factory()
            ->consumerIndividual()
            ->withApplication($application)
            ->create();

        Passport::actingAs($this->resolveActor('admin'));

        $this
            ->getJson(route('mycrm.application', $application))
            ->assertStatus(200);
    }

    #[Test]
    public function it_doesnt_error_with_no_repayment_information(): void
    {
        /** @var Application $application */
        $application = Application::factory()->owned()->create();

        Loan::factory()
            ->consumerIndividual()
            ->withApplication($application)
            ->create(['actual_monthly_payments' => null, 'actual_payment_frequency' => null]);

        Passport::actingAs($this->resolveActor('admin'));

        $this
            ->getJson(route('mycrm.application', $application))
            ->assertStatus(200);
    }

    #[Test]
    public function it_doesnt_resolve_parent_kind_if_motor_vehicle(): void
    {
        Passport::actingAs($this->resolveActor('admin'));

        $user = User::factory()->create();

        $application = Application::factory()->owned()->create([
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

    #[Test]
    public function it_uses_parent_kind_for_not_motor_vehicle(): void
    {
        $this->withoutExceptionHandling();

        Passport::actingAs($this->resolveActor('admin'));

        $user = User::factory()->create();

        $application = Application::factory()->owned()->create([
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

    #[Test]
    public function it_returns_json_schema(): void
    {
        Passport::actingAs($this->resolveActor('admin'));

        $this
            ->getJson(
                route('mycrm.application.schema'),
                ['Accept' => 'application/schema+json']
            )
            ->tap(fn ($r) => $this->assertSame(
                json_encode(Storage::disk('schemas')->json('mycrm/application.json')),
                $r->content()
            ))
            ->assertOk();
    }

    #[Test]
    public function it_doesnt_return_schema_on_index_without_content_type(): void
    {
        Passport::actingAs($this->resolveActor('admin'));
        $this->getJson(route('mycrm.application.schema'))->assertNotFound();
    }

    #[Test]
    public function it_updates_an_application(): void
    {
        Passport::actingAs($this->resolveActor('admin'));

        $user = User::factory()->create();

        $application = Application::factory()->owned()->withLoan()->create([
            'credit_officer_name' => $user->name,
            'credit_officer_user_id' => $user->id,
            'source_external_reference' => 'Lixi-edcf2e5b-9ddd-4d59-bd90-23413ce82f34 (LoanScenario-4726320-)',
            'settlement_date' => null,
        ]);

        Loan::factory()
            ->consumerIndividual()
            ->withApplication($application)
            ->create([
                'actual_lender_quote_algorithm_slug' => 'api-personal-now-finance',
            ]);

        $purchase = Purchase::factory()
            ->motorVehicle()
            ->withApplication($application)
            ->create([
                'kind_id' => '9-38',
            ]);

        $this->putJson(route('mycrm.application.update', $application), [
            'data' => [
                'submitted-date' => '2022-01-01',
                'approval-date' => '2022-01-01',
                'settlement-date' => '2022-01-01',
                'status' => 'Closed - Lost',
                'closed-reason' => MyCRM\ClosedReason::LostToCash->value,
                'purchases' => [[
                    'id' => $purchase->id,
                    'description' => 'test',
                    'price' => 100_000,
                    'required-loan-amount' => 100_000,
                ]],
            ],
        ])->assertOk();

        $application->refresh();

        $this->assertSame('2022-01-01', $application->approval_date->format('Y-m-d'));
        $this->assertNull($application->settlement_date);
        $this->assertSame('2022-01-01', $application->loan->estimated_settlement->format('Y-m-d'));
        $this->assertSame('2022-01-01', $application->submitted_to_lender_date->format('Y-m-d'));
        $this->assertSame(Nodifi\ClosedReason::LostToCash, $application->closed_reason);
        $this->assertCount(1, $application->purchases);
        $this->assertSame('test', $application->purchases[0]->description);
        $this->assertSame(100_000.00, $application->purchases[0]->purchase_price);
    }

    #[Test]
    public function it_adds_a_purchase_if_no_id_specified(): void
    {
        Passport::actingAs($this->resolveActor('admin'));

        $user = User::factory()->create();

        $application = Application::factory()->owned()->create([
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

        $response = $this->putJson(route('mycrm.application.update', $application), [
            'data' => [
                'purchases' => [[
                    'description' => 'test',
                    'security-type' => 'Motor Vehicle',
                    'price' => 100_000,
                ]],
            ],
        ]);

        $response->assertOk();

        $application->refresh();

        $this->assertCount(2, $application->purchases);
        $this->assertEquals('9-2', $application->purchases[1]->kind_id);
        $this->assertEquals(100000, $application->purchases[1]->purchase_price);
        $this->assertEquals('test', $application->purchases[1]->description);
    }

    #[Test]
    public function it_updates_the_lender_by_slug(): void
    {
        Passport::actingAs($this->resolveActor('admin'));

        $user = User::factory()->create();

        $application = Application::factory()->owned()->create([
            'credit_officer_name' => $user->name,
            'credit_officer_user_id' => $user->id,
            'source_external_reference' => 'Lixi-edcf2e5b-9ddd-4d59-bd90-23413ce82f34 (LoanScenario-4726320-)',
        ]);

        Loan::factory()
            ->consumerIndividual()
            ->withApplication($application)
            ->create();

        $response = $this->putJson(route('mycrm.application.update', $application), [
            'data' => [
                'lender' => 'first-mac',
            ],
        ]);

        $response->assertOk();

        $application->refresh();

        $this->assertEquals('first-mac', $application->loan->actualLender->slug);
        $this->assertEquals('first-mac', $response->json('data.lender'));
    }

    #[Test]
    public function it_allows_unsetting_application_fields(): void
    {
        Passport::actingAs($this->resolveActor('user'));

        $application = Application::factory()
            ->has(Loan::factory()->consumerIndividual())
            ->create([
                'approval_date' => '2025-03-25',
                'settlement_date' => '2025-03-26',
                'submitted_to_lender_date' => '2025-03-24',
                'closed_reason' => Nodifi\ClosedReason::LostToCash,
            ]);

        $this->putJson(route('mycrm.application.update', $application), [
            'data' => [
                'approval-date' => null,
                'settlement-date' => null,
                'submitted-date' => null,
                'closed-reason' => null,
            ],
        ])->assertOk();

        $application->refresh();

        $this->assertNull($application->approval_date);
        $this->assertNull($application->settlement_date);
        $this->assertNull($application->submitted_to_lender_date);
        $this->assertNull($application->closed_reason);
    }

    #[Test]
    public function it_allows_unsetting_loan_fields(): void
    {
        Passport::actingAs($this->resolveActor('user'));

        $application = Application::factory()
            ->has(Loan::factory([
                'actual_lender_id' => Lender::factory()->create()->id,
                'actual_lender_reference' => 'chaching!',
            ])->consumerIndividual())
            ->create();

        $this->putJson(route('mycrm.application.update', $application), [
            'data' => [
                'lender' => null,
                'lender-reference' => null,
                'purpose' => 'testing',
            ],
        ])->assertOk();

        $application->refresh();

        $this->assertNull($application->loan->actual_lender_id);
        $this->assertNull($application->loan->actual_lender_reference);
    }

    #[Test]
    public function it_does_not_allow_unsetting_application_status(): void
    {
        Passport::actingAs($this->resolveActor('user'));

        $application = Model::withoutEvents(fn () => Application::factory()
            ->has(Loan::factory()->consumerIndividual())
            ->create([
                'status' => ApplicationStatus::review()->value,
            ]));

        $this->putJson(route('mycrm.application.update', $application), [
            'data' => [
                'status' => null,
            ],
        ])->assertJsonValidationErrors('data');

        $application->refresh();

        $this->assertEquals(ApplicationStatus::review()->value, $application->status);
    }

    #[Test]
    public function it_allows_an_owner_to_be_updated(): void
    {
        Passport::actingAs($this->resolveActor('admin'));

        $user = User::factory()->create();

        $application = Model::withoutEvents(fn () => Application::factory()
            ->has(Loan::factory()->consumerIndividual())
            ->create([
                'status' => ApplicationStatus::review()->value,
            ]));

        $this->putJson(route('mycrm.application.update', $application), [
            'data' => [
                'owner-user-id' => $user->id,
            ],
        ])->assertOk();

        $application->refresh();

        $this->assertEquals($application->owner_user_id, $user->id);
    }

    #[Test]
    public function it_does_not_allow_an_owner_to_be_set_to_null(): void
    {
        Passport::actingAs($this->resolveActor('admin'));

        $user = User::factory()->create();

        $application = Model::withoutEvents(fn () => Application::factory()
            ->owned()
            ->has(Loan::factory()->consumerIndividual())
            ->create([
                'status' => ApplicationStatus::review()->value,
            ]));

        $existingOwner = $application->owner_user_id;

        $this->putJson(route('mycrm.application.update', $application), [
            'data' => [
                'owner-user-id' => null,
            ],
        ])->assertOk();

        $application->refresh();

        $this->assertEquals($application->owner_user_id, $existingOwner);
    }

    #[Test]
    public function it_does_not_allow_owner_to_be_set_to_empty_string(): void
    {
        Passport::actingAs($this->resolveActor('admin'));

        $user = User::factory()->create();

        $application = Model::withoutEvents(fn () => Application::factory()
            ->owned()
            ->has(Loan::factory()->consumerIndividual())
            ->create([
                'status' => ApplicationStatus::review()->value,
            ]));

        $existingOwner = $application->owner_user_id;

        $this->putJson(route('mycrm.application.update', $application), [
            'data' => [
                'owner-user-id' => '',
            ],
        ])->assertOk();

        $application->refresh();

        $this->assertEquals($application->owner_user_id, $existingOwner);
    }

    #[Test]
    public function it_does_not_allow_owner_to_a_user_that_does_not_exist(): void
    {
        Passport::actingAs($this->resolveActor('admin'));

        $application = Model::withoutEvents(fn () => Application::factory()
            ->owned()
            ->has(Loan::factory()->consumerIndividual())
            ->create([
                'status' => ApplicationStatus::review()->value,
            ]));

        $this->putJson(route('mycrm.application.update', $application), [
            'data' => [
                'owner-user-id' => '902384902384',
            ],
        ])->assertJsonValidationErrorFor('data.owner-user-id');
    }

    #[Test]
    public function it_maps_new_status_back_to_draft(): void
    {
        Passport::actingAs($this->resolveActor('admin'));

        $application = Model::withoutEvents(fn () => Application::factory()
            ->owned()
            ->has(Loan::factory()->consumerIndividual())
            ->create([
                'status' => ApplicationStatus::new(),
            ]));

        $response = $this
            ->getJson(route('mycrm.application', [$application->id]))
            ->assertSuccessful();

        $this->assertEquals('Draft', $response->json('data.status'));
    }

    #[Test]
    public function it_maps_structured_payments_to_monthly(): void
    {
        Passport::actingAs($this->resolveActor('admin'));

        $application = Application::factory()->owned($this->resolveActor('admin'))->create();

        Loan::factory()
            ->consumerIndividual()
            ->withApplication($application)
            ->create(['actual_payment_frequency' => Frequency::structured()->value]);

        $response = $this
            ->getJson(route('mycrm.application', [$application->id]))
            ->assertSuccessful();

        $this->assertEquals('Monthly', $response->json('data.repayment-frequency'));
    }

    #[Test]
    public function it_maps_nodifi_closed_reasons_to_mycrm_reasons(): void
    {
        Passport::actingAs($this->resolveActor('admin'));

        $application = Application::factory()
            ->owned($this->resolveActor('admin'))
            ->has(Loan::factory()->consumerIndividual())
            ->create([
                // The backing values of these variants are different
                'closed_reason' => Nodifi\ClosedReason::LoanAmountPurpose,
            ]);

        $response = $this
            ->getJson(route('mycrm.application', [$application->id]))
            ->assertSuccessful();

        $this->assertEquals(MyCRM\ClosedReason::LoanAmountPurpose->value, $response->json('data.closed-reason'));
    }

    #[Test]
    public function it_maps_returns_null_if_unable_to_map_closed_reason(): void
    {
        Passport::actingAs($this->resolveActor('admin'));

        $application = Application::factory()
            ->owned($this->resolveActor('admin'))
            ->has(Loan::factory()->consumerIndividual())
            ->create([
                // MyCRM does not have this closed reason
                'closed_reason' => Nodifi\ClosedReason::Settled,
            ]);

        $response = $this
            ->getJson(route('mycrm.application', [$application->id]))
            ->assertSuccessful();

        $this->assertNull($response->json('data.closed-reason'));
    }

    #[Test]
    public function it_will_update_settlement_date_if_closed_won(): void
    {
        Passport::actingAs($this->resolveActor('admin'));

        $user = User::factory()->create();

        $application = Application::factory()->owned()->withLoan()->create([
            'settlement_date' => null,
        ]);

        Loan::factory()
            ->consumerIndividual()
            ->withApplication($application)
            ->create([
                'actual_lender_quote_algorithm_slug' => 'api-personal-now-finance',
            ]);

        $purchase = Purchase::factory()
            ->motorVehicle()
            ->withApplication($application)
            ->create([
                'kind_id' => '9-38',
            ]);

        $this->putJson(route('mycrm.application.update', $application), [
            'data' => [
                'submitted-date' => '2022-01-01',
                'approval-date' => '2022-01-01',
                'settlement-date' => '2022-01-01',
                'status' => 'Closed - Won',
                'purchases' => [[
                    'id' => $purchase->id,
                    'description' => 'test',
                    'price' => 100_000,
                    'required-loan-amount' => 100_000,
                ]],
            ],
        ])->assertOk();

        $this->assertSame('2022-01-01', $application->fresh()->settlement_date->format('Y-m-d'));
        $this->assertNull($application->loan->estimated_settlement);
    }

    #[Test]
    public function it_can_set_other_lender(): void
    {
        Passport::actingAs($actor = $this->resolveActor('admin'));

        $user = User::factory()->create();

        $application = Application::factory()->owned($actor)->withLoan([
            'actual_lender_id' => null,
            'other_lender_name' => null,
        ])->create();

        $this->putJson(route('mycrm.application.update', $application), [
            'data' => [
                'lender' => 'other',
                'lender-other' => 'the-bank-of-dad',
            ],
        ])->assertOk();

        $application->loan->fresh();

        $this->assertSame(Lender::where('slug', 'other')->value('id'), $application->loan->actual_lender_id);
        $this->assertSame('the-bank-of-dad', $application->loan->other_lender_name);
    }

    #[Test]
    public function it_can_set_panel_lender(): void
    {
        Passport::actingAs($actor = $this->resolveActor('admin'));

        $user = User::factory()->create();

        $application = Application::factory()->owned($actor)->withLoan([
            'actual_lender_id' => null,
            'other_lender_name' => null,
        ])->create();

        $this->putJson(route('mycrm.application.update', $application), [
            'data' => [
                'lender' => 'pepper',
                'lender-other' => 'the-bank-of-dad',
            ],
        ])->assertOk();

        $application->loan->fresh();

        $this->assertSame(Lender::where('slug', 'pepper')->value('id'), $application->loan->actual_lender_id);
        $this->assertNull($application->loan->other_lender_name);
    }

    #[Test]
    public function it_can_set_payment_terms(): void
    {
        Passport::actingAs($actor = $this->resolveActor('admin'));

        $user = User::factory()->create();

        $application = Application::factory()->owned($actor)->withLoan([
            'actual_payment_terms' => null,
            'actual_term_months' => null,
        ])->create();

        $this->putJson(route('mycrm.application.update', $application), [
            'data' => [
                'repayment-terms' => 'In Arrears',
                'loan-term' => 84,
            ],
        ])->assertOk();

        $application->loan->fresh();

        $this->assertSame('In Arrears', $application->loan->actual_payment_terms);
        $this->assertSame(84, $application->loan->actual_term_months);
    }
}
