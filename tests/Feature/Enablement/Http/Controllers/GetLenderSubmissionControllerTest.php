<?php

declare(strict_types=1);

use App\Enablement\Http\Controllers\GetLenderSubmissionsController;
use App\Features\DirectIntegrations;
use App\Features\NewSubmitViaApi;
use App\Models\Application\Application;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

describe(GetLenderSubmissionsController::class, function () {
    it('will not allow if disabled feature is disabled', function () {
        $application = Application::factory()
            ->withActiveLenderSubmissionsNowFinance()
            ->create([
                'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
            ]);

        $lenderSubmission = $application->lenderSubmissions()->first();

        Passport::actingAs($actor);

        getJson(route('api.v2.applications.enablement.lender-submissions.show', [
            'application' => $application->guid,
            'lenderSubmission' => $lenderSubmission->id,
        ]))
            ->assertForbidden();
    });

    it('returns the correct data', function () {
        $application = Application::factory()
            ->withActiveLenderSubmissionsNowFinance()
            ->create([
                'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
            ]);

        $actor->features()->activate(NewSubmitViaApi::class);
        $lenderSubmission = $application->lenderSubmissions()->first();

        Passport::actingAs($actor);

        getJson(route('api.v2.applications.enablement.lender-submissions.show', [
            'application' => $application->guid,
            'lenderSubmission' => $lenderSubmission->id,
        ]))
            ->assertOk()
            ->tap(function ($response) {
                $jsonResponse = $response->json();
                expect($jsonResponse)
                    ->active->toBe(true)
                    ->lenderPortalLink->toBe('https://nowfinance.ibszone.com');
            });
    });

    it('returns the correct data when the direct integrations feature flag is active', function () {
        $actor = $this->resolveActor('user');

        $application = Application::factory()
            ->withActiveLenderSubmissionsNowFinance()
            ->owned($actor)
            ->create();

        $actor->features()->activate(DirectIntegrations::class);

        $lenderSubmission = $application->lenderSubmissions()->first();

        actingAs($actor);

        getJson(route('api.v2.applications.enablement.lender-submissions.show', [
            'application' => $application->guid,
            'lenderSubmission' => $lenderSubmission->id,
        ]))
            ->assertOk()
            ->tap(fn ($response) => expect($response->json())
                ->active->toBe(true)
                ->lenderPortalLink->toBe('https://nowfinance.ibszone.com')
            );
    });
});
