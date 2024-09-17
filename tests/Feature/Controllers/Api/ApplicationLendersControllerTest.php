<?php

declare(strict_types=1);

use App\Http\Controllers\Api\ApplicationLendersController;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('Api');

beforeEach(function () {
    $this->actor = $this->resolveActor('user');
});

describe(ApplicationLendersController::class, function () {
    it('authenticates the endpoint', function () {
        getJson(route('api.v2.application-lenders'))
            ->assertUnauthorized();
    });

    it('returns all lenders available for applications', function () {
        Passport::actingAs($this->actor);

        getJson(
            route('api.v2.application-lenders')
        )
            ->assertOk()
            ->tap(function ($response) {
                expect(collect($response->json())->pluck('slug'))
                    ->toContain('other');
            });
    });
});
