<?php

namespace Tests\Feature\Controllers\CreditProposalDisclosures;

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
            ->consumerIndividual()
            ->owned()
            ->has(Models\Loan::factory()->pepper())
            ->has(Models\CreditProposalDisclosure::factory([
                'tmd_client_fit' => null,
                'tmd_client_recommendation_reason' => null,
                'tmd_client_recommendation_reason_other' => null,
                'referral_payment' => null,
                'referral_partner_name' => null,
                'referral_fee_estimate' => null,
                'lender_name' => null,
            ])->current())
            ->create();
        $application->owner->update([
            'username' => 'LMAF.070572',
        ]);

        Passport::actingAs($this->resolveActor('admin'));

        $this
            ->postJson(route('applications.credit-proposal-disclosures.generate', [
                $application,
            ]))
            ->assertOk();

        $this->assertDatabaseHas(Models\CreditProposalDisclosure::class, [
            'application_id' => $application->id,
            'status' => CreditProposalDisclosureStatus::Current->name,
        ]);

        $this->assertDatabaseCount(Models\CreditProposalDisclosure::class, 1);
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
            ->consumerIndividual()
            ->owned()
            ->has(Models\CreditProposalDisclosure::factory()->current())
            ->has(Models\Loan::factory()->pepper())
            ->create();
        $application->owner->update([
            'username' => 'LMAF.070572',
        ]);

        Passport::actingAs($this->resolveActor($user));

        $this
            ->postJson(route('applications.credit-proposal-disclosures.generate', [
                $application,
            ]))
            ->assertStatus($expected);
    }

    /** @test */
    public function it_allows_group_app_manager_with_access()
    {
        Queue::fake();

        Passport::actingAs($actor = $this->resolveActor('group_app_manager'));

        /** @var \App\Models\Application\Application */
        $application = Models\Application::factory()
            ->consumerIndividual()
            ->owned()
            ->has(Models\CreditProposalDisclosure::factory()->current())
            ->has(Models\Loan::factory()->pepper())
            ->create([
                'group_id' => $actor->groups->first()->id,
            ]);
        $application->owner->update([
            'username' => 'LMAF.070572',
        ]);

        $this
            ->postJson(route('applications.credit-proposal-disclosures.generate', [
                $application,
            ]))
            ->assertOk();

        $this->assertDatabaseCount(Models\CreditProposalDisclosure::class, 1);
    }

    /** @test */
    public function it_disallows_regular_group_user()
    {
        Passport::actingAs($actor = $this->resolveActor('user'));

        /** @var \App\Models\Application\Application */
        $application = Models\Application::factory()
            ->owned()
            ->has(Models\CreditProposalDisclosure::factory()->current())
            ->has(Models\Loan::factory()->pepper())
            ->create([
                'group_id' => $actor->groups->first()->id,
            ]);
        $application->owner->update([
            'username' => 'LMAF.070572',
        ]);

        $this
            ->postJson(route('applications.credit-proposal-disclosures.generate', [
                $application,
            ]))
            ->assertForbidden();
    }

    /** @test */
    public function it_allows_application_owner_to_update_credit_proposal_disclosure()
    {
        Queue::fake();

        Passport::actingAs($actor = $this->resolveActor('user'));

        /** @var \App\Models\Application\Application */
        $application = Models\Application::factory()
            ->consumerIndividual()
            ->owned()
            ->has(Models\CreditProposalDisclosure::factory()->current())
            ->has(Models\Loan::factory()->pepper())
            ->create([
                'owner_user_id' => $actor->id,
            ]);
        $application->owner->update([
            'username' => 'LMAF.070572',
        ]);

        $this
            ->postJson(route('applications.credit-proposal-disclosures.generate', [
                $application,
            ]))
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
            ->consumerIndividual()
            ->has(Models\CreditProposalDisclosure::factory()->current())
            ->has(Models\Loan::factory()->pepper())
            ->owned()
            ->create();
        $application->users()->attach($actor);
        $application->owner->update([
            'username' => 'LMAF.070572',
        ]);

        $this
            ->postJson(route('applications.credit-proposal-disclosures.generate', [
                $application,
            ]))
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
            ]))
            ->assertForbidden();
    }

    /** @test */
    public function it_does_not_duplicate_a_current_credit_disclosure()
    {
        Queue::fake();

        /** @var \App\Models\Application\Application */
        $application = Models\Application::factory()
            ->consumerIndividual()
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
        $application->owner->update([
            'username' => 'LMAF.070572',
        ]);

        Passport::actingAs($application->owner);

        $this
            ->postJson(route('applications.credit-proposal-disclosures.generate', [
                $application,
            ]))
            ->assertOk();

        $this->assertDatabaseCount(Models\CreditProposalDisclosure::class, 1);
    }

    public static function permissionProvider(): array
    {
        return [
            'Admin' => ['admin', Response::HTTP_OK],
            'Tenant App Manager' => ['tenant_app_manager', Response::HTTP_OK],
            'Group App Manager' => ['group_app_manager', Response::HTTP_FORBIDDEN],
            'User' => ['user', Response::HTTP_FORBIDDEN],
        ];
    }

    public static function creditProposalDisclosureChangeProvider(): array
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
