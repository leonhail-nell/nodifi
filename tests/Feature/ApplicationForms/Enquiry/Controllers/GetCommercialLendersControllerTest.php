<?php

declare(strict_types=1);

use App\ApplicationForms\Enquiry\Controllers\GetCommercialLendersController;
use App\ApplicationForms\Enquiry\Data\Responses\CommercialLenderData;
use App\Models\Application\Lender;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    $this->actor = $this->resolveActor('admin');
});

describe(GetCommercialLendersController::class, function () {
    it('authenticates the endpoint', function () {
        getJson(route('api.v2.commercial-lenders'))
            ->assertUnauthorized();
    });

    it('returns json in the correct format', function () {
        getJson(
            route('api.v2.commercial-lenders'),
            $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(function ($response) {
                expect($response)
                    ->toHaveDataStructureInCollection(CommercialLenderData::class)
                    ->and($response->json())
                    ->toHaveCount(11);
            });
    });

    it('ignores lenders which are not commercial flagged', function () {
        Lender::factory()->withCommercialLenderFeature()->createMany(5);
        Lender::factory()->createMany(5);

        getJson(
            route('api.v2.commercial-lenders'),
            $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(function ($response) {
                expect($response)
                    ->toHaveDataStructureInCollection(CommercialLenderData::class)
                    ->and($response->json())
                    ->toHaveCount(16);
            });
    });
});
