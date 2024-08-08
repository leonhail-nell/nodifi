<?php

declare(strict_types=1);

use App\Models\Application\Income;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Support\IncomeAmounts\IncomeAmounts;
use App\Nodifi\Support\IncomeAmounts\IncomeAmountsException;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe('finding the amount', function () {
    it('returns the amount of the income for all income kinds', function (string $kind, string $expected) {
        $income = Income::factory()->create([
            'kind_id' => $kind,
            IncomeAmounts::COLUMN_EMPLOYMENT_INCOME_AMOUNT => 111.11,
            IncomeAmounts::COLUMN_BUSINESS_INCOME_AMOUNT => 222.22,
            IncomeAmounts::COLUMN_INVESTMENT_INCOME_AMOUNT => 333.33,
            IncomeAmounts::COLUMN_BENEFIT_INCOME_AMOUNT => 444.44,
            IncomeAmounts::COLUMN_OTHER_INCOME_AMOUNT => 555.55,
        ]);

        expect(IncomeAmounts::make($income)->amount()->toDecimal())->toBe($expected);
    })->with([
        fn () => [Kinds\Income::centrelink()->value, '444.44'],
        fn () => [Kinds\Income::agePension()->value, '444.44'],
        fn () => [Kinds\Income::carerAllowance()->value, '444.44'],
        fn () => [Kinds\Income::childCareBenefit()->value, '444.44'],
        fn () => [Kinds\Income::defenceServicePension()->value, '444.44'],
        fn () => [Kinds\Income::disabilitySupportPension()->value, '444.44'],
        fn () => [Kinds\Income::familyAllowance()->value, '444.44'],
        fn () => [Kinds\Income::familyTaxBenefit()->value, '444.44'],
        fn () => [Kinds\Income::newstart()->value, '444.44'],
        fn () => [Kinds\Income::otherBenefits()->value, '444.44'],
        fn () => [Kinds\Income::parentingPayments()->value, '444.44'],
        fn () => [Kinds\Income::widowsAllowance()->value, '444.44'],
        fn () => [Kinds\Income::youthAllowance()->value, '444.44'],
        fn () => [Kinds\Income::childSupport()->value, '444.44'],
        fn () => [Kinds\Income::investmentIncome()->value, '333.33'],
        fn () => [Kinds\Income::dividends()->value, '333.33'],
        fn () => [Kinds\Income::otherInvestment()->value, '333.33'],
        fn () => [Kinds\Income::privatePension()->value, '333.33'],
        fn () => [Kinds\Income::rentalIncome()->value, '333.33'],
        fn () => [Kinds\Income::superannuation()->value, '333.33'],
        fn () => [Kinds\Income::incomeProtectionPayment()->value, '555.55'],
        fn () => [Kinds\Income::otherIncome()->value, '555.55'],
        fn () => [Kinds\Income::workersCompensation()->value, '555.55'],
        fn () => [Kinds\Income::PAYGEmployment()->value, '111.11'],
        fn () => [Kinds\Income::selfEmployed()->value, '222.22'],
        fn () => [Kinds\Income::businessIncome()->value, '222.22'],
    ]);

    it('returns the amount of the income if the net monthly amount is set', function () {
        $income = Income::factory()->create([
            'kind_id' => (string) Kinds\Income::PAYGEmployment(),
            IncomeAmounts::COLUMN_EMPLOYMENT_INCOME_AMOUNT => null,
            'net_monthly_amount' => 123.45,
        ]);

        expect(IncomeAmounts::make($income)->amount()->toDecimal())->toBe('123.45');
    });

    it('returns zero for income kinds that cannot have an amount', function (string $kind) {
        $income = Income::factory()->create([
            'kind_id' => $kind,
        ]);

        expect(IncomeAmounts::make($income)->amount()->toDecimal())->toBe('0.00');
    })->with([
        fn () => Kinds\Income::income()->value,
        fn () => Kinds\Income::companyDirector()->value,
        fn () => Kinds\Income::noIncome()->value,
    ]);
});

describe('finding the frequency', function () {
    it('returns the frequency of the income', function () {
        $income = Income::factory()->create([
            'kind_id' => (string) Kinds\Income::PAYGEmployment(),
            'income_period' => (string) Frequency::daily(),
        ]);

        expect(IncomeAmounts::make($income)->frequency())->toBe(Frequency::daily());
    });

    it('returns monthly if the amount is resolved from the net monthly amount', function () {
        $income = Income::factory()->create([
            'kind_id' => (string) Kinds\Income::PAYGEmployment(),
            'income_period' => null,
            'net_monthly_amount' => 123.45,
            IncomeAmounts::COLUMN_EMPLOYMENT_INCOME_AMOUNT => null,
        ]);

        expect(IncomeAmounts::make($income)->frequency())->toBe(Frequency::monthly());
    });

    it('returns null if the frequency cannot be resolved', function () {
        $income = Income::factory()->create([
            'kind_id' => (string) Kinds\Income::PAYGEmployment(),
            'income_period' => null,
            IncomeAmounts::COLUMN_EMPLOYMENT_INCOME_AMOUNT => 555.55,
        ]);

        expect(IncomeAmounts::make($income)->frequency())->toBeNull();
    });

    it('returns null for incomes with no amount', function () {
        $income = Income::factory()->create([
            'kind_id' => (string) Kinds\Income::noIncome(),
            'income_period' => null,
        ]);

        expect(IncomeAmounts::make($income)->frequency())->toBeNull();
    });
});

