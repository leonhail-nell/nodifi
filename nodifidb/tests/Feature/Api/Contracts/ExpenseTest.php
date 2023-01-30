<?php

namespace Tests\Feature\Api\Contracts;

use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class ExpenseTest extends TenantedTestCase
{
    use MakesJsonApiRequests;

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->resolveActor('admin'));
    }

    /** @test */
    public function it_returns_the_paginated_list_of_expenses()
    {
        /** @var \App\Models\Application\Expense $expense */
        $expense = FactoryHelpers::factory('expenses', 2)->create();

        $this
            ->withResourceType('expenses')
            ->doSearch()
            ->assertOk()
            ->assertFetchedMany($expense)
            ->assertJsonSchema('schemas/expense.index.json');
    }

    /**
     * @test
     *
     * @dataProvider expenseGroupDataProvider
     */
    public function it_sets_valid_expense_group_enum_values(?string $expenseGroup)
    {
        /* @var \App\Models\Application\Expense $expense */
        $expense = FactoryHelpers::factory('expenses')->create([
            'expense_group' => $expenseGroup,
        ]);

        $this
            ->withResourceType('expenses')
            ->doRead($expense->getKey())
            ->assertOk()
            ->assertFetchedOne($expense)
            ->assertJsonSchema('schemas/expense.show.json');
    }

    /**
     * @test
     *
     * @dataProvider paymentFrequencyDataProvider
     */
    public function it_sets_valid_payment_frequency_enum_values(?string $paymentFrequency)
    {
        /* @var \App\Models\Application\Expense $expense */
        $expense = FactoryHelpers::factory('expenses')->create([
            'payment_frequency' => $paymentFrequency,
        ]);

        $this
            ->withResourceType('expenses')
            ->doRead($expense->getKey())
            ->assertOk()
            ->assertFetchedOne($expense)
            ->assertJsonSchema('schemas/expense.show.json');
    }

    /**
     * @test
     *
     * @dataProvider financialInstitutionDataProvider
     */
    public function it_sets_valid_financial_institution_enum_values(?string $financialInstitution)
    {
        /* @var \App\Models\Application\Expense $expense */
        $expense = FactoryHelpers::factory('expenses')->create([
            'financial_institution' => $financialInstitution,
        ]);

        $this
            ->withResourceType('expenses')
            ->doRead($expense->getKey())
            ->assertOk()
            ->assertFetchedOne($expense)
            ->assertJsonSchema('schemas/expense.show.json');
    }

    /**
     * @test
     *
     * @dataProvider toBePaidOutDataProvider
     */
    public function it_sets_valid_to_be_paid_out_enum_values(?string $toBePaidOut)
    {
        /* @var \App\Models\Application\Expense $expense */
        $expense = FactoryHelpers::factory('expenses')->create([
            'to_be_paid_out' => $toBePaidOut,
        ]);

        $this
            ->withResourceType('expenses')
            ->doRead($expense->getKey())
            ->assertOk()
            ->assertFetchedOne($expense)
            ->assertJsonSchema('schemas/expense.show.json');
    }

    public function expenseGroupDataProvider(): iterable
    {
        yield 'Property Investment' => ['Property Investment'];
        yield 'Car & Asset Finance' => ['Car & Asset Finance'];
        yield 'Other Loans' => ['Other Loans'];
        yield 'Other Expense' => ['Other Expense'];
        yield 'Null' => [null];
    }

    public function paymentFrequencyDataProvider(): iterable
    {
        yield 'Daily' => ['Daily'];
        yield 'Weekly' => ['Weekly'];
        yield 'Fortnightly' => ['Fortnightly'];
        yield 'Monthly' => ['Monthly'];
        yield 'Quarterly' => ['Quarterly'];
        yield 'Half-Yearly' => ['Half-Yearly'];
        yield 'Annual' => ['Annual'];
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

    public function toBePaidOutDataProvider(): iterable
    {
        yield 'Yes' => ['Yes'];
        yield 'No' => ['No'];
        yield 'Null' => [null];
    }
}
