<?php

declare(strict_types=1);

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Liability\General;
use App\Models\Application\Expense;
use App\Models\Application\Liability;
use Tests\Unit\Lenders\FinanceOne\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-FinanceOne', 'Lenders-FinanceOne-Mapping');

it('correctly maps general liability', function () {
    $person = $this->application->primaryApplicant();

    $person->liabilities()->delete();

    $liability = $person->liabilities()->save(
        Liability::factory()->mortgageOwner()->create()
    );

    // Expenses
    $expense = $person->expenses()->save(
        Expense::factory()->mortgageOwner()->create()
    );

    $this->application->expenses()->save($expense);

    $liability->expenses()->save($expense);

    expect(
        General::fromLiability($this->application->primaryApplicant()->liabilities->first())->toArray()
    )->toMatchSnapshot();
});

it('returns  n a if residential status is null', function () {
    $person = $this->application->primaryApplicant();

    $person->liabilities()->delete();

    $liability = $person->liabilities()->save(
        Liability::factory()->mortgageOwner()->create([
            'financial_institution' => null,
        ])
    );

    // Expenses
    $expense = $person->expenses()->save(
        Expense::factory()->mortgageOwner()->create()
    );
    $this->application->expenses()->save($expense);
    $liability->expenses()->save($expense);

    expect(General::fromLiability($this->application->primaryApplicant()->liabilities->first())->toArray()['owedTo'])->toBe('N/A');
});

it('returns correct residential status if not null', function () {
    $person = $this->application->primaryApplicant();

    $person->liabilities()->delete();

    $liability = $person->liabilities()->save(
        Liability::factory()->mortgageOwner()->create([
            'financial_institution' => 'ANZ',
        ])
    );

    // Expenses
    $expense = $person->expenses()->save(
        Expense::factory()->mortgageOwner()->create()
    );
    $this->application->expenses()->save($expense);
    $liability->expenses()->save($expense);

    expect(General::fromLiability($this->application->primaryApplicant()->liabilities->first())->toArray()['owedTo'])->toBe('ANZ');
});

it('maps buy now pay later to other liability', function () {
    $person = $this->application->primaryApplicant();

    $person->liabilities()->delete();

    $person->liabilities()->save(
        Liability::factory()->buyNowPayLater()->create()
    );

    expect(General::fromLiability($this->application->primaryApplicant()->liabilities->first())->toArray()['type'])->toBe('other_liability');
});
