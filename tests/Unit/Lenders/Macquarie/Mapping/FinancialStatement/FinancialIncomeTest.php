<?php

declare(strict_types=1);

use App\Lenders\Integrations\Macquarie\DataTransferObjects\Applicant\FinancialStatement\FinancialIncome;
use App\Nodifi\Enum\Values\ApplicationType;
use Tests\Unit\Lenders\Macquarie\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Mapping', 'Lenders-Submission', 'Lenders-Macquarie', 'Lenders-Macquarie-Mapping');

it('correctly maps income', function () {
    expect(FinancialIncome::fromPerson($this->application->getPrimaryPerson())->toArray())->toMatchSnapshot();
});

it('returns spouse income for spouse', function () {
    $this->application->calculation->forceFill([
        'application_type' => (string) ApplicationType::consumerIndividualNonBorrowingSpouse(),
    ])->save();

    $financialIncome = FinancialIncome::fromPerson($this->application->getPrimaryPerson())->toArray();

    expect($financialIncome['spouse_gross_income'])->not->toBeNull();
    expect($financialIncome['spouse_net_income'])->not->toBeNull();
});

it('returns null spouse income for primary applicant', function () {
    $financialIncome = FinancialIncome::fromPerson($this->application->getPrimaryPerson())->toArray();

    expect($financialIncome['spouse_gross_income'])->toBe('0.00');
    expect($financialIncome['spouse_net_income'])->toBe('0.00');
});
