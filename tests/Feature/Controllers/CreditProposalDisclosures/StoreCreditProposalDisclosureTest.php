<?php

namespace Tests\Feature\Controllers\CreditProposalDisclosures;

use App\Documents\DataTransferObjects\Loan;
use App\Documents\Jobs\CreatePrivacyAndCreditGuide;
use App\Enums\CreditProposalDisclosureStatus;
use App\Enums\LenderSlug;
use App\Models\Application as Models;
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
    public function it_can_create_a_privacy_disclosure_for_a_person()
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

        //Queue::assertPushed(fn (CreatePrivacyAndCreditGuide $job) => $job->application->is($application->application));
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
    }

    /** @test */
    public function it_allows_application_owner_to_create_privacy_disclosure()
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
    }

    /** @test */
    public function it_allows_application_user_to_create_privacy_disclosure()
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
    }

    /** @test */
    public function a_user_cannot_create_privacy_disclosure_for_another_application()
    {
        Queue::fake();

        Passport::actingAs($this->resolveActor('user'));

        /** @var \App\Models\Application\Application */
        $application = Models\Application::factory()->has(Models\Loan::factory())->owned()->create();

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
}
