<?php

declare(strict_types=1);

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\HouseholdExpenses;
use App\Models\Application\Application;
use App\Models\Application\Expense;
use App\Models\Application\Person;
use Tests\Unit\Lenders\FinanceOne\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-FinanceOne', 'Lenders-FinanceOne-Mapping');

it('correctly maps household expenses', function () {
    expect(HouseholdExpenses::fromApplication($this->application)->toArray())->toMatchSnapshot();
});

it('will include living expense percentage if is shared', function () {
    /** @var \App\Models\Application\Application */
    $application = Application::factory()->create();

    // People
    $primary = $application->people()->save(
        Person::factory()->applicant()->create()
    );

    // People
    $secondary = $application->people()->save(
        Person::factory()->secondaryPerson()->create()
    );

    $expense = $primary->expenses()->save(
        Expense::factory()->livingExpenses()->create()
    );

    $secondary->expenses()->save($expense);

    $application->expenses()->save($expense);

    $houseHold = HouseholdExpenses::fromApplication($application)->toArray();

    expect($houseHold['sharesLivingExpenses'])->toBeTrue();
    expect($houseHold)->toHaveKey('livingExpensePercentage');
    expect($houseHold['livingExpensePercentage'])->toBe(50);
});

it('will exclude living expense percentage if not shared', function () {
    /** @var \App\Models\Application\Application */
    $application = Application::factory()->create();

    // People
    $primary = $application->people()->save(
        Person::factory()->applicant()->create()
    );

    $expense = $primary->expenses()->save(
        Expense::factory()->livingExpenses()->create()
    );

    $application->expenses()->save($expense);

    $houseHold = HouseholdExpenses::fromApplication($application)->toArray();

    expect($houseHold['sharesLivingExpenses'])->toBeFalse();
    $this->assertArrayNotHasKey('livingExpensePercentage', $houseHold);
});

it('maps the household expense even without living expenses', function () {
    /** @var \App\Models\Application\Application */
    $application = Application::factory()->create();

    $primary = $application->people()->save(
        Person::factory()->applicant()->create()
    );

    $primary->expenses()->save(
        Expense::factory()->mortgageInvestment()->create()
    );

    expect($application->expenses->first->isLivingExpenses())->toBeEmpty();
    expect(HouseholdExpenses::fromApplication($application)->toArray()['livingExpenses'])->toEqual('0.00');
});
