<?php

namespace Tests\Feature\Api\Contracts;

use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use PHPUnit\Framework\AssertionFailedError;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class LoanTest extends TenantedTestCase
{
    use MakesJsonApiRequests;

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->resolveActor('admin'));
    }

    /** @test */
    public function it_returns_an_individual_loan()
    {
        /* @var \App\Models\Application\Loan $loan */
        $loan = FactoryHelpers::factory('loans')->state('with-application')->create();
        $this
            ->withResourceType('loans')
            ->doRead($loan->getKey())
            ->assertOk()
            ->assertFetchedOne($loan)
            ->assertJsonSchema('schemas/loan.show.json');
    }

    /**
     * @test
     * @dataProvider loanLoanTypesProvider
     */
    public function it_sets_valid_loan_type_enum_values(?string $loanType)
    {
        /* @var \App\Models\Application\Loan $loan */
        $loan = FactoryHelpers::factory('loans')->state('with-application')->create([
            'loan_type' => $loanType
        ]);

        $this
            ->withResourceType('loans')
            ->doRead($loan->getKey())
            ->assertOk()
            ->assertFetchedOne($loan)
            ->assertJsonSchema('schemas/loan.show.json');
    }

    /**
     * @test
     * @dataProvider loanFinanceForBusinessPurposesProvider
     */
    public function it_sets_valid_finance_for_business_purposes_enum_values(?string $ffbp)
    {
        /* @var \App\Models\Application\Loan $loan */
        $loan = FactoryHelpers::factory('loans')->state('with-application')->create([
            'finance_for_business_purposes' => $ffbp
        ]);

        $this
            ->withResourceType('loans')
            ->doRead($loan->getKey())
            ->assertOk()
            ->assertFetchedOne($loan)
            ->assertJsonSchema('schemas/loan.show.json');
    }

    /**
     * @test
     * @dataProvider loanLeadPurposeProvider
     */
    public function it_sets_valid_lead_purpose_enum_values(?string $leadPurpose)
    {
        /* @var \App\Models\Application\Loan $loan */
        $loan = FactoryHelpers::factory('loans')->state('with-application')->create([
            'lead_purpose' => $leadPurpose
        ]);

        $this
            ->withResourceType('loans')
            ->doRead($loan->getKey())
            ->assertOk()
            ->assertFetchedOne($loan)
            ->assertJsonSchema('schemas/loan.show.json');
    }

    public function loanLoanTypesProvider(): iterable
    {
        yield 'Asset Finance' => ['Asset Finance'];
        yield 'Property Finance' => ['Property Finance'];
        yield 'Unsecured' => ['Unsecured'];
        yield 'Novated Lease' => ['Novated Lease'];
        yield 'Null' => [null];
    }

    public function loanFinanceForBusinessPurposesProvider(): iterable
    {
        yield 'Yes' => ['Yes'];
        yield 'No' => ['No'];
        yield 'Null' => [null];
    }

    public function loanLeadPurposeProvider(): iterable
    {
        yield 'Car Loan' => ['Car Loan'];
        yield 'Bike Loan' => ['Bike Loan'];
        yield 'Agricultural Machinery Loan' => ['Agricultural Machinery Loan'];
        yield 'Boat Loan' => ['Boat Loan'];
        yield 'Business Funding' => ['Business Funding'];
        yield 'Caravan Loan' => ['Caravan Loan'];
        yield 'Equipment Loan' => ['Equipment Loan'];
        yield 'Heavy Vehicle Loan' => ['Heavy Vehicle Loan'];
        yield 'Other Loan' => ['Other Loan'];
        yield 'Personal Loan' => ['Personal Loan'];
        yield 'Property Loan' => ['Property Loan'];
        yield 'Yellow Goods Loan' => ['Yellow Goods Loan'];
        yield 'Superannuation' => ['Superannuation'];
        yield 'Self-Managed Super' => ['Self-Managed Super'];
        yield 'Risk Insurance' => ['Risk Insurance'];
        yield 'Share Trading' => ['Share Trading'];
        yield 'WorkCover' => ['WorkCover'];
        yield 'Age Care' => ['Age Care'];
        yield 'Retirement Planning' => ['Retirement Planning'];
        yield 'Investment Strategies' => ['Investment Strategies'];
        yield 'Company Establishment/Structuring' => ['Company Establishment/Structuring'];
        yield 'Social Security (Centrelink)' => ['Social Security (Centrelink)'];
        yield 'Other' => ['Other'];
        yield 'Manual Clone' => ['Manual Clone'];
        yield 'Null' => [null];
    }
    
}
