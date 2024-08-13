<?php

namespace Tests\Feature\Api\Contracts;

use App\Models\Application\Asset;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MakesJsonApiRequests::class,
)->group('Contract');

beforeEach(function () {
    Passport::actingAs($this->resolveActor('admin'));
});

it('returns the paginated list of assets', function (): void {
    /** @var \App\Models\Application\Asset $asset */
    $asset = Asset::factory()->times(2)->create();

    $this
        ->withResourceType('assets')
        ->doSearch()
        ->assertOk()
        ->assertFetchedMany($asset)
        ->assertJsonSchema('schemas/asset.index.json');
});

it('sets valid financial institution enum values', function (?string $financialInstitution): void {
    /** @var \App\Models\Application\Asset $asset */
    $asset = Asset::factory()->create([
        'financial_institution' => $financialInstitution,
    ]);

    $this
        ->withResourceType('assets')
        ->doRead($asset->getKey())
        ->assertOk()
        ->assertFetchedOne($asset)
        ->assertJsonSchema('schemas/asset.show.json');
})->with('financialInstitutionProvider');

it('sets valid for being refinanced enum values', function (?string $boolean): void {
    /** @var \App\Models\Application\Asset $asset */
    $asset = Asset::factory()->create([
        'being_refinanced' => $boolean,
    ]);

    $this
        ->withResourceType('assets')
        ->doRead($asset->getKey())
        ->assertOk()
        ->assertFetchedOne($asset)
        ->assertJsonSchema('schemas/asset.show.json');
})->with('booleanDataProvider');

it('sets valid for being sold traded enum values', function (?string $boolean): void {
    /** @var \App\Models\Application\Asset $asset */
    $asset = Asset::factory()->create([
        'being_sold_traded' => $boolean,
    ]);

    $this
        ->withResourceType('assets')
        ->doRead($asset->getKey())
        ->assertOk()
        ->assertFetchedOne($asset)
        ->assertJsonSchema('schemas/asset.show.json');
})->with('booleanDataProvider');

it('sets valid for covered by insurance enum values', function (?string $boolean): void {
    /** @var \App\Models\Application\Asset $asset */
    $asset = Asset::factory()->create([
        'covered_by_insurance' => $boolean,
    ]);

    $this
        ->withResourceType('assets')
        ->doRead($asset->getKey())
        ->assertOk()
        ->assertFetchedOne($asset)
        ->assertJsonSchema('schemas/asset.show.json');
})->with('booleanDataProvider');

dataset('financialInstitutionProvider', function () {
    yield 'AdelaideBank' => ['AdelaideBank'];

    yield 'Afterpay' => ['Afterpay'];

    yield 'AMP' => ['AMP'];

    yield 'AMS' => ['AMS'];

    yield 'ANZ' => ['ANZ'];

    yield 'AXA' => ['AXA'];

    yield 'Bank Of Melbourne' => ['Bank Of Melbourne'];

    yield 'Bank Of Queensland' => ['Bank Of Queensland'];

    yield 'Bank Of South Australia' => ['Bank Of South Australia'];

    yield 'BankWest' => ['BankWest'];

    yield 'Bluestone' => ['Bluestone'];

    yield 'Cash Converters' => ['Cash Converters'];

    yield 'CBA' => ['CBA'];

    yield 'Challenge Bank' => ['Challenge Bank'];

    yield 'Citibank' => ['Citibank'];

    yield 'Finance 1' => ['Finance 1'];

    yield 'Heritage' => ['Heritage'];

    yield 'Homeloans Ltd' => ['Homeloans Ltd'];

    yield 'Homeside' => ['Homeside'];

    yield 'HSBC' => ['HSBC'];

    yield 'ING' => ['ING'];

    yield 'Latitude' => ['Latitude'];

    yield 'Liberty' => ['Liberty'];

    yield 'Macquarie' => ['Macquarie'];

    yield 'Money 3' => ['Money 3'];

    yield 'NAB' => ['NAB'];

    yield 'Non-bank Lender' => ['Non-bank Lender'];

    yield 'Other' => ['Other'];

    yield 'Pepper' => ['Pepper'];

    yield 'Private Source' => ['Private Source'];

    yield 'RAMS' => ['RAMS'];

    yield 'Resimac' => ['Resimac'];

    yield 'St. George' => ['St. George'];

    yield 'Suncorp Metway' => ['Suncorp Metway'];

    yield 'The Rock' => ['The Rock'];

    yield 'Westpac' => ['Westpac'];

    yield 'Null' => [null];
});

dataset('booleanDataProvider', function () {
    yield 'Yes' => ['Yes'];

    yield 'No' => ['No'];

    yield 'Null' => [null];
});
