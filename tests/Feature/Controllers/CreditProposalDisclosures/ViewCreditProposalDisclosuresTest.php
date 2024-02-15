<?php

namespace Tests\Feature\Controllers\CreditProposalDisclosures;

use App\Documents\DataTransferObjects\Loan;
use App\Enums\CreditProposalDisclosureStatus;
use App\Enums\LenderSlug;
use App\Models\Application as Models;
use Illuminate\Http\Response;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

/**
 * @group DocumentGeneration
 * @group DocumentGeneration-CreditProposalDisclosure
 */
class ViewCreditProposalDisclosuresTest extends TenantedTestCase
{
    /** @test */
    public function it_lists_all_credit_proposal_disclosures_for_an_application()
    {
        /** @var \App\Models\Application\Application */
        $application = Models\Application::factory()->has(Models\Loan::factory()->pepper())->create();

        $application
            ->creditProposalDisclosures()
            ->saveMany([
                Models\CreditProposalDisclosure::factory()->current()->for($application)->make([
                    'lender_id' => $application->loan->actual_lender_id,
                    'fingerprint' => Loan::fromLoan($application->loan)->fingerprint(),
                    'tmd_client_fit' => null,
                    'referral_payment' => null,
                ]),
                ...Models\CreditProposalDisclosure::factory(2)->void()->for($application)->sequence(
                    ['tmd_client_fit' => true, 'referral_payment' => false, 'created_at' => '2023-07-02 15:46:00'],
                    ['tmd_client_fit' => false, 'referral_payment' => true, 'created_at' => '2023-07-08 15:46:00'],
                )->make(),
            ]);

        Passport::actingAs($this->resolveActor('admin'));

        $response = $this
            ->getJson(route('applications.credit-proposal-disclosures.index', [
                $application,
            ]))
            ->assertOk()
            ->assertJsonCount(3, 'data');

        $this->assertSame(CreditProposalDisclosureStatus::Current->name, $response->json('data.0.status'));
        $this->assertNull($response->json('data.0.tmd_client_fit'));
        $this->assertNull($response->json('data.0.referral_payment'));

        $this->assertSame(CreditProposalDisclosureStatus::Void->name, $response->json('data.1.status'));
        $this->assertFalse($response->json('data.1.tmd_client_fit'));
        $this->assertArrayHasKey('referral', $response->json('data.1'));

        $this->assertSame(CreditProposalDisclosureStatus::Void->name, $response->json('data.2.status'));
        $this->assertTrue($response->json('data.2.tmd_client_fit'));
        $this->assertArrayNotHasKey('referral', $response->json('data.2'));

        $this->assertSame(LenderSlug::Pepper->name, $response->json('data.0.lender_name'));
    }

    /**
     * @test
     *
     * @dataProvider permissionProvider
     */
    public function it_ensures_user_has_access_to_application(string $user, int $expected)
    {
        /** @var \App\Models\Application\Application */
        $application = Models\Application::factory()->create();

        Passport::actingAs($this->resolveActor($user));

        $this
            ->getJson(route('applications.credit-proposal-disclosures.index', $application))
            ->assertStatus($expected);
    }

    /** @test */
    public function it_allows_group_access_manager_with_access()
    {
        Passport::actingAs($actor = $this->resolveActor('group_app_manager'));

        /** @var \App\Models\Application\Application */
        $application = Models\Application::factory()->create([
            'group_id' => $actor->groups->first()->id,
        ]);

        $application->creditProposalDisclosures()->save(
            Models\CreditProposalDisclosure::factory()->current()->make()
        );

        $this
            ->getJson(route('applications.credit-proposal-disclosures.index', $application))
            ->assertOk();
    }

    /** @test */
    public function it_disallows_regular_group_user()
    {
        Passport::actingAs($actor = $this->resolveActor('user'));

        /** @var \App\Models\Application\Application */
        $application = Models\Application::factory()->create([
            'group_id' => $actor->groups->first()->id,
        ]);

        $application->creditProposalDisclosures()->save(
            Models\CreditProposalDisclosure::factory()->current()->make()
        );

        $this
            ->getJson(route('applications.credit-proposal-disclosures.index', $application))
            ->assertForbidden();
    }

    /** @test */
    public function it_allows_application_owner_to_view()
    {
        Passport::actingAs($actor = $this->resolveActor('user'));

        /** @var \App\Models\Application\Application */
        $application = Models\Application::factory()->create([
            'owner_user_id' => $actor->id,
        ]);

        $application->creditProposalDisclosures()->save(
            Models\CreditProposalDisclosure::factory()->current()->make()
        );

        $this
            ->getJson(route('applications.credit-proposal-disclosures.index', $application))
            ->assertOk();
    }

    /** @test */
    public function it_allows_application_user_to_view()
    {
        Passport::actingAs($actor = $this->resolveActor('user'));

        /** @var \App\Models\Application\Application */
        $application = Models\Application::factory()->create([
            'owner_user_id' => $actor->id,
        ]);
        $application->users()->attach($actor);

        $application->creditProposalDisclosures()->save(
            Models\CreditProposalDisclosure::factory()->current()->make()
        );

        $this
            ->getJson(route('applications.credit-proposal-disclosures.index', $application))
            ->assertOk();
    }

    /** @test */
    public function it_populates_the_lender_name()
    {
        Passport::actingAs($actor = $this->resolveActor('user'));

        /** @var \App\Models\Application\Application */
        $application = Models\Application::factory()->has(Models\Loan::factory()->pepper())->create();

        $application->users()->attach($actor);

        $application->creditProposalDisclosures()->save(
            Models\CreditProposalDisclosure::factory()->current()->make([
                'lender_id' => $application->loan->actual_lender_id,
            ])
        );

        $response = $this
            ->getJson(route('applications.credit-proposal-disclosures.index', $application))
            ->assertOk();

        $this->assertSame(LenderSlug::Pepper->name, $response->json('data.0.lender_name'));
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
