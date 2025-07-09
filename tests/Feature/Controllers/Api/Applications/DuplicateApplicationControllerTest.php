<?php

declare(strict_types=1);

use App\Http\Controllers\Api\Application\DuplicateApplicationController;
use App\Models\Application\Application;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

describe(DuplicateApplicationController::class, function () {
    beforeEach(function () {
        $this->application = Application::factory()->withLoan()->consumerIndividual()->create([
            'owner_user_id' => $this->resolveActor('group_app_manager'),
        ]);
    });

    it('authorises the endpoint', function () {
        postJson(route('api.v2.applications.duplicate', [
            'application' => $this->application->guid,
        ]))->assertUnauthorized();
    });

    it('prevents access if user does not have update permissions', function () {
        Passport::actingAs($this->resolveActor('user'));

        postJson(route('api.v2.applications.duplicate', [
            'application' => $this->application->guid,
        ]))->assertForbidden();
    });

    it('duplicates the application', function () {
        Passport::actingAs($this->resolveActor('group_app_manager'));

        postJson(route('api.v2.applications.duplicate', [
            'application' => $this->application->guid,
        ]))->assertCreated()
            ->tap(fn (TestResponse $response) => expect($response->json())
                ->name->toBe($this->application->display_name)
                ->owner->id->toBe($this->application->owner?->id ?: '')
                ->owner->name->toBe($this->application->owner?->name ?: '')
                ->owner->email->toBe($this->application->owner?->email ?: '')
                ->isCoPilot->toBeFalse()
            );

        expect(Application::count())->toEqual(2);
    });
});
