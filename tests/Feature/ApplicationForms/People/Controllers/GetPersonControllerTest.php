<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\People\Controllers\People;

use App\ApplicationForms\People\Data\Responses\PersonData;
use App\Equifax\Data\ProductData;
use App\Equifax\Enums\Product;
use App\Models\Application\Application;
use App\Models\Application\Person;
use Illuminate\Testing\TestResponse;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    $this->actor = $this->resolveActor('admin');

    $this->application = Application::factory()->create([
        'owner_user_id' => $this->actor->id,
    ]);

    $this->application->people()->save(
        Person::factory()->withPaygIncome()->create()
    );
});

describe('get person controller endpoint', function () {
    it('authenticates the endpoint', function () {
        getJson(route('api.v2.applications.forms.people.show', [
            'application' => $this->application,
            'person' => $this->application->people->first()->id,
        ]))
            ->assertUnauthorized();
    });

    it('authorises the endpoint', function () {
        getJson(
            route('api.v2.applications.forms.people.show', [
                'application' => $this->application,
                'person' => $this->application->people->first()->id,
            ]),
            $this->authenticateAs($this->resolveActor('user'))
        )
            ->assertForbidden();
    });

    it('handles missing person', function () {
        getJson(
            route('api.v2.applications.forms.people.show', [
                'application' => $this->application,
                'person' => 'bleh',
            ]),
            $this->authenticateAsActor()
        )
            ->assertNotFound();
    });

    it('returns people data in the correct format', function () {
        getJson(
            route('api.v2.applications.forms.people.show', [
                'application' => $this->application,
                'person' => $this->application->people->first()->id,
            ]),
            $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(function ($response) {
                expect($response->json('id'))->toBe($this->application->people->first()->id);
                expect($response->json('applicationGuid'))->toBe($this->application->guid);
                expect($response)->toHaveDataStructure(PersonData::class);
            });
    });

    it('returns when the person is a sole trader', function () {
        $this->application->people->first()->update([
            'is_sole_trader' => true,
        ]);

        getJson(
            route('api.v2.applications.forms.people.show', [
                'application' => $this->application,
                'person' => $this->application->people->first()->id,
            ]),
            $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(function ($response) {
                expect($response->json())
                    ->id->toBe($this->application->people->first()->id)
                    ->applicationGuid->toBe($this->application->guid)
                    ->personalDetails->isSoleTrader->toBeTrue();
            });
    });

    it('returns available equifax reports where appropriate', function (Application $application, array $expectedReports): void {
        getJson(
            route('api.v2.applications.forms.people.show', [
                'application' => $application,
                'person' => $application->people->first()->id,
            ]),
            $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json('availableReports'))
                ->toMatchArray($expectedReports)
            );
    })->with([
        'Individual Application for Business Use' => [
            fn () => Application::factory()->commercialIndividual()->create([
                'owner_user_id' => $this->actor->id,
                'group_id' => $this->actor->defaultGroup->id,
            ]),
            fn () => [
                ProductData::fromProduct(Product::EquifaxApply)->toArray(),
                ProductData::fromProduct(Product::EquifaxCommercialApply)->toArray(),
            ],
        ],
        'Individual Application not for Business Use' => [
            fn () => Application::factory()->consumerIndividual()->create([
                'owner_user_id' => $this->actor->id,
                'group_id' => $this->actor->defaultGroup->id,
            ]),
            fn () => [
                ProductData::fromProduct(Product::EquifaxApply)->toArray(),
            ],
        ],
        'Person on Business Application' => [
            fn (): Application => Application::factory()->commercialEntity()->create([
                'owner_user_id' => $this->actor->id,
                'group_id' => $this->actor->defaultGroup->id,
            ]),
            fn () => [
                ProductData::fromProduct(Product::EquifaxApply)->toArray(),
                ProductData::fromProduct(Product::EquifaxCommercialApply)->toArray(),
            ],
        ],
        'Person on Commercial Application' => [
            fn () => Application::factory()->commercialEntity()->commercialLending()->create([
                'owner_user_id' => $this->actor->id,
                'group_id' => $this->actor->defaultGroup->id,
            ]),
            fn () => [
                ProductData::fromProduct(Product::EquifaxApply)->toArray(),
                ProductData::fromProduct(Product::EquifaxCommercialApply)->toArray(),
            ],
        ],
    ]);
});
