<?php

declare(strict_types=1);

use App\ApplicationForms\AssetsAndLiabilities\Data\Responses\AssetFormData;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Business;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\FinancialInstitution;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

it('returns an asset', function () {
    $application = Application::factory()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    $asset = $application->assets()->save(Asset::factory()->create([
        'kind_id' => (string) Kinds\Asset::cashInBank(),
        'asset_value' => 123.45,
        'financial_institution' => (string) FinancialInstitution::CBA(),
        'other_institution' => 'Bank of Haydn',
        'asset_description' => 'There is some cash in this bank.',
    ]));

    $asset->people()->saveMany([
        $person1 = Person::factory()->create(),
        $person2 = Person::factory()->create(),
    ]);

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.forms.assets-liabilities.assets.show', [
        'application' => $application->guid,
        'asset' => $asset->id,
    ]))
        ->assertOk()
        ->tap(function (TestResponse $response) use ($asset, $person1, $person2) {
            expect($response)->toHaveDataStructure(AssetFormData::class);

            expect($response->json())
                ->id->toBe($asset->id)
                ->kind->toBe((string) Kinds\Asset::cashInBank())
                ->value->value->toBe('123.45')
                ->financialInstitution->toBe((string) FinancialInstitution::CBA())
                ->otherInstitution->toBe('Bank of Haydn')
                ->description->toBe('There is some cash in this bank.')
                ->assignedTo->toEqualCanonicalizing([
                    $person1->id,
                    $person2->id,
                ]);
        });
});

it('returns an asset for business', function () {
    $application = Application::factory()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    $asset = $application->assets()->save(Asset::factory()->create([
        'kind_id' => (string) Kinds\Asset::cashInBank(),
        'asset_value' => 123.45,
        'financial_institution' => (string) FinancialInstitution::CBA(),
        'other_institution' => 'Bank of Haydn',
        'asset_description' => 'There is some cash in this bank.',
    ]));

    $asset->businesses()->saveMany([
        $business1 = Business::factory()->create(),
    ]);

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.forms.assets-liabilities.assets.show', [
        'application' => $application->guid,
        'asset' => $asset->id,
    ]))
        ->assertOk()
        ->tap(function (TestResponse $response) use ($asset, $business1) {
            expect($response)->toHaveDataStructure(AssetFormData::class);

            expect($response->json())
                ->id->toBe($asset->id)
                ->kind->toBe((string) Kinds\Asset::cashInBank())
                ->value->value->toBe('123.45')
                ->financialInstitution->toBe((string) FinancialInstitution::CBA())
                ->otherInstitution->toBe('Bank of Haydn')
                ->description->toBe('There is some cash in this bank.')
                ->assignedTo->toEqualCanonicalizing([
                    $business1->id,
                ]);
        });
});

it('returns an asset with nulls', function () {
    $application = Application::factory()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    $asset = $application->assets()->save(Asset::factory()->create([
        'kind_id' => (string) Kinds\Asset::cashInBank(),
        'asset_value' => null,
        'financial_institution' => null,
        'other_institution' => null,
        'asset_description' => null,
    ]));

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.forms.assets-liabilities.assets.show', [
        'application' => $application->guid,
        'asset' => $asset->id,
    ]))
        ->assertOk()
        ->tap(function (TestResponse $response) {
            expect($response)->toHaveDataStructure(AssetFormData::class);

            expect($response->json())
                ->kind->toBe((string) Kinds\Asset::cashInBank())
                ->value->value->toBe('0.00')
                ->financialInstitution->toBeNull()
                ->otherInstitution->toBe('')
                ->description->toBe('')
                ->assignedTo->toEqualCanonicalizing([]);
        });
});
