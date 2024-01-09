<?php

declare(strict_types=1);

use App\Lenders\Integrations\Macquarie\DataTransferObjects\Applicant\FinancialStatement\FinancialExpense;
use App\Lenders\Integrations\Macquarie\Enum\HouseholdReason;
use App\Nodifi\Enum\Values\ApplicationType;
use Tests\Unit\Lenders\Macquarie\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Mapping', 'Lenders-Submission', 'Lenders-Macquarie', 'Lenders-Macquarie-Mapping');

it('correctly maps expenses', function () {
    expect(FinancialExpense::fromPerson($this->application->getPrimaryPerson())->toArray())->toMatchSnapshot();
});

it('returns monthly rent if applicant is renting', function () {
    $this->application->getPrimaryPerson()->occupancies->first->isCurrent()->update([
        'residential_situation' => 'Renter - Agent',
        'residential_category' => 'Renting',
    ]);

    $financialExpense = FinancialExpense::fromPerson($this->application->getPrimaryPerson())->toArray();

    $this->assertNotSame('0.00', $financialExpense['monthly_rent_board']);
});

it('returns zero if occupancy is owned', function () {
    $financialExpense = FinancialExpense::fromPerson($this->application->getPrimaryPerson())->toArray();

    expect($financialExpense['monthly_rent_board'])->toBe('0.00');
});

it('returns true if nbs and has expense', function () {
    $this->application->calculation->forceFill([
        'application_type' => (string) ApplicationType::consumerIndividualNonBorrowingSpouse(),
    ])->save();

    $financialExpense = FinancialExpense::fromPerson($this->application->getPrimaryPerson())->toArray();

    expect($financialExpense['spouse_no_additional_expense_flag'])->toBeTrue();
});

it('correctly returns value of lender specific field', function () {
    $this->application->getPrimaryPerson()->expenses->filter->isLivingExpenses()->first()->update([
        'lender' => [
            'macquarie' => [
                'householdReason' => (string) HouseholdReason::seniorCitizen(),
            ],
        ],
    ]);

    $financialExpense = FinancialExpense::fromPerson($this->application->getPrimaryPerson())->toArray();

    expect($financialExpense['household_reason'])->toBe(HouseholdReason::seniorCitizen());
});
