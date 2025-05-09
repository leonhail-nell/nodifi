<?php

declare(strict_types=1);

use App\Enablement\Http\Controllers\UpdateLenderSubmissionNotesController;
use App\Models\Application\Application;
use Illuminate\Testing\TestResponse;
use Tests\TenantedTestCase;

use function Pest\Laravel\patchJson;

uses(TenantedTestCase::class)
    ->group('Enablement');

describe(UpdateLenderSubmissionNotesController::class, function () {
    it('authenticates the endpoint', function () {
        patchJson(route(
            name: 'api.v2.applications.enablement.lender-submission-notes.update',
            parameters: ['application' => Application::factory()->create()->guid]
        ))->assertUnauthorized();
    });

    it('will update the submission comments successfully', function () {
        $application = Application::factory()->commercialEntity()->withLoan([
            'submission_comments' => 'Changed',
        ])->create([
            'owner_user_id' => $this->resolveActor('user')->id,
        ]);

        patchJson(
            uri: route(
                name: 'api.v2.applications.enablement.lender-submission-notes.update',
                parameters: ['application' => $application->guid]
            ),
            data: [
                'lenderNotes' => 'Here we go!',
            ],
            headers: $this->authenticateAs($this->resolveActor('user')),
        )
            ->assertOk()
            ->tap(
                fn (TestResponse $response) => expect($response->json())
                    ->lenderNotes->toBe('Here we go!')
            );
    });
});
