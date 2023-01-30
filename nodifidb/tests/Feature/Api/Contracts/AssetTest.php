<?php

namespace Tests\Feature\Api\Contracts;

use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class AssetTest extends TenantedTestCase
{
    use MakesJsonApiRequests;

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->resolveActor('admin'));
    }

    /** @test */
    public function it_returns_the_paginated_list_of_assets()
    {
        /** @var \App\Models\Application\Asset $asset */
        $asset = FactoryHelpers::factory('assets', 2)->create();

        $this
            ->withResourceType('assets')
            ->doSearch()
            ->assertOk()
            ->assertFetchedMany($asset)
            ->assertJsonSchema('schemas/asset.index.json');
    }

    /**
     * @test
     *
     * @dataProvider financialInstitutionProvider
     */
    public function it_sets_valid_financial_institution_enum_values(?string $financialInstitution)
    {
        /* @var \App\Models\Application\Asset $asset */
        $asset = FactoryHelpers::factory('assets')->create([
            'financial_institution' => $financialInstitution,
        ]);

        $this
            ->withResourceType('assets')
            ->doRead($asset->getKey())
            ->assertOk()
            ->assertFetchedOne($asset)
            ->assertJsonSchema('schemas/asset.show.json');
    }

    /**
     * @test
     *
     * @dataProvider booleanDataProvider
     */
    public function it_sets_valid_for_being_refinanced_enum_values(?string $boolean)
    {
        /* @var \App\Models\Application\Asset $asset */
        $asset = FactoryHelpers::factory('assets')->create([
            'being_refinanced' => $boolean,
        ]);

        $this
            ->withResourceType('assets')
            ->doRead($asset->getKey())
            ->assertOk()
            ->assertFetchedOne($asset)
            ->assertJsonSchema('schemas/asset.show.json');
    }

    /**
     * @test
     *
     * @dataProvider booleanDataProvider
     */
    public function it_sets_valid_for_being_sold_traded_enum_values(?string $boolean)
    {
        /* @var \App\Models\Application\Asset $asset */
        $asset = FactoryHelpers::factory('assets')->create([
            'being_sold_traded' => $boolean,
        ]);

        $this
            ->withResourceType('assets')
            ->doRead($asset->getKey())
            ->assertOk()
            ->assertFetchedOne($asset)
            ->assertJsonSchema('schemas/asset.show.json');
    }

    /**
     * @test
     *
     * @dataProvider booleanDataProvider
     */
    public function it_sets_valid_for_covered_by_insurance_enum_values(?string $boolean)
    {
        /* @var \App\Models\Application\Asset $asset */
        $asset = FactoryHelpers::factory('assets')->create([
            'covered_by_insurance' => $boolean,
        ]);

        $this
            ->withResourceType('assets')
            ->doRead($asset->getKey())
            ->assertOk()
            ->assertFetchedOne($asset)
            ->assertJsonSchema('schemas/asset.show.json');
    }

    public function financialInstitutionProvider(): iterable
    {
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
    }

    public function booleanDataProvider(): iterable
    {
        yield 'Yes' => ['Yes'];
        yield 'No' => ['No'];
        yield 'Null' => [null];
    }
}
