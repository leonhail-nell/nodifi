<?php

declare(strict_types=1);

use App\Equifax\Controllers\GetOrganisationsController;
use App\Equifax\Enums\OrganisationSearchMethod;
use App\Equifax\OrganisationIdentification\DTO\OrganisationData;
use App\Equifax\OrganisationIdentification\SaloonRequests\OrganisationIdentificationRequest;
use App\User;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('Equifax');

describe(GetOrganisationsController::class, function () {
    it('authenticates the endpoint', function () {
        getJson(route('api.v2.equifax-reports.organisations.index'))
            ->assertUnauthorized();
    });

    it('prevents access to the endpoint if user does not have equifax access', function () {
        Passport::actingAs(User::factory()->active()->withDefaultGroup([
            'settings' => [
                'canUseEquifax' => false,
            ],
        ])->create());

        getJson(
            uri: route('api.v2.equifax-reports.organisations.index', [
                'searchMethod' => OrganisationSearchMethod::EntityName->value,
                'searchValue' => 'test entity name',
            ]),
        )->assertForbidden();
    });

    it('returns correct DTO collection when user has correct access with acn present', function () {
        Saloon::fake([
            OrganisationIdentificationRequest::class => MockResponse::fixture('equifax/organisation-identification/response'),
        ]);

        Passport::actingAs(User::factory()->active()->withDefaultGroup([
            'settings' => [
                'canUseEquifax' => true,
            ],
        ])->create());

        getJson(
            uri: route('api.v2.equifax-reports.organisations.index', [
                'searchMethod' => OrganisationSearchMethod::EntityName->value,
                'searchValue' => 'Computer',
            ]),
        )->assertOk()
            ->tap(
                fn (TestResponse $response) => expect($response->json())
                    ->toHaveCount(7)
                    ->and($response)
                    ->toHaveDataStructureInCollection(OrganisationData::class)
            );
    });

    it('validated the ACN request correctly', function () {
        Passport::actingAs(User::factory()->active()->withDefaultGroup([
            'settings' => [
                'canUseEquifax' => true,
            ],
        ])->create());

        getJson(
            uri: route('api.v2.equifax-reports.organisations.index', [
                'searchMethod' => OrganisationSearchMethod::Acn->value,
                'searchValue' => '123456789',
            ]),
        )
            ->assertUnprocessable()
            ->assertValidationFields('searchValue');

        Saloon::assertNotSent(OrganisationIdentificationRequest::class);
    });

    it('validated the ABN request correctly', function () {
        Passport::actingAs(User::factory()->active()->withDefaultGroup([
            'settings' => [
                'canUseEquifax' => true,
            ],
        ])->create());

        getJson(
            uri: route('api.v2.equifax-reports.organisations.index', [
                'searchMethod' => OrganisationSearchMethod::Abn->value,
                'searchValue' => '12345678910',
            ]),
        )
            ->assertUnprocessable()
            ->assertValidationFields('searchValue');

        Saloon::assertNotSent(OrganisationIdentificationRequest::class);
    });

    it('validated the Entity request correctly', function () {
        Passport::actingAs(User::factory()->active()->withDefaultGroup([
            'settings' => [
                'canUseEquifax' => true,
            ],
        ])->create());

        getJson(
            uri: route('api.v2.equifax-reports.organisations.index', [
                'searchMethod' => OrganisationSearchMethod::EntityName->value,
                'searchValue' => 'This is 72 characters long and should no be valid according to the rules of this request and the Equifax API',
            ]),
        )
            ->assertUnprocessable()
            ->assertValidationFields('searchValue');

        Saloon::assertNotSent(OrganisationIdentificationRequest::class);
    });

    it('returns correct DTO collection with a unique generated id for each item', function () {
        Saloon::fake([
            OrganisationIdentificationRequest::class => MockResponse::fixture('equifax/organisation-identification/response'),
        ]);

        Passport::actingAs(User::factory()->active()->withDefaultGroup([
            'settings' => [
                'canUseEquifax' => true,
            ],
        ])->create());

        getJson(
            uri: route('api.v2.equifax-reports.organisations.index', [
                'searchMethod' => OrganisationSearchMethod::EntityName->value,
                'searchValue' => 'Computer',
            ]),
        )->assertOk()
            ->tap(
                fn (TestResponse $response) => expect($response->json())
                    ->toHaveCount(7)
                    ->and(collect($response->json()))
                    ->pluck('id')->unique()->count()->toBe(7)
                    ->and($response)
                    ->toHaveDataStructureInCollection(OrganisationData::class)
            );
    });
});
