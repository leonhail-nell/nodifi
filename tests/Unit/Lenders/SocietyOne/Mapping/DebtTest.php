<?php

declare(strict_types=1);

use App\Lenders\Integrations\SocietyOne\DataTransferObjects\Debt;
use App\Lenders\Integrations\SocietyOne\Enum\DebtRepaymentFrequency;
use App\Models\Application\Expense;
use App\Models\Application\Liability;
use App\Nodifi\Enum\Kinds\Liability as LiabilityKind;
use App\Nodifi\Enum\Values\Frequency;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\Unit\Lenders\SocietyOne\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-SocietyOne', 'Lenders-SocietyOne-Mapping');

it('correct sets dept repayment frequency', function (string $frequency) {
    $liability = $this->application->getPrimaryPerson()->liabilities()->save(
        Liability::factory()->mortgageInvestment()->create()
    );

    $liability->expenses()->save(
        Expense::factory()->mortgageInvestment()->create([
            'payment_frequency' => (string) Frequency::$frequency(),
        ])
    );

    $debt = Debt::fromModel($liability);

    expect($debt->repaymentFrequency)->toBeInstanceOf(DebtRepaymentFrequency::class);
    EnumAssertions::assertSameEnum(DebtRepaymentFrequency::$frequency(), $debt->repaymentFrequency);
})->with('frequencyProvider');

it('correctly sets financial institution', function (string $liabilityKind, string $expectedDebtType, ?string $financialInsitution, ?string $expectedFinancialInsitution) {
    $this->application->getPrimaryPerson()->liabilities()->delete();
    $liability = $this->application->getPrimaryPerson()->liabilities()->save(
        Liability::factory()->create([
            'kind_id' => (string) LiabilityKind::$liabilityKind(),
            'financial_institution' => $financialInsitution,
        ])
    );

    if (is_null($financialInsitution)) {
        $liability->expenses()->save(
            Expense::factory()->otherExpense()->create()
        );
    } else {
        $liability->expenses()->save(
            Expense::factory()->$liabilityKind()->create()
        );
    }

    $debt = Debt::fromModel($liability);

    expect((string) $debt->type)->toBe($expectedDebtType);
    expect($debt->financialInstitution)->toBe($expectedFinancialInsitution);
})->with('debtTypeProvider');

dataset('frequencyProvider', function () {
    return [
        'Weekly' => ['weekly'],
        'Fortnightly' => ['fortnightly'],
        'Monthly' => ['monthly'],
    ];
});

dataset('debtTypeProvider', function () {
    return [
        'Mortgage Investment' => ['mortgageInvestment', 'Mortgage', 'Resimac', 'Resimac'],
        'Credit Card' => ['creditCard', 'Credit Card/Overdraft', 'ANZ', 'ANZ'],
        'Unsecured Personal Loan' => ['unsecuredPersonalLoan', 'Personal loan/Car loan', 'Citi Bank', 'Citi Bank'],
        'Outstanding Taxation' => ['outstandingTaxation', 'Personal loan/Car loan', null, 'Outstanding Taxation'],
        'HECS-HELP' => ['HECSHELP', 'Personal loan/Car loan', null, 'HECS-HELP'],
    ];
});
