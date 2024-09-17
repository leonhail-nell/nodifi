<?php

declare(strict_types=1);

use App\Data\LenderData;
use App\Http\Controllers\Api\GetLendersController;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    $this->actor = $this->resolveActor('user');
});

describe(GetLendersController::class, function () {
    it('authenticates the endpoint', function () {
        getJson(route('api.v2.lenders'))
            ->assertUnauthorized();
    });

    it('returns all lenders except other by default', function () {
        Passport::actingAs($this->actor);

        getJson(
            route('api.v2.lenders')
        )
            ->assertOk()
            ->tap(function ($response) {
                expect($response)
                    ->toHaveDataStructureInCollection(LenderData::class)
                    ->and($response->json())
                    ->each(function ($lender) {
                        $lender->slug->not->toBe('other');
                    });
            });
    });

    it('returns all lenders including the other if request parameter is provided', function () {
        Passport::actingAs($this->actor);

        getJson(
            route('api.v2.lenders', ['includeOther' => true])
        )
            ->assertOk()
            ->tap(function ($response) {
                expect($response)
                    ->toHaveDataStructureInCollection(LenderData::class)
                    ->and(collect($response->json())->pluck('slug'))
                    ->toContain('other');
            });
    });
});
