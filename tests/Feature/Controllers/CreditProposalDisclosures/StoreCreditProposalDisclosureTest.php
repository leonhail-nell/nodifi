<?php

namespace Tests\Feature\Controllers\CreditProposalDisclosures;

use App\Documents\DataTransferObjects\Loan;
use App\Documents\Jobs\CreateCreditProposalDisclosure;
use App\Enums\CreditProposalDisclosureStatus;
use App\Enums\LenderSlug;
use App\Models\Application as Models;
use App\Models\Application\CreditProposalDisclosure;
use App\Models\Application\Lender;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Queue;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

/**
 * @group DocumentGeneration
 * @group DocumentGeneration-CreditProposalDisclosure
 */
class StoreCreditProposalDisclosureTest extends TenantedTestCase
{
    /** @test */
    public function it_can_create_a_credit_proposal_disclosure_for_a_person()
    {
        Queue::fake();

        $application = Models\Application::factory()
            ->has(Models\Loan::factory())
            ->create();
        $loan = Loan::fromLoan($application->loan);

        Passport::actingAs($this->resolveActor('admin'));

        $this
            ->postJson(route('applications.credit-proposal-disclosures.store', [
                $application,
            ]), [
                'lender_id' => $lender = Lender::where('slug', LenderSlug::Pepper)->value('id'),
                'tmd_client_fit' => true,
                'referral_payment' => true,
                'referral_partner_name' => "Sam's Loans",
                'referral_fee_estimate' => 350.00,
            ])
            ->assertCreated();

        $this->assertDatabaseHas(Models\CreditProposalDisclosure::class, [
            'application_id' => $application->id,
            'lender_id' => $lender,
            'status' => CreditProposalDisclosureStatus::Current->name,
            'fingerprint' => $loan->fingerprint(),
            'tmd_client_fit' => true,
            'tmd_client_recommendation_reason' => null,
            'referral_payment' => true,
            'referral_partner_name' => "Sam's Loans",
            'referral_fee_estimate' => 350.00,
        ]);

        $this->assertDatabaseCount(Models\CreditProposalDisclosure::class, 1);

        Queue::assertPushed(fn (CreateCreditProposalDisclosure $job) => $job->application->is($application));
    }

    /**
     * @test
     *
     * @dataProvider permissionProvider
     */
    public function it_ensures_user_has_access_to_create_disclosure(string $user, int $expected)
    {
        Queue::fake();

        /** @var \App\Models\Application\Application */
        $application = Models\Application::factory()->has(Models\Loan::factory())->create();

        Passport::actingAs($this->resolveActor($user));

        $this
            ->postJson(route('applications.credit-proposal-disclosures.store', [
                $application,
            ]), [
                'lender_id' => Lender::where('slug', LenderSlug::Pepper)->value('id'),
                'tmd_client_fit' => true,
                'referral_payment' => true,
                'referral_partner_name' => "Sam's Loans",
                'referral_fee_estimate' => 350.00,
            ])
            ->assertStatus($expected);

        match (true) {
            $expected >= 200 && $expected < 300 => Queue::assertPushed(CreateCreditProposalDisclosure::class),
            default => Queue::assertNotPushed(CreateCreditProposalDisclosure::class)
        };
    }

    /** @test */
    public function it_allows_group_app_manager_with_access()
    {
        Queue::fake();

        Passport::actingAs($actor = $this->resolveActor('group_app_manager'));

        /** @var \App\Models\Application\Application */
        $application = Models\Application::factory()->has(Models\Loan::factory())->create([
            'group_id' => $actor->groups->first()->id,
        ]);

        $this
            ->postJson(route('applications.credit-proposal-disclosures.store', [
                $application,
            ]), [
                'lender_id' => Lender::where('slug', LenderSlug::Pepper)->value('id'),
                'tmd_client_fit' => true,
                'referral_payment' => true,
                'referral_partner_name' => "Sam's Loans",
                'referral_fee_estimate' => 350.00,
            ])
            ->assertCreated();

        $this->assertDatabaseCount(Models\CreditProposalDisclosure::class, 1);

        Queue::assertPushed(fn (CreateCreditProposalDisclosure $job) => $job->application->is($application));
    }

