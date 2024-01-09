<?php

declare(strict_types=1);

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Liability\CreditFacilities;
use App\Models\Application\Expense;
use App\Models\Application\Liability;
use Tests\Unit\Lenders\FinanceOne\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-FinanceOne', 'Lenders-FinanceOne-Mapping');

it('correctly maps credit facility liability', function () {
    $person = $this->application->primaryApplicant();

    $person->liabilities()->delete();

    $liability = $person->liabilities()->save(
        Liability::factory()->creditCard()->create()
    );

    // Expenses
    $expense = $person->expenses()->save(
        Expense::factory()->creditCard()->create()
    );

    $this->application->expenses()->save($expense);

    $liability->expenses()->save($expense);

    expect(
        CreditFacilities::fromLiability($this->application->primaryApplicant()->liabilities->first())->toArray()
    )->toMatchSnapshot();
});
