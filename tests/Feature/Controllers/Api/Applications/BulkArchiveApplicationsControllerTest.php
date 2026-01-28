<?php

declare(strict_types=1);

use App\Http\Controllers\Api\Application\BulkArchiveApplicationsController;
use App\Models\Application\Application;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    Passport::actingAs($this->actor = $this->resolveActor('user'));
});

describe(BulkArchiveApplicationsController::class, function () {
    it('archives multiple applications', function () {
        $applications = Application::factory()
            ->count(3)
            ->owned($this->actor)
            ->create();

        postJson(route('api.v2.applications.bulk.archive'), [
            'applications' => $applications->pluck('guid')->toArray(),
        ])
            ->assertOk()
            ->assertJson([
                'affected' => 3,
            ]);

        $applications->each(fn (Application $app) => expect($app->fresh()->archived_at)->not->toBeNull());
    });

    it('skips already archived applications', function () {
        $archivedApplication = Application::factory()
            ->owned($this->actor)
            ->create(['archived_at' => now()]);

        $unarchivedApplication = Application::factory()
            ->owned($this->actor)
            ->create(['archived_at' => null]);

        postJson(route('api.v2.applications.bulk.archive'), [
            'applications' => [
                $archivedApplication->guid,
                $unarchivedApplication->guid,
            ],
        ])
            ->assertOk()
            ->assertJson([
                'affected' => 1,
            ]);

        expect($unarchivedApplication->fresh()->archived_at)->not->toBeNull();
    });

    it('validates applications array is required', function () {
        postJson(route('api.v2.applications.bulk.archive'), [])
            ->assertJsonValidationErrors(['applications']);
    });

    it('validates applications array is not empty', function () {
        postJson(route('api.v2.applications.bulk.archive'), [
            'applications' => [],
        ])
            ->assertJsonValidationErrors(['applications']);
    });

    it('validates application guids exist', function () {
        postJson(route('api.v2.applications.bulk.archive'), [
            'applications' => ['non-existent-guid'],
        ])
            ->assertJsonValidationErrors(['applications.0']);
    });

    it('validates applications array does not exceed 100 items', function () {
        $guids = array_fill(0, 101, 'fake-guid');

        postJson(route('api.v2.applications.bulk.archive'), [
            'applications' => $guids,
        ])
            ->assertJsonValidationErrors(['applications']);
    });

    it('returns forbidden if user cannot update an application', function () {
        $otherUser = $this->resolveActor('admin');
        $application = Application::factory()
            ->owned($otherUser)
            ->create();

        postJson(route('api.v2.applications.bulk.archive'), [
            'applications' => [$application->guid],
        ])
            ->assertForbidden();
    });
});