describe('finding the monthly amount', function () {
    it('returns the monthly amount when net monthly amount is set', function () {
        $income = Income::factory()->create([
            'kind_id' => (string) Kinds\Income::PAYGEmployment(),
            'net_monthly_amount' => 123.45,
        ]);

        expect(IncomeAmounts::make($income)->monthlyAmount()->toDecimal())->toBe('123.45');
    });

    it('returns the monthly amount when the net monthly amount is not set', function () {
        $income = Income::factory()->create([
            'kind_id' => (string) Kinds\Income::PAYGEmployment(),
            'net_monthly_amount' => null,
            'income_period' => (string) Frequency::annual(),
            IncomeAmounts::COLUMN_EMPLOYMENT_INCOME_AMOUNT => 12000.00,
        ]);

        expect(IncomeAmounts::make($income)->monthlyAmount()->toDecimal())->toBe('1000.00');
    });
});

describe('finding the column the amount is stored in', function () {
    it('resolves the column the income amount is stored in', function (string $kind, string $expected) {
        $income = Income::factory()->create([
            'kind_id' => $kind,
        ]);

        expect(IncomeAmounts::make($income)->column())->toBe($expected);
    })->with([
        fn () => [Kinds\Income::centrelink()->value, 'benefit_amount'],
        fn () => [Kinds\Income::agePension()->value, 'benefit_amount'],
        fn () => [Kinds\Income::carerAllowance()->value, 'benefit_amount'],
        fn () => [Kinds\Income::childCareBenefit()->value, 'benefit_amount'],
        fn () => [Kinds\Income::defenceServicePension()->value, 'benefit_amount'],
        fn () => [Kinds\Income::disabilitySupportPension()->value, 'benefit_amount'],
        fn () => [Kinds\Income::familyAllowance()->value, 'benefit_amount'],
        fn () => [Kinds\Income::familyTaxBenefit()->value, 'benefit_amount'],
        fn () => [Kinds\Income::newstart()->value, 'benefit_amount'],
        fn () => [Kinds\Income::otherBenefits()->value, 'benefit_amount'],
        fn () => [Kinds\Income::parentingPayments()->value, 'benefit_amount'],
        fn () => [Kinds\Income::widowsAllowance()->value, 'benefit_amount'],
        fn () => [Kinds\Income::youthAllowance()->value, 'benefit_amount'],
        fn () => [Kinds\Income::childSupport()->value, 'benefit_amount'],
        fn () => [Kinds\Income::investmentIncome()->value, 'investment_income'],
        fn () => [Kinds\Income::dividends()->value, 'investment_income'],
        fn () => [Kinds\Income::otherInvestment()->value, 'investment_income'],
        fn () => [Kinds\Income::privatePension()->value, 'investment_income'],
        fn () => [Kinds\Income::rentalIncome()->value, 'investment_income'],
        fn () => [Kinds\Income::superannuation()->value, 'investment_income'],
        fn () => [Kinds\Income::incomeProtectionPayment()->value, 'net_income'],
        fn () => [Kinds\Income::otherIncome()->value, 'net_income'],
        fn () => [Kinds\Income::workersCompensation()->value, 'net_income'],
        fn () => [Kinds\Income::PAYGEmployment()->value, 'net_standard_pay'],
        fn () => [Kinds\Income::selfEmployed()->value, 'revenue'],
        fn () => [Kinds\Income::businessIncome()->value, 'revenue'],
    ]);

    it('fails to return the amount column when an invalid kind is encountered', function () {
        $income = Income::factory()->create([
            'kind_id' => (string) Kinds\Income::noIncome(),
        ]);

        IncomeAmounts::make($income)->column();
    })->throws(
        exception: IncomeAmountsException::class,
        exceptionCode: IncomeAmountsException::CODE_INCOME_CANNOT_HAVE_AMOUNT,
    );
});

describe('resolving if income has an amount', function () {
    it('shows no income has now amount', function () {
        $income = Income::factory()->create([
            'kind_id' => (string) Kinds\Income::noIncome(),
        ]);

        expect(IncomeAmounts::make($income)->hasAmount())->toBeFalse();
    });

    it('shows PAYG income has now amount', function () {
        $income = Income::factory()->create([
            'kind_id' => (string) Kinds\Income::PAYGEmployment(),
        ]);

        expect(IncomeAmounts::make($income)->hasAmount())->toBeTrue();
    });
});
