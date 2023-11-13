<?php

namespace Tests\Feature\Controllers\CreditProposalDisclosures;

use App\Documents\DataTransferObjects\Loan;
use App\Documents\Jobs\CreateCreditProposalDisclosure;
use App\Enums\CreditProposalDisclosureStatus;
use App\Models\Application as Models;
use App\Models\Application\CreditProposalDisclosure;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Queue;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

/**
 * @group DocumentGeneration
 * @group DocumentGeneration-CreditProposalDisclosure
 */
class UpdateCreditProposalDisclosureTest extends TenantedTestCase
{
    /** @test */
    public function it_can_generate_a_credit_proposal_disclosure_for_a_person()
    {
        Queue::fake();

        $application = Models\Application::factory()
            ->has(Models\Loan::factory()->pepper())
            ->has(Models\CreditProposalDisclosure::factory([
                'tmd_client_fit' => null,
                'tmd_client_recommendation_reason' => null,
                'tmd_client_recommendation_reason_other' => null,
                'referral_payment' => null,
                'referral_partner_name' => null,
                'referral_fee_estimate' => null,
            ])->current())
            ->create();
        $loan = Loan::fromLoan($application->loan);

        Passport::actingAs($this->resolveActor('admin'));

        $this
            ->postJson(route('applications.credit-proposal-disclosures.generate', [
                $application,
            ]), $changes = [
                'tmd_client_fit' => true,
                'tmd_client_recommendation_reason' => 'Other',
                'tmd_client_recommendation_reason_other' => 'because this is a test',
                'referral_payment' => true,
                'referral_partner_name' => 'tester',
                'referral_fee_estimate' => 123.45,
            ])
            ->assertOk();

        $this->assertDatabaseHas(Models\CreditProposalDisclosure::class, array_merge([
            'application_id' => $application->id,
            'status' => CreditProposalDisclosureStatus::Current->name,
        ], $changes));

        $this->assertDatabaseCount(Models\CreditProposalDisclosure::class, 1);

        Queue::assertPushed(fn (CreateCreditProposalDisclosure $job) => $job->application->is($application));
    }

    /**
     * @test
     *
     * @dataProvider permissionProvider
     */
    public function it_ensures_user_has_access_to_generate_disclosure(string $user, int $expected)
    {
        Queue::fake();

        /** @var \App\Models\Application\Application */
        $application = Models\Application::factory()
            ->has(Models\CreditProposalDisclosure::factory()->current())
            ->has(Models\Loan::factory()->pepper())
            ->create();

        Passport::actingAs($this->resolveActor($user));

        $this
            ->postJson(route('applications.credit-proposal-disclosures.generate', [
                $application,
            ]), [
                'tmd_client_fit' => true,
                'tmd_client_recommendation_reason' => 'Other',
                'tmd_client_recommendation_reason_other' => 'because this is a test',
                'referral_payment' => true,
                'referral_partner_name' => 'tester',
                'referral_fee_estimate' => 123.45,
            ])
            ->assertStatus($expected);
    }

    /** @test */
    public function it_allows_group_app_manager_with_access()
    {
        Queue::fake();

        Passport::actingAs($actor = $this->resolveActor('group_app_manager'));

        /** @var \App\Models\Application\Application */
        $application = Models\Application::factory()
            ->has(Models\CreditProposalDisclosure::factory()->current())
            ->has(Models\Loan::factory()->pepper())
            ->create([
                'group_id' => $actor->groups->first()->id,
            ]);

        $this
            ->postJson(route('applications.credit-proposal-disclosures.generate', [
                $application,
            ]), [
                'tmd_client_fit' => true,
                'tmd_client_recommendation_reason' => 'Other',
                'tmd_client_recommendation_reason_other' => 'because this is a test',
                'referral_payment' => true,
                'referral_partner_name' => 'tester',
                'referral_fee_estimate' => 123.45,
            ])
            ->assertOk();

        $this->assertDatabaseCount(Models\CreditProposalDisclosure::class, 1);
    }

    /** @test */
    public function it_disallows_regular_group_user()
    {
        Passport::actingAs($actor = $this->resolveActor('user'));

        /** @var \App\Models\Application\Application */
        $application = Models\Application::factory()
            ->has(Models\CreditProposalDisclosure::factory()->current())
            ->has(Models\Loan::factory()->pepper())
            ->create([
                'group_id' => $actor->groups->first()->id,
            ]);

        $this
            ->postJson(route('applications.credit-proposal-disclosures.generate', [
                $application,
            ]), [
                'tmd_client_fit' => true,
                'tmd_client_recommendation_reason' => 'Other',
                'tmd_client_recommendation_reason_other' => 'because this is a test',
                'referral_payment' => true,
                'referral_partner_name' => 'tester',
                'referral_fee_estimate' => 123.45,
            ])
            ->assertForbidden();
    }

