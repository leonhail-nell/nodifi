<?php

declare(strict_types=1);

use App\Data\Applications\TotalExpensesData;
use App\Data\Applications\TotalIncomesData;
use App\Enablement\Data\Responses\ServicingDetailsData;
use App\Models\Application\Application;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Enablement');

beforeEach(function () {
    $this->application = Application::factory()->consumerJoint()->create();
});

it('returns servicing details data correctly', function () {
    expect($dto = ServicingDetailsData::fromApplication($this->application))
        ->toBeInstanceOf(ServicingDetailsData::class)
        ->surplus->toDecimal()->toBe('137781.00')
        ->commitment->toDecimal()->toBe('29000.00')
        ->incomes->toHaveCount(2)
        ->totalMonthlyIncome->toDecimal()->toBe('186641.00')
        ->and($dto->incomes->first())
        ->name->not->toBeNull()
        ->totalIncomesData->toBeInstanceOf(TotalIncomesData::class)
        ->totalIncomesData->totalPrimaryIncome->value->toBe('119442.00')
        ->totalIncomesData->totalSecondaryIncome->value->toBe('266.50')
        ->totalIncomesData->totalIncome->value->toBe('119708.50')
        ->and($dto->incomes->last())
        ->name->not->toBeNull()
        ->totalIncomesData->toBeInstanceOf(TotalIncomesData::class)
        ->totalIncomesData->totalPrimaryIncome->value->toBe('12345.00')
        ->totalIncomesData->totalSecondaryIncome->value->toBe('54587.50')
        ->totalIncomesData->totalIncome->value->toBe('66932.50')
        ->and($dto)
        ->totalExpenses->toBeInstanceOf(TotalExpensesData::class);
});

it('returns an empty data if people has no orphan', function () {
    $primaryApplicant = $this->application->people->first();
    $primaryApplicant->parentParts()->delete();

    $secondaryApplicant = $this->application->people->last();
    $secondaryApplicant->parentParts()->delete();

    expect($primaryApplicant->isOrphan())->toBeTrue();
    expect($secondaryApplicant->isOrphan())->toBeTrue();

    expect($dto = ServicingDetailsData::fromApplication($this->application))
        ->toBeInstanceOf(ServicingDetailsData::class)
        ->incomes->toHaveCount(0)
        ->totalMonthlyIncome->toDecimal()->toBe('0.00');
});

it('returns the living expenses correctly', function () {
    expect($dto = ServicingDetailsData::fromApplication($this->application))
        ->toBeInstanceOf(ServicingDetailsData::class)
        ->and($dto->totalExpenses)
        ->toBeInstanceOf(TotalExpensesData::class)
        ->foodAndClothing->value->toBe('100.00')
        ->transport->value->toBe('100.00')
        ->utilitiesAndRates->value->toBe('100.00')
        ->lifestyle->value->toBe('100.00')
        ->tvAndComminications->value->toBe('100.00')
        ->childCareFees->value->toBe('100.00')
        ->familyExpenses->value->toBe('100.00')
        ->insurance->value->toBe('100.00')
        ->education->value->toBe('100.00')
        ->otherLivingExpenses->value->toBe('100.00')
        ->rentAndBoard->value->toBe('0.00')
        ->propertyLoans->value->toBe('8666.67')
        ->assetLoans->value->toBe('0.00')
        ->unsecuredLoans->value->toBe('0.00')
        ->cardsAndCredit->value->toBe('10193.33')
        ->otherLoans->value->toBe('0.00')
        ->totalLivingExpenses->value->toBe('1000.00')
        ->totalHouseholdExpenses->value->toBe('1000.00')
        ->totalFinancialExpenses->value->toBe('18860.00')
        ->totalMonthlyExpense->value->toBe('19860.00');
});

it('returns an empty data if applicants have no income and expenses', function () {
    $primaryApplicant = $this->application->people->first();
    $primaryApplicant->incomes()->delete();
    $primaryApplicant->expenses()->delete();

    $secondaryApplicant = $this->application->people->last();
    $secondaryApplicant->incomes()->delete();
    $secondaryApplicant->expenses()->delete();

    expect($primaryApplicant->incomes)->toBeEmpty();
    expect($secondaryApplicant->incomes)->toBeEmpty();

    $this->application->loan->actual_monthly_payments = null;

    expect($dto = ServicingDetailsData::fromApplication($this->application))
        ->toBeInstanceOf(ServicingDetailsData::class)
        ->surplus->toDecimal()->toBe('0.00')
        ->commitment->toBeNull()
        ->incomes->toHaveCount(2)
        ->incomes->first()->name->not->toBeNull()
        ->and($dto->incomes->first()->totalIncomesData)
        ->toBeInstanceOf(TotalIncomesData::class)
        ->totalPrimaryIncome->value->toBe('0.00')
        ->totalSecondaryIncome->value->toBe('0.00')
        ->totalIncome->value->toBe('0.00')
        ->and($dto->incomes->last()->totalIncomesData)
        ->toBeInstanceOf(TotalIncomesData::class)
        ->totalPrimaryIncome->value->toBe('0.00')
        ->totalSecondaryIncome->value->toBe('0.00')
        ->totalIncome->value->toBe('0.00')
        ->totalMonthlyIncome->toBeNull();
});
