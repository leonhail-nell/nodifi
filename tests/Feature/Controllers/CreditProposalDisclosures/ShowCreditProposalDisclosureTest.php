<?php

namespace Tests\Feature\Controllers\CreditProposalDisclosures;

use App\Enums\CreditProposalDisclosureStatus;
use App\Enums\LenderSlug;
use App\Models\Application as Models;
use App\Models\Application\CreditProposalDisclosure;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Date;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

/**
 * @group DocumentGeneration
 * @group DocumentGeneration-CreditProposalDisclosure
 */
class ShowCreditProposalDisclosureTest extends TenantedTestCase
{
    /** @test */
    public function it_shows_the_current_credit_proposal_disclosure_for_a_person()
    {
        Date::setTestNow('2023-08-11 16:15:00');

        /** @var \App\Models\Application\Application */
        $application = Models\Application::factory()
            ->has(Models\CreditProposalDisclosure::factory([
                'lender_id' => Models\Lender::where('slug', LenderSlug::Pepper)->value('id'),
                'tmd_client_fit' => false,
                'tmd_client_recommendation_reason' => "This is a test of the computer's navigational systems.",
                'referral_payment' => true,
                'referral_partner_name' => "Sam's Loans",
                'referral_fee_estimate' => 125,
                'sent_at' => Date::now(),
            ])->current())
            ->create();

        Passport::actingAs($this->resolveActor('admin'));

        $this
            ->getJson(route('applications.credit-proposal-disclosures.show', $application))
            ->assertOk()
            ->tap(function (TestResponse $response) {
                $this->assertSame(CreditProposalDisclosureStatus::Current->name, $response->json('data.status'));
                $this->assertFalse($response->json('data.tmd_client_fit'));
                $this->assertSame("This is a test of the computer's navigational systems.", $response->json('data.tmd_client_recommendation_reason'));
                $this->assertArrayHasKey('referral', $response->json('data'));
                $this->assertSame("Sam's Loans", $response->json('data.referral.partner_name'));
                $this->assertSame('$125.00', $response->json('data.referral.fee_estimate'));
                $this->assertSame(Date::now()->toJSON(), $response->json('data.sent_at'));
            });
    }

    /** @test */
    public function it_ommits_referral_if_not_present()
    {
        /** @var \App\Models\Application\Application */
        $application = Models\Application::factory()
            ->has(Models\CreditProposalDisclosure::factory([
                'referral_payment' => false,
                'referral_partner_name' => "Sam's Loans",
                'referral_fee_estimate' => 125,
            ])->current())
            ->create();

        Passport::actingAs($this->resolveActor('admin'));

        $this
            ->getJson(route('applications.credit-proposal-disclosures.show', $application))
            ->assertOk()
            ->tap(function (TestResponse $response) {
                $this->assertArrayNotHasKey('referral', $response->json('data'));
            });
    }
    /** @test */
    public function it_returns_not_found_if_there_is_no_current_credit_proposal_disclosure()
    {
        /** @var \App\Models\Application\Application */
        $application = Models\Application::factory()
            ->has(Models\CreditProposalDisclosure::factory()->void())
            ->create();

        Passport::actingAs($this->resolveActor('admin'));

        $this
            ->getJson(route('applications.credit-proposal-disclosures.show', [
                $application,
            ]))
            ->assertNotFound();
    }

    /**
     * @test
     *
     * @dataProvider permissionProvider
     */
    public function it_ensures_user_has_access_to_application(string $user, int $expected)
    {
        /** @var \App\Models\Application\Application */
        $application = Models\Application::factory()
            ->has(Models\CreditProposalDisclosure::factory()->current())
            ->create();

        Passport::actingAs($this->resolveActor($user));

        $this
            ->getJson(route('applications.credit-proposal-disclosures.show', [
                $application,
            ]))
            ->assertStatus($expected);
    }

    /** @test */
    public function it_allows_group_app_manager_with_access()
    {
        Passport::actingAs($actor = $this->resolveActor('group_app_manager'));

        /** @var \App\Models\Application\Application */
        $application = Models\Application::factory()
            ->has(Models\CreditProposalDisclosure::factory()->current())
            ->create([
                'group_id' => $actor->groups->first()->id,
            ]);

        $this
            ->getJson(route('applications.credit-proposal-disclosures.show', $application))
            ->assertOk();
    }

    /** @test */
    public function it_disallows_regular_group_user()
    {
        Passport::actingAs($actor = $this->resolveActor('user'));

        /** @var \App\Models\Application\Application */
        $application = Models\Application::factory()
            ->has(Models\CreditProposalDisclosure::factory()->current())
            ->create([
                'group_id' => $actor->groups->first()->id,
            ]);

        $this
            ->getJson(route('applications.credit-proposal-disclosures.show', $application))
            ->assertForbidden();
    }

    /** @test */
    public function it_allows_application_owner_to_view()
    {
        Passport::actingAs($actor = $this->resolveActor('user'));

        /** @var \App\Models\Application\Application */
        $application = Models\Application::factory()
            ->has(Models\CreditProposalDisclosure::factory()->current())
            ->create([
                'owner_user_id' => $actor->id,
            ]);

        $this
            ->getJson(route('applications.credit-proposal-disclosures.show', $application))
            ->assertOk();
    }

    /** @test */
    public function it_allows_application_user_to_view()
    {
        Passport::actingAs($actor = $this->resolveActor('user'));

        /** @var \App\Models\Application\Application */
        $application = Models\Application::factory()
            ->has(Models\CreditProposalDisclosure::factory()->current())
            ->create([
                'owner_user_id' => $actor->id,
            ]);
        $application->users()->attach($actor);

        $this
            ->getJson(route('applications.credit-proposal-disclosures.show', $application))
            ->assertOk();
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
}
