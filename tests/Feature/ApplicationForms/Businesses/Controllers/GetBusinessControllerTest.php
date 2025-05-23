<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\Businesses\Controllers;

use App\ApplicationForms\Businesses\Controllers\GetBusinessController;
use App\ApplicationForms\Data\Responses\BusinessData;
use App\Equifax\Data\ProductData;
use App\Equifax\Enums\Product;
use App\Models\Application\Application;
use App\Models\Application\Business;
use Illuminate\Testing\TestResponse;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    $this->actor = $this->resolveActor('user');

    $this->application = Application::factory()
        ->withLoan()
        ->create([
            'owner_user_id' => $this->actor->id,
        ]);

    $this->application->businesses()->save(
        Business::factory()
            ->primaryCompanyBusiness()
            ->withAddress()
            ->create()
    );
});

describe(GetBusinessController::class, function () {
    it('authorises the endpoint', function () {
        $this->application
            ->forceFill([
                'owner_user_id' => $this->resolveActor('admin')->id,
            ])
            ->save();

        getJson(
            uri: route('api.v2.applications.forms.businesses.show', [
                'application' => $this->application->guid,
                'business' => $this->application->businesses->first()->id,
            ]),
            headers: $this->authenticateAsActor()
        )
            ->assertForbidden();
    });

    it('returns the correct data structure', function () {
        getJson(
            uri: route('api.v2.applications.forms.businesses.show', [
                'application' => $this->application->guid,
                'business' => $this->application->businesses->first()->id,
            ]),
            headers: $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(function (TestResponse $response) {
                expect($response)->toHaveDataStructure(BusinessData::class);
            });
    });

    it('returns available equifax reports where appropriate', function (Application $application, array $expectedReports): void {
        $this->actor->defaultGroup->settings->canUseEquifax = true;
        $this->actor->defaultGroup->save();

        getJson(
            route('api.v2.applications.forms.businesses.show', [
                'application' => $application->guid,
                'business' => $application->businesses->first()->id,
            ]),
            $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json('availableReports'))
                ->toMatchArray($expectedReports)
            );
    })->with([
        'Business Application' => [
            fn () => Application::factory()->commercialEntity()->create([
                'owner_user_id' => $this->actor->id,
            ]),
            fn () => [
                ProductData::fromProduct(Product::CompanyFileCurrent)->toArray(),
                ProductData::fromProduct(Product::CompanyBeneficialOwnership)->toArray(),
            ],
        ],
        'Commercial Application' => [
            fn () => Application::factory()->commercialEntity()->commercialLending()->create([
                'owner_user_id' => $this->actor->id,
            ]),
            fn () => [
                ProductData::fromProduct(Product::CompanyFileCurrent)->toArray(),
                ProductData::fromProduct(Product::CompanyBeneficialOwnership)->toArray(),
            ],
        ],
    ]);
});
