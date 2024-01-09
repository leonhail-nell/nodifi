<?php

declare(strict_types=1);

use App\Lenders\Integrations\Macquarie\DataTransferObjects\Applicant\FinancialStatement;
use App\Nodifi\Enum\Values\ApplicationType;
use Tests\Unit\Lenders\Macquarie\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Mapping', 'Lenders-Submission', 'Lenders-Macquarie', 'Lenders-Macquarie-Mapping');

it('correctly maps individual applicant', function () {
    $this->application->calculation->forceFill([
        'application_type' => (string) ApplicationType::consumerIndividual(),
    ])->save();

    $financialStatement = FinancialStatement::fromModel($this->application->getPrimaryPerson())->toArray();
    expect($financialStatement['financial_expense'])->not->toBeNull();
    expect($financialStatement['financial_income'])->not->toBeNull();
    expect($financialStatement['financial_assets'])->not->toBeNull();
    expect($financialStatement['financial_liabilities'])->not->toBeNull();
    expect($financialStatement)->toMatchSnapshot();
});

it('returns financial income only if non primary applicant', function () {
    $financialStatement = FinancialStatement::fromModel($this->application->people->filter->isNonPrimaryApplicant()->first())->toArray();

    expect($financialStatement['financial_income'])->not->toBeNull();
    expect($financialStatement['financial_expense'])->toBeNull();
    expect($financialStatement['financial_assets'])->toBeNull();
    expect($financialStatement['financial_liabilities'])->toBeNull();
});
