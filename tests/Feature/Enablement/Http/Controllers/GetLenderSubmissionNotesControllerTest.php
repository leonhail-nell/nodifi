<?php

declare(strict_types=1);

use App\Enablement\Http\Controllers\GetLenderSubmissionNotesController;
use App\Models\Application\Application;
use App\User;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

describe(GetLenderSubmissionNotesController::class, function () {
    it('authorises the endpoint', function () {
        $application = Application::factory()->withLoan()->create([
            'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
        ]);

        getJson(route('api.v2.applications.enablement.lender-submission-notes', [
            'application' => $application->guid,
        ]))->assertUnauthorized();
    });

    it('prevents access if the user does not have permission to the application', function () {
        $application = Application::factory()->withLoan()->create([
            'owner_user_id' => User::factory()->active()->create()->id,
        ]);

        Passport::actingAs($this->resolveActor('user'));

        getJson(route('api.v2.applications.enablement.lender-submission-notes', [
            'application' => $application->guid,
        ]))->assertForbidden();
    });

    it('will retrieve submission comments successfully', function () {
        $application = Application::factory()->withLoan([
            'submission_comments' => 'Changed',
        ])->create([
            'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
        ]);

        Passport::actingAs($actor);

        getJson(route('api.v2.applications.enablement.lender-submission-notes', [
            'application' => $application->guid,
        ]))->assertOk()
            ->tap(function (TestResponse $response) {
                expect($response->json())
                    ->lenderNotes->toBe('Changed');
            });
    });
});
