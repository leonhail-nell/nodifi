<?php

declare(strict_types=1);

use App\Enablement\Http\Controllers\Bid\UpdateBidDetailsController;
use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Models\Application\Bid;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\patchJson;

uses(TenantedTestCase::class);

describe(UpdateBidDetailsController::class, function () {
    it('authorises the endpoint', function () {
        $application = Application::factory()
            ->targetLender()
            ->consumerIndividual()
            ->create([
                'owner_user_id' => ($this->resolveActor('user'))->id,
            ]);

        patchJson(route('api.v2.applications.enablement.bid.update', [
            'application' => $application->guid,
        ]))
            ->assertUnauthorized();
    });

    it('returns forbidden when application does not require bid', function () {
        Passport::actingAs($actor = $this->resolveActor('user'));

        $actor->userSetting()->update([
            'bid' => 0,
        ]);

        $application = Application::factory()
            ->consumerIndividual()
            ->owned($actor)
            ->create();

        patchJson(route('api.v2.applications.enablement.bid.update', [
            'application' => $application->guid,
        ]))
            ->assertForbidden();
    });

    it('creates BID if no BID exists on application with empty payload', function () {
        Passport::actingAs($actor = $this->resolveActor('user'));

        $actor->userSetting()->update([
            'bid' => 1,
        ]);

        $application = Application::factory()
            ->withLoan([
                'finance_for_business_purposes' => YesNo::No,
            ])
            ->consumerIndividual()
            ->owned($actor)
            ->create();

        patchJson(route('api.v2.applications.enablement.bid.update', [
            'application' => $application->guid,
        ]))
            ->assertNoContent();

        assertDatabaseHas('bids', [
            'application_id' => $application->id,
        ]);
        assertDatabaseCount('bids', 1);
    });

    it('updates existing bid', function () {
        Passport::actingAs($actor = $this->resolveActor('user'));

        $actor->userSetting()->update([
            'bid' => 1,
        ]);

        $application = Application::factory()
            ->withLoan([
                'finance_for_business_purposes' => YesNo::No,
            ])
            ->consumerIndividual()
            ->has(Bid::factory())
            ->owned($actor)
            ->create();

        Passport::actingAs($actor);

        patchJson(route('api.v2.applications.enablement.bid.update', [
            'application' => $application->guid,
        ]),
            [
                'cost' => 'A random cost',
                'customerStatedPriorities' => 'Some priorities',
                'customerStatedNeedsAndObjectives' => 'Some objectives',
                'customerPersonalCircumstances' => 'A personal circumstance',
                'otherRationaleOrComments' => 'Some other comments',
                'meetsTargetMarketDetermination' => false,
                'whyCustomerDoesNotMeetTargetMarket' => 'Other',
                'secondaryLenderReason' => 'secondary lender reason',
            ]
        )
            ->assertNoContent();

        assertDatabaseHas('bids', [
            'application_id' => $application->id,
            'recommendation_cost' => 'A random cost',
            'recommendation_priorities' => 'Some priorities',
            'recommendation_needs_objectives' => 'Some objectives',
            'recommendation_circumstances' => 'A personal circumstance',
            'recommendation_other' => 'Some other comments',
            'tmd_client_fit' => 'No',
            'tmd_client_recommendation_reason_other' => 'Other',
            'alternative_summary' => 'secondary lender reason',
        ]);
        assertDatabaseCount('bids', 1);
    });
});
