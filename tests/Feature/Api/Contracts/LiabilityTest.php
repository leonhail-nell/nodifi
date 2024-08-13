<?php

namespace Tests\Feature\Api\Contracts;

use App\Models\Application\Liability;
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

it('can list liability resource', function (): void {
    Liability::factory()->times(20)->create();

    $this
        ->withResourceType('liabilities')
        ->doSearch()
        ->assertOk()
        ->assertJsonSchema('schemas/liability.index.json');
});

it('can show liability resource', function (): void {
    /** @var \App\Models\Application\Liability */
    $liability = Liability::factory()->create();

    $this
        ->withResourceType('liabilities')
        ->doRead($liability->getKey())
        ->assertOk()
        ->assertFetchedOne($liability)
        ->assertJsonSchema('schemas/liability.show.json');
});

it('sets valid financial institution enum values', function (?string $financialInstitution): void {
    /** @var \App\Models\Application\Liability */
    $liability = Liability::factory()->withApplication()->create([
        'financial_institution' => $financialInstitution,
        'other_institution' => null,
    ]);

    $this
        ->withResourceType('liabilities')
        ->doRead($liability->getKey())
        ->assertOk()
        ->assertFetchedOne($liability)
        ->assertJsonSchema('schemas/liability.show.json');
})->with('financialInstitutionDataProvider');

it('sets valid mortgage structure enum values', function (?string $mortgageStructure): void {
    /** @var \App\Models\Application\Liability */
    $liability = Liability::factory()->withApplication()->create([
        'mortgage_structure' => $mortgageStructure,
    ]);

    $this
        ->withResourceType('liabilities')
        ->doRead($liability->getKey())
        ->assertOk()
        ->assertFetchedOne($liability)
        ->assertJsonSchema('schemas/liability.show.json');
})->with('mortgageStructureDataProvider');

dataset('mortgageStructureDataProvider', function () {
    yield 'Variable' => ['Variable'];

    yield 'Fixed' => ['Fixed'];

    yield 'Fixed/Variable' => ['Fixed/Variable'];

    yield 'Total Term' => ['Total Term'];

    yield 'Null' => [null];
});

dataset('financialInstitutionDataProvider', function () {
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
