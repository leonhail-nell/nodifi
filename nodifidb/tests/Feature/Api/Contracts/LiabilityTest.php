<?php

namespace Tests\Feature\Api\Contracts;

use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class LiabilityTest extends TenantedTestCase
{
    use MakesJsonApiRequests;

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->resolveActor('admin'));
    }

    /** @test */
    public function it_can_list_liability_resource()
    {
        FactoryHelpers::factory('liabilities')->times(20)->create();

        $this
            ->withResourceType('liabilities')
            ->doSearch()
            ->assertOk()
            ->assertJsonSchema('schemas/liability.index.json');
    }

    /** @test */
    public function it_can_show_liability_resource()
    {
        /** @var \App\Models\Application\Liability */
        $liability = FactoryHelpers::factory('liabilities')->create();

        $this
            ->withResourceType('liabilities')
            ->doRead($liability->getKey())
            ->assertOk()
            ->assertFetchedOne($liability)
            ->assertJsonSchema('schemas/liability.show.json');
    }

    /**
     * @test
     *
     * @dataProvider financialInstitutionDataProvider
     */
    public function it_sets_valid_financial_institution_enum_values(?string $financialInstitution)
    {
        /** @var \App\Models\Application\Liability */
        $liability = FactoryHelpers::factory('liabilities')->state('with-application')->create([
            'financial_institution' => $financialInstitution,
        ]);

        $this
            ->withResourceType('liabilities')
            ->doRead($liability->getKey())
            ->assertOk()
            ->assertFetchedOne($liability)
            ->assertJsonSchema('schemas/liability.show.json');
    }

    /**
     * @test
     *
     * @dataProvider mortgageStructureDataProvider
     */
    public function it_sets_valid_mortgage_structure_enum_values(?string $mortgageStructure)
    {
        /** @var \App\Models\Application\Liability */
        $liability = FactoryHelpers::factory('liabilities')->state('with-application')->create([
            'mortgage_structure' => $mortgageStructure,
        ]);

        $this
            ->withResourceType('liabilities')
            ->doRead($liability->getKey())
            ->assertOk()
            ->assertFetchedOne($liability)
            ->assertJsonSchema('schemas/liability.show.json');
    }

    public function mortgageStructureDataProvider(): iterable
    {
        yield 'Variable' => ['Variable'];
        yield 'Fixed' => ['Fixed'];
        yield 'Fixed/Variable' => ['Fixed/Variable'];
        yield 'Total Term' => ['Total Term'];
        yield 'Null' => [null];
    }

    public function financialInstitutionDataProvider(): iterable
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
}