    /** @test */
    public function it_disallows_regular_group_user()
    {
        Queue::fake();

        Passport::actingAs($actor = $this->resolveActor('user'));

        /** @var \App\Models\Application\Application */
        $application = Models\Application::factory()->has(Models\Loan::factory())->create([
            'group_id' => $actor->groups->first()->id,
        ]);

        $this
            ->postJson(route('applications.credit-proposal-disclosures.store', [
                $application,
            ]), [
                'lender_id' => Lender::where('slug', LenderSlug::Pepper)->value('id'),
                'tmd_client_fit' => true,
                'referral_payment' => true,
                'referral_partner_name' => "Sam's Loans",
                'referral_fee_estimate' => 350.00,
            ])
            ->assertForbidden();

        $this->assertDatabaseCount(Models\CreditProposalDisclosure::class, 0);

        Queue::assertNotPushed(CreateCreditProposalDisclosure::class);
    }

    /** @test */
    public function it_allows_application_owner_to_create_credit_proposal_disclosure()
    {
        Queue::fake();

        Passport::actingAs($actor = $this->resolveActor('user'));

        /** @var \App\Models\Application\Application */
        $application = Models\Application::factory()->has(Models\Loan::factory())->create([
            'owner_user_id' => $actor->id,
        ]);

        $this
            ->postJson(route('applications.credit-proposal-disclosures.store', [
                $application,
            ]), [
                'lender_id' => Lender::where('slug', LenderSlug::Pepper)->value('id'),
                'tmd_client_fit' => true,
                'referral_payment' => true,
                'referral_partner_name' => "Sam's Loans",
                'referral_fee_estimate' => 350.00,
            ])
            ->assertCreated();

        $this->assertDatabaseCount(Models\CreditProposalDisclosure::class, 1);

        Queue::assertPushed(fn (CreateCreditProposalDisclosure $job) => $job->application->is($application));
    }

    /** @test */
    public function it_allows_application_user_to_create_credit_proposal_disclosure()
    {
        Queue::fake();

        Passport::actingAs($actor = $this->resolveActor('user'));

        /** @var \App\Models\Application\Application */
        $application = Models\Application::factory()->has(Models\Loan::factory())->owned()->create();
        $application->users()->attach($actor);

        $this
            ->postJson(route('applications.credit-proposal-disclosures.store', [
                $application,
            ]), [
                'lender_id' => Lender::where('slug', LenderSlug::Pepper)->value('id'),
                'tmd_client_fit' => true,
                'referral_payment' => true,
                'referral_partner_name' => "Sam's Loans",
                'referral_fee_estimate' => 350.00,
            ])
            ->assertCreated();

        $this->assertDatabaseCount(Models\CreditProposalDisclosure::class, 1);

        Queue::assertPushed(fn (CreateCreditProposalDisclosure $job) => $job->application->is($application));
    }

    /** @test */
    public function a_user_cannot_create_credit_proposal_disclosure_for_another_application()
    {
        Queue::fake();

        Passport::actingAs($this->resolveActor('user'));

        /** @var \App\Models\Application\Application */
        $application = Models\Application::factory()->has(Models\Loan::factory())->owned()->create();

        $this
            ->postJson(route('applications.credit-proposal-disclosures.store', [
                $application,
            ]), [
                'lender_id' => Models\Lender::where('slug', LenderSlug::Pepper)->value('id'),
                'tmd_client_fit' => true,
                'referral_payment' => true,
                'referral_partner_name' => "Sam's Loans",
                'referral_fee_estimate' => 350.00,
            ])
            ->assertForbidden();

        $this->assertDatabaseCount(Models\CreditProposalDisclosure::class, 0);

        Queue::assertNotPushed(CreateCreditProposalDisclosure::class);
    }

