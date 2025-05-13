<?php

declare(strict_types=1);

use App\Enablement\Http\Controllers\GetLenderSubmissionsController;
use App\Features\NewSubmitViaApi;
use App\Models\Application\Application;
use App\Models\Application\LenderSubmission;
use App\Models\Application\ReferralHub;
use App\User;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

describe(GetLenderSubmissionsController::class, function () {
    it('authorises the endpoint', function () {
        $application = Application::factory()->create([
            'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
        ]);

        getJson(route('api.v2.applications.enablement.lender-submissions.index', [
            'application' => $application->guid,
        ]))->assertUnauthorized();
    });

    it('will not allow if disabled', function () {
        $application = Application::factory()
            ->withActiveLenderSubmissionsNowFinance()
            ->create([
                'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
            ]);

        Passport::actingAs($actor);

        getJson(route('api.v2.applications.enablement.lender-submissions.index', [
            'application' => $application->guid,
        ]))
            ->assertForbidden();
    });

    it('will not allow if referring broker', function () {
        $referralHub = ReferralHub::factory()
            ->supportsCoPilots()
            ->create([
                'trigger_assister_submission' => true,
            ]);

        $referralHubOwner = User::factory()
            ->groupAppManager()
            ->create([
                'default_group_id' => $referralHub->group_id,
            ]);

        $application = Application::factory()
            ->for($referralHub, 'referredTo')
            ->for($user = $this->resolveActor('user'), 'referredBy')
            ->for($referralHub->group)
            ->for($referralHubOwner, 'owner')
            ->consumerIndividual()
            ->create([
                'owner_user_id' => $user->id,
            ]);

        $user->defaultGroup->settings->canSubmitCoPilot = true;
        $user->defaultGroup->save();

        $user->features()->activate(NewSubmitViaApi::class);

        Passport::actingAs($user);

        getJson(route('api.v2.applications.enablement.lender-submissions.index', [
            'application' => $application->guid,
        ]))
            ->assertForbidden();
    });

    it('returns the all submissions of application', function () {
        $application = Application::factory()
            ->withActiveLenderSubmissionsNowFinance()
            ->create([
                'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
            ]);

        $actor->features()->activate(NewSubmitViaApi::class);

        Passport::actingAs($actor);

        LenderSubmission::factory()->times(8)
            ->withApplication($application)
            ->create();

        getJson(route('api.v2.applications.enablement.lender-submissions.index', [
            'application' => $application->guid,
        ]))
            ->assertOk()
            ->tap(function ($response) {
                $jsonResponse = $response->json();
                expect($jsonResponse)->toHaveCount(9);
            });
    });

    it('returns the correct data', function () {
        $application = Application::factory()
            ->withActiveLenderSubmissionsNowFinance()
            ->create([
                'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
            ]);

        $actor->features()->activate(NewSubmitViaApi::class);

        Passport::actingAs($actor);

        getJson(route('api.v2.applications.enablement.lender-submissions.index', [
            'application' => $application->guid,
        ]))
            ->assertOk()
            ->tap(function ($response) {
                $jsonResponse = $response->json();

                expect($jsonResponse)->toHaveCount(1);

                expect($jsonResponse[0])
                    ->active->toBe(true)
                    ->lenderPortalLink->toBe('https://nowfinance.ibszone.com');
            });
    });
});
