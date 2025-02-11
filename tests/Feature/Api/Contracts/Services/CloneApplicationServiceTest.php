<?php

declare(strict_types=1);

use App\Models\Application\Application;
use Illuminate\Support\Facades\Storage;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Services');

beforeEach(function () {
    Storage::fake();
    Passport::actingAs($this->resolveActor('admin'));
});

it('can clone an application', function () {
    /** @var \App\Models\Application\Application */
    $application = Application::factory()->consumerIndividual()->create();

    $this
        ->postJson(
            route('run-service', 'clone'),
            [
                'data' => [
                    'source-application-id' => $application->getKey(),
                ],
            ],
        )
        ->assertOk()
        ->assertJsonSchema('schemas/services/clone-application.json');
});
