<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Reference;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\assertDatabaseEmpty;
use function Pest\Laravel\deleteJson;

uses(TenantedTestCase::class)->group('ApplicationForms');

it('authenticates the endpoint', function () {
    Passport::actingAs($this->resolveActor('user'));

    $application = Application::factory()->withReferences()->create();

    deleteJson(route('api.v2.applications.forms.references.destroy', [
        'application' => $application->guid,
        'reference' => $application->references->first()->id,
    ], [], $this->authenticateAs($this->resolveActor('user'))))
        ->assertForbidden();
});

it('successfully deletes a reference', function () {
    Passport::actingAs($actor = $this->resolveActor('user'));

    $application = Application::factory()->withReferences()->create([
        'owner_user_id' => $actor->id,
    ]);

    deleteJson(route('api.v2.applications.forms.references.destroy', [
        'application' => $application->guid,
        'reference' => $application->references->first()->id,
    ]))
        ->assertNoContent();

    assertDatabaseEmpty(Reference::class);
});
