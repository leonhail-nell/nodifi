<?php

declare(strict_types=1);

use App\Http\Controllers\Api\Application\BulkAssignApplicationsController;
use App\Models\Application\Application;
use App\User;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    // Use admin actor which has broader permissions to access users
    Passport::actingAs($this->actor = $this->resolveActor('admin'));
});

describe(BulkAssignApplicationsController::class, function () {
    it('assigns multiple applications to a new owner', function () {
        $applications = Application::factory()
            ->count(3)
            ->owned($this->actor)
            ->create();

        // Assign to another pre-seeded test actor
        $newOwner = $this->resolveActor('user');

        postJson(route('api.v2.applications.bulk.assign'), [
            'applications' => $applications->pluck('guid')->toArray(),
            'owner_user_id' => $newOwner->id,
        ])
            ->assertOk()
            ->assertJson([
                'affected' => 3,
            ]);

        $applications->each(fn (Application $app) => expect($app->fresh()->owner_user_id)->toBe($newOwner->id));
    });

    it('validates applications array is required', function () {
        postJson(route('api.v2.applications.bulk.assign'), [
            'owner_user_id' => $this->actor->id,
        ])
            ->assertJsonValidationErrors(['applications']);
    });

    it('validates applications array is not empty', function () {
        postJson(route('api.v2.applications.bulk.assign'), [
            'applications' => [],
            'owner_user_id' => $this->actor->id,
        ])
            ->assertJsonValidationErrors(['applications']);
    });

    it('validates application guids exist', function () {
        postJson(route('api.v2.applications.bulk.assign'), [
            'applications' => ['non-existent-guid'],
            'owner_user_id' => $this->actor->id,
        ])
            ->assertJsonValidationErrors(['applications.0']);
    });

    it('validates applications array does not exceed 100 items', function () {
        $guids = array_fill(0, 101, 'fake-guid');

        postJson(route('api.v2.applications.bulk.assign'), [
            'applications' => $guids,
            'owner_user_id' => $this->actor->id,
        ])
            ->assertJsonValidationErrors(['applications']);
    });

    it('validates owner_user_id is required', function () {
        $application = Application::factory()
            ->owned($this->actor)
            ->create();

        postJson(route('api.v2.applications.bulk.assign'), [
            'applications' => [$application->guid],
        ])
            ->assertJsonValidationErrors(['owner_user_id']);
    });

    it('validates owner_user_id exists', function () {
        $application = Application::factory()
            ->owned($this->actor)
            ->create();

        postJson(route('api.v2.applications.bulk.assign'), [
            'applications' => [$application->guid],
            'owner_user_id' => 'non-existent-user-id',
        ])
            ->assertJsonValidationErrors(['owner_user_id']);
    });

    it('validates owner_user_id is accessible to the user', function () {
        // Use a regular user with limited permissions for this test
        $regularUser = $this->resolveActor('user');
        Passport::actingAs($regularUser);

        $application = Application::factory()
            ->owned($regularUser)
            ->create();

        // Create a user in a different group that is not accessible to the regular user
        $inaccessibleUser = User::factory()
            ->active()
            ->withDefaultGroup()
            ->create();

        postJson(route('api.v2.applications.bulk.assign'), [
            'applications' => [$application->guid],
            'owner_user_id' => $inaccessibleUser->id,
        ])
            ->assertJsonValidationErrors(['owner_user_id']);
    });

    it('returns forbidden if user cannot update an application', function () {
        // Use a regular user actor with limited permissions
        $regularUser = $this->resolveActor('user');
        Passport::actingAs($regularUser);

        // Create an application owned by a user the regular user cannot access
        $inaccessibleOwner = User::factory()
            ->active()
            ->withDefaultGroup()
            ->create();

        $application = Application::factory()
            ->owned($inaccessibleOwner)
            ->create();

        postJson(route('api.v2.applications.bulk.assign'), [
            'applications' => [$application->guid],
            'owner_user_id' => $regularUser->id,
        ])
            ->assertForbidden();
    });

    it('can assign applications to self', function () {
        // Create application owned by another accessible user
        $currentOwner = $this->resolveActor('user');

        $application = Application::factory()
            ->owned($currentOwner)
            ->create();

        postJson(route('api.v2.applications.bulk.assign'), [
            'applications' => [$application->guid],
            'owner_user_id' => $this->actor->id,
        ])
            ->assertOk()
            ->assertJson([
                'affected' => 1,
            ]);

        expect($application->fresh()->owner_user_id)->toBe($this->actor->id);
    });
});
