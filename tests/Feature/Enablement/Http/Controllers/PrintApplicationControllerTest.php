<?php

declare(strict_types=1);

use App\Models\Application\Application;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

it('returns the download as a uri', function () {
    $application = Application::factory()->consumerIndividual()->create([
        'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
    ]);

    Passport::actingAs($actor);

    postJson(route('api.v2.applications.enablement.print', [
        'application' => $application->guid,
    ]))
        ->assertCreated()
        ->assertJsonStructure([
            'uri',
        ]);
});