    /** @test */
    public function it_does_not_duplicate_a_current_credit_disclosure()
    {
        Queue::fake();

        /** @var \App\Models\Application\Application */
        $application = Models\Application::factory()
            ->owned()
            ->has(Models\Loan::factory()->pepper())
            ->create();

        $application->creditProposalDisclosures()->save(
            Models\CreditProposalDisclosure::factory([
                'lender_id' => Models\Lender::where('slug', LenderSlug::Pepper)->value('id'),
                'fingerprint' => Loan::fromLoan($application->loan)->fingerprint(),
                'tmd_client_fit' => true,
                'tmd_client_recommendation_reason' => null,
                'referral_payment' => false,
                'referral_partner_name' => null,
                'referral_fee_estimate' => null,
            ])->current()->make()
        );

        Passport::actingAs($application->owner);

        $this
            ->postJson(route('applications.credit-proposal-disclosures.store', [
                $application,
            ]), [
                'tmd_client_fit' => true,
                'referral_payment' => false,
            ])
            ->assertOk();

        $this->assertDatabaseCount(Models\CreditProposalDisclosure::class, 1);

        Queue::assertNotPushed(CreateCreditProposalDisclosure::class);
    }

    /** @test */
    public function it_uses_lender_id_if_supplied()
    {
        Queue::fake();

        /** @var \App\Models\Application\Application */
        $application = Models\Application::factory()
            ->owned()
            ->has(Models\Loan::factory()->pepper())
            ->create();

        Passport::actingAs($application->owner);

        $this
            ->postJson(route('applications.credit-proposal-disclosures.store', [
                $application,
            ]), [
                'lender_id' => $lender = Models\Lender::where('slug', LenderSlug::Westpac)->value('id'),
                'tmd_client_fit' => true,
                'referral_payment' => false,
            ])
            ->assertCreated();

        $this->assertDatabaseHas(Models\CreditProposalDisclosure::class, [
            'lender_id' => $lender,
        ]);

        Queue::assertPushed(fn (CreateCreditProposalDisclosure $job) => $job->application->is($application));
    }

    /**
     * @test
     *
     * @dataProvider creditProposalDisclosureChangeProvider
     *
     * @param  array<string, mixed>  $changes
     */
    public function it_voids_existing_and_creates_new_credit_proposal_disclosure_if_details_change(array $changes)
    {
        Queue::fake();

        /** @var \App\Models\Application\Application */
        $application = Models\Application::factory()
            ->targetAssister()
            ->has(Models\Loan::factory()->pepper())
            ->has(CreditProposalDisclosure::factory([
                'tmd_client_fit' => false,
                'tmd_client_recommendation_reason' => 'Why not this loan? Why not this lender?',
                'referral_payment' => false,
                'referral_partner_name' => null,
                'referral_fee_estimate' => 0.00,
            ])->current())
            ->create();

        $disclosure = $application->creditProposalDisclosure;

        Passport::actingAs($this->resolveActor('admin'));

        $this
            ->postJson(
                route('applications.credit-proposal-disclosures.store', $application),
                $changed = array_merge($disclosure->only([
                    'tmd_client_fit',
                    'tmd_client_recommendation_reason',
                    'referral_payment',
                    'referral_partner_name',
                    'referral_fee_estimate',
                ]), $changes)
            )
            ->assertCreated();

        $this->assertDatabaseCount(Models\CreditProposalDisclosure::class, 2);

        $this->assertDatabaseHas(Models\CreditProposalDisclosure::class, [
            'status' => CreditProposalDisclosureStatus::Current->name,
            ...$changed,
        ]);

        $this->assertDatabaseHas(Models\CreditProposalDisclosure::class, [
            'id' => $disclosure->id,
            'status' => CreditProposalDisclosureStatus::Void->name,
        ]);

        Queue::assertPushed(fn (CreateCreditProposalDisclosure $job) => $job->application->is($application));
    }

    public function permissionProvider(): array
    {
        return [
            'Admin' => ['admin', Response::HTTP_CREATED],
            'Tenant App Manager' => ['tenant_app_manager', Response::HTTP_CREATED],
            'Group App Manager' => ['group_app_manager', Response::HTTP_FORBIDDEN],
            'User' => ['user', Response::HTTP_FORBIDDEN],
        ];
    }

    public function creditProposalDisclosureChangeProvider(): array
    {
        return [
            'Client fit' => [['tmd_client_fit' => false]],
            'Client recommendation reason' => [['tmd_client_recommendation_reason' => 'Why not this loan? Why not this lender?']],
            'Referral payment' => [['referral_payment' => false]],
            'Referral partner' => [['referral_partner_name' => null]],
            'Referral fee' => [['referral_fee_estimate' => 0.00]],
        ];
    }
}