    /** @test */
    public function it_allows_application_owner_to_update_credit_proposal_disclosure()
    {
        Queue::fake();

        Passport::actingAs($actor = $this->resolveActor('user'));

        /** @var \App\Models\Application\Application */
        $application = Models\Application::factory()
            ->has(Models\CreditProposalDisclosure::factory()->current())
            ->has(Models\Loan::factory()->pepper())
            ->create([
                'owner_user_id' => $actor->id,
            ]);

        $this
            ->postJson(route('applications.credit-proposal-disclosures.generate', [
                $application,
            ]), [
                'tmd_client_fit' => true,
                'tmd_client_recommendation_reason' => 'Other',
                'tmd_client_recommendation_reason_other' => 'because this is a test',
                'referral_payment' => true,
                'referral_partner_name' => 'tester',
                'referral_fee_estimate' => 123.45,
            ])
            ->assertOk();

        $this->assertDatabaseCount(Models\CreditProposalDisclosure::class, 1);
    }

    /** @test */
    public function it_allows_application_user_to_update_credit_proposal_disclosure()
    {
        Queue::fake();

        Passport::actingAs($actor = $this->resolveActor('user'));

        /** @var \App\Models\Application\Application */
        $application = Models\Application::factory()
            ->has(Models\CreditProposalDisclosure::factory()->current())
            ->has(Models\Loan::factory()->pepper())
            ->owned()
            ->create();
        $application->users()->attach($actor);

        $this
            ->postJson(route('applications.credit-proposal-disclosures.generate', [
                $application,
            ]), [
                'tmd_client_fit' => true,
                'tmd_client_recommendation_reason' => 'Other',
                'tmd_client_recommendation_reason_other' => 'because this is a test',
                'referral_payment' => true,
                'referral_partner_name' => 'tester',
                'referral_fee_estimate' => 123.45,
            ])
            ->assertOk();

        $this->assertDatabaseCount(Models\CreditProposalDisclosure::class, 1);
    }

    /** @test */
    public function a_user_cannot_update_credit_proposal_disclosure_for_another_application()
    {
        Passport::actingAs($this->resolveActor('user'));

        /** @var \App\Models\Application\Application */
        $application = Models\Application::factory()
            ->has(Models\CreditProposalDisclosure::factory())
            ->has(Models\Loan::factory()->pepper())
            ->owned()
            ->create();

        $this
            ->postJson(route('applications.credit-proposal-disclosures.generate', [
                $application,
            ]), [
                'client_lender_preference' => 'Testing',
                'why_this_lender' => 'Why not?',
                'looking_for' => 'money to buy a thing',
                'priorities' => 'first, second, and third',
                'needs_objectives' => 'i cannot tell you',
                'other_priorities' => 'i cannot tell you',
                'client_additional_payments' => 'no thanks',
                'client_settlement' => 'asap',
            ])
            ->assertForbidden();
    }

    /** @test */
    public function it_does_not_duplicate_a_current_credit_disclosure()
    {
        Queue::fake();

        /** @var \App\Models\Application\Application */
        $application = Models\Application::factory()
            ->has(Models\CreditProposalDisclosure::factory([
                'tmd_client_fit' => null,
                'tmd_client_recommendation_reason' => null,
                'tmd_client_recommendation_reason_other' => null,
                'referral_payment' => null,
                'referral_partner_name' => null,
                'referral_fee_estimate' => null,
            ])->current())
            ->has(Models\Loan::factory()->pepper())
            ->owned()
            ->create();

        Passport::actingAs($application->owner);

        $this
            ->postJson(route('applications.credit-proposal-disclosures.generate', [
                $application,
            ]), [
                'tmd_client_fit' => true,
                'tmd_client_recommendation_reason' => 'Other',
                'tmd_client_recommendation_reason_other' => 'because this is a test',
                'referral_payment' => true,
                'referral_partner_name' => 'tester',
                'referral_fee_estimate' => 123.45,
            ])
            ->tap(fn ($r) => ray($r->json()))
            ->assertOk();

        $this->assertDatabaseCount(Models\CreditProposalDisclosure::class, 1);
    }

    public function permissionProvider(): array
    {
        return [
            'Admin' => ['admin', Response::HTTP_OK],
            'Tenant App Manager' => ['tenant_app_manager', Response::HTTP_OK],
            'Group App Manager' => ['group_app_manager', Response::HTTP_FORBIDDEN],
            'User' => ['user', Response::HTTP_FORBIDDEN],
        ];
    }

    public function creditProposalDisclosureChangeProvider(): array
    {
        return [
            'Client lender preference' => [['client_lender_preference' => 'some other preference']],
            'Why this lender' => [['why_this_lender' => 'they seem nice']],
            'Looking for' => [['looking_for' => 'a good loan']],
            'Priorities' => [['priorities' => 'low repayments']],
            'Needs objectives' => [['needs_objectives' => 'none at all']],
            'Other priorities' => [['other_priorities' => 'none at all']],
            'Client additional payments' => [['client_additional_payments' => 'no thanks']],
            'Client settlement' => [['client_settlement' => 'whenever practical']],
        ];
    }
}
