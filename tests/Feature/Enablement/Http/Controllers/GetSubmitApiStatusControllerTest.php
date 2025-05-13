<?php

declare(strict_types=1);

use App\Enablement\Http\Controllers\GetLenderSubmissionsController;
use App\Models\Application\Application;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

describe(GetLenderSubmissionsController::class, function () {
    it('authorises the endpoint', function () {
        $application = Application::factory()->create([
            'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
        ]);

        getJson(route('api.v2.applications.enablement.submit-api-status', [
            'application' => $application->guid,
        ]))->assertUnauthorized();
    });

    it('will error if no selected lender', function () {
        $application = Application::factory()->withLoan()->create([
            'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
        ]);

        Passport::actingAs($actor);

        getJson(route('api.v2.applications.enablement.submit-api-status', [
            'application' => $application->guid,
        ]))
            ->assertBadRequest()
            ->tap(function ($response) {
                $jsonResponse = $response->json();
                expect($jsonResponse)
                    ->message->toBe('No lender set on the application');
            });
    });

    it('will error if selected lender doesn\'t support lender submission', function () {
        $application = Application::factory()->withLoan([
            'actual_lender_id' => 3, // Macquarie
        ])->create([
            'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
        ]);

        Passport::actingAs($actor);

        getJson(route('api.v2.applications.enablement.submit-api-status', [
            'application' => $application->guid,
        ]))
            ->assertBadRequest()
            ->tap(function ($response) {
                $jsonResponse = $response->json();
                expect($jsonResponse)
                    ->message->toBe('`Macquarie` does not support API submission');
            });
    });

    it('will enable submission api if selected lender supports submission', function () {
        $application = Application::factory()
            ->withLoanSelectedLenderPlentiPersonal()
            ->create([
                'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
            ]);

        Passport::actingAs($actor);

        getJson(route('api.v2.applications.enablement.submit-api-status', [
            'application' => $application->guid,
        ]))
            ->assertNoContent();
    });
});
