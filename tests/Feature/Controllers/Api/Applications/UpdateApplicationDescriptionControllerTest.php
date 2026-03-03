<?php

declare(strict_types=1);

use App\Http\Controllers\Api\Application\UpdateApplicationDescriptionController;
use App\Models\Application\Application;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\patchJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    Passport::actingAs($this->actor = $this->resolveActor('user'));

    $this->application = Application::factory()->create([
        'owner_user_id' => $this->actor,
    ]);
});

describe(UpdateApplicationDescriptionController::class, function () {
    it('authorises the endpoint', function () {
        $this->application
            ->owner()->associate($this->resolveActor('admin'))
            ->save();

        patchJson(route('api.v2.applications.description.update', [
            'application' => $this->application->guid,
        ]), [
            'description' => 'Test description',
        ])->assertForbidden();
    });

    it('updates the application description', function () {
        patchJson(route('api.v2.applications.description.update', [
            'application' => $this->application->guid,
        ]), [
            'description' => 'A new description',
        ])->assertNoContent();

        expect($this->application->refresh())
            ->description->toBe('A new description');
    });

    it('validates the description does not exceed 60 characters', function () {
        patchJson(route('api.v2.applications.description.update', [
            'application' => $this->application->guid,
        ]), [
            'description' => str_repeat('a', 61),
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['description']);
    });

    it('clears the application description when set to null', function () {
        $this->application->update(['description' => 'Existing description']);

        patchJson(route('api.v2.applications.description.update', [
            'application' => $this->application->guid,
        ]), [
            'description' => null,
        ])->assertNoContent();

        expect($this->application->refresh())
            ->description->toBeNull();
    });
});
