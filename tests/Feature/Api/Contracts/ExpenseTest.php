<?php

namespace Tests\Feature\Api\Contracts;

use App\Models\Application\Expense;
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

it('returns the paginated list of expenses', function (): void {
    /** @var \App\Models\Application\Expense $expense */
    $expense = Expense::factory()->times(2)->create();

    $this
        ->withResourceType('expenses')
        ->doSearch()
        ->assertOk()
        ->assertFetchedMany($expense)
        ->assertJsonSchema('schemas/expense.index.json');
});

it('sets valid expense group enum values', function (?string $expenseGroup): void {
    /** @var \App\Models\Application\Expense $expense */
    $expense = Expense::factory()->create([
        'expense_group' => $expenseGroup,
    ]);

    $this
        ->withResourceType('expenses')
        ->doRead($expense->getKey())
        ->assertOk()
        ->assertFetchedOne($expense)
        ->assertJsonSchema('schemas/expense.show.json');
})->with('expenseGroupDataProvider');

it('sets valid payment frequency enum values', function (?string $paymentFrequency): void {
    /** @var \App\Models\Application\Expense $expense */
    $expense = Expense::factory()->create([
        'payment_frequency' => $paymentFrequency,
    ]);

    $this
        ->withResourceType('expenses')
        ->doRead($expense->getKey())
        ->assertOk()
        ->assertFetchedOne($expense)
        ->assertJsonSchema('schemas/expense.show.json');
})->with('paymentFrequencyDataProvider');

it('sets valid financial institution enum values', function (?string $financialInstitution): void {
    /** @var \App\Models\Application\Expense $expense */
    $expense = Expense::factory()->create([
        'financial_institution' => $financialInstitution,
    ]);

    $this
        ->withResourceType('expenses')
        ->doRead($expense->getKey())
        ->assertOk()
        ->assertFetchedOne($expense)
        ->assertJsonSchema('schemas/expense.show.json');
})->with('financialInstitutionDataProvider');

it('sets valid to be paid out enum values', function (?string $toBePaidOut): void {
    /** @var \App\Models\Application\Expense $expense */
    $expense = Expense::factory()->create([
        'to_be_paid_out' => $toBePaidOut,
    ]);

    $this
        ->withResourceType('expenses')
        ->doRead($expense->getKey())
        ->assertOk()
        ->assertFetchedOne($expense)
        ->assertJsonSchema('schemas/expense.show.json');
})->with('toBePaidOutDataProvider');

dataset('expenseGroupDataProvider', function () {
    yield 'Property Investment' => ['Property Investment'];

    yield 'Car & Asset Finance' => ['Car & Asset Finance'];

    yield 'Other Loans' => ['Other Loans'];

    yield 'Other Expense' => ['Other Expense'];

    yield 'Null' => [null];
});

dataset('paymentFrequencyDataProvider', function () {
    yield 'Daily' => ['Daily'];

    yield 'Weekly' => ['Weekly'];

    yield 'Fortnightly' => ['Fortnightly'];

    yield 'Monthly' => ['Monthly'];

    yield 'Quarterly' => ['Quarterly'];

    yield 'Half-Yearly' => ['Half-Yearly'];

    yield 'Annual' => ['Annual'];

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

dataset('toBePaidOutDataProvider', function () {
    yield 'Yes' => ['Yes'];

    yield 'No' => ['No'];

    yield 'Null' => [null];
});
