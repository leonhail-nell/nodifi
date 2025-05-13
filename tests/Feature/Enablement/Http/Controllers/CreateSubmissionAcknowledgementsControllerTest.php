<?php

declare(strict_types=1);

use App\Enablement\Http\Controllers\GetLenderSubmissionsController;
use App\Models\Application\Application;
use App\Models\Application\TermGroup;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->application = Application::factory()->create([
        'owner_user_id' => $this->resolveActor('user')->id,
    ]);
});

describe(GetLenderSubmissionsController::class, function () {
    it('authenticates the endpoint', function () {
        postJson(route('api.v2.applications.enablement.submission-acknowledgements.store', [
            'application' => $this->application->guid,
        ]))
            ->assertUnauthorized();
    });

    it('will create commitment records successfully', function () {
        $termGroup = TermGroup::where('slug', 'submission-acknowledgements')->first();
        postJson(
            uri: route(
                name: 'api.v2.applications.enablement.submission-acknowledgements.store',
                parameters: [
                    'application' => $this->application->guid,
                ]
            ),
            data: $termGroup?->terms->pluck('id')->toArray(),
            headers: $this->authenticateAs($this->resolveActor('user')),
        )->assertNoContent();

        expect($this->application->refresh()->commitments->first()->terms)
            ->toHaveCount(4);
    });
});
