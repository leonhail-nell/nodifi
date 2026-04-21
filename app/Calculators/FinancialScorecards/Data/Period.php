<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecards\Data;

use App\Calculators\Data\FinancialScorecardImportData;
use App\Calculators\Enums\FinancialScorecardImportCategory;
use App\Calculators\FinancialScorecards\Enums\DataType;
use App\Data\Data;
use App\Nodifi\Money\Money;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Date;
use InvalidArgumentException;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\Attributes\WithoutValidation;
use Spatie\LaravelData\DataCollection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class Period extends Data
{
    #[WithoutValidation]
    public readonly Money $grossProfit;

    #[WithoutValidation]
    public readonly float $grossMargin;

    #[WithoutValidation]
    public readonly Money $netProfitAfterTax;

    #[WithoutValidation]
    public readonly Money $ebitda;

    #[WithoutValidation]
    public readonly float $numberOfDays;

    #[WithoutValidation]
    public readonly Money $operatingExpenses;

    #[WithoutValidation]
    public readonly CashRatio $cashRatio;

    #[WithoutValidation]
    public readonly Money $totalIncomeExpenseAdjustments;

    #[WithoutValidation]
    public readonly Money $totalOtherIncomeExpenseAdjustments;

    public function __construct(
        public string $year,
        public DataType $dataType,
        public string $numberOfMonths,
        public Money $operatingRevenue,
        public Money $costOfGoodsSold,
        public Money $taxPaid,
        public Money $netProfitBeforeTax,
        public Money $interestPaid,
        public Money $depreciationAmount,
        public Money $ownersSalaryAdjustments,
        public Money $dividends,
        public ?BalanceSheet $balanceSheet = null,
        public ?Lending $lending = null,
        public ?AnnualisationCommentary $annualisationCommentary = null,
        public ?Money $amortisationAmount = null,
        #[DataCollectionOf(IncomeExpenseAdjustment::class)]
        public ?DataCollection $incomeExpenseAdjustments = null,
        #[DataCollectionOf(IncomeExpenseAdjustment::class)]
        public ?DataCollection $otherIncomeExpenseAdjustments = null,
    ) {
        $this->totalIncomeExpenseAdjustments = $this->sumAdjustments($incomeExpenseAdjustments ?? new DataCollection(IncomeExpenseAdjustment::class, []));
        $this->totalOtherIncomeExpenseAdjustments = self::sumAdjustments(
            $otherIncomeExpenseAdjustments ?? new DataCollection(IncomeExpenseAdjustment::class, [])
        );
        $this->amortisationAmount = $amortisationAmount ?? Money::make(0);
        $this->grossProfit = $this->grossProfit();
        $this->grossMargin = $this->grossMargin();
        $this->netProfitAfterTax = $this->netProfitAfterTax();
        $this->ebitda = $this->ebitda();
        $this->numberOfDays = $this->numberOfDays();
        $this->operatingExpenses = $this->operatingExpenses();
        $this->cashRatio = CashRatio::from($this);

        if ($this->dataType !== DataType::Annualised) {
            $this->annualisationCommentary = null;
        }
    }

    public static function fromRequest(DataCollection $periods): DataCollection
    {
        return self::collect(
            $periods->map(fn ($period) => new self(
                year: $period->year,
                dataType: $period->dataType,
                numberOfMonths: $period->numberOfMonths,
                operatingRevenue: $period->operatingRevenue,
                costOfGoodsSold: $period->costOfGoodsSold,
                netProfitBeforeTax: $period->netProfitBeforeTax,
                taxPaid: $period->taxPaid,
                interestPaid: $period->interestPaid,
                depreciationAmount: $period->depreciationAmount,
                amortisationAmount: $period->amortisationAmount,
                incomeExpenseAdjustments: $period->incomeExpenseAdjustments,
                otherIncomeExpenseAdjustments: $period->otherIncomeExpenseAdjustments,
                ownersSalaryAdjustments: $period->ownersSalaryAdjustments,
                dividends: $period->dividends,
                balanceSheet: $period->balanceSheet,
                lending: $period->lending,
            )), DataCollection::class);
    }

    public static function blank(): static
    {
        return new static(
            year: (string) Date::today()->year,
            dataType: DataType::Draft,
            numberOfMonths: '12',
            operatingRevenue: Money::make(0),
            costOfGoodsSold: Money::make(0),
            taxPaid: Money::make(0),
            netProfitBeforeTax: Money::make(0),
            interestPaid: Money::make(0),
            depreciationAmount: Money::make(0),
            ownersSalaryAdjustments: Money::make(0),
            dividends: Money::make(0),
            balanceSheet: BalanceSheet::blank(),
            lending: null,
            annualisationCommentary: null,
            amortisationAmount: Money::make(0),
            incomeExpenseAdjustments: null,
            otherIncomeExpenseAdjustments: null,
        );
    }

    private static function sumAdjustments(DataCollection $incomeExpenseAdjustments): Money
    {
        return Money::make(0)
            ->add(...$incomeExpenseAdjustments->map(fn (IncomeExpenseAdjustment $incomeExpense) => $incomeExpense->amount ?? Money::make(0))->toCollection());
    }

    public function isBlank(): bool
    {
        return $this->operatingRevenue->isZero()
            && $this->costOfGoodsSold->isZero()
            && $this->netProfitBeforeTax->isZero()
            && $this->taxPaid->isZero()
            && $this->interestPaid->isZero()
            && $this->depreciationAmount->isZero()
            && $this->amortisationAmount?->isZero()
            && $this->ownersSalaryAdjustments->isZero()
            && $this->dividends->isZero()
            && (is_null($this->balanceSheet) || $this->balanceSheet->isBlank())
            && is_null($this->lending);
    }

    public function annualise(bool $forAggregation = false): static
    {
        if ($this->alreadyAnnualised()) {
            return $this;
        }

        throw_unless(
            $forAggregation || $this->dataType === DataType::Interim,
            new InvalidArgumentException("{$this->dataType->value} cannot be annualised.")
        );

        return new static(
            year: $this->year,
            dataType: DataType::Annualised,
            numberOfMonths: '12',
            operatingRevenue: $this->toAnnual($this->operatingRevenue),
            costOfGoodsSold: $this->toAnnual($this->costOfGoodsSold),
            netProfitBeforeTax: $this->toAnnual($this->netProfitBeforeTax),
            taxPaid: $this->toAnnual($this->taxPaid),
            interestPaid: $this->toAnnual($this->interestPaid),
            depreciationAmount: $this->toAnnual($this->depreciationAmount),
            amortisationAmount: $this->toAnnual(Money::make($this->amortisationAmount)),
            incomeExpenseAdjustments: is_null($this->incomeExpenseAdjustments)
                ? null
                : $this->incomeExpenseAdjustments->map(fn (IncomeExpenseAdjustment $incomeExpense) => $incomeExpense->toAnnual($this->numberOfMonths)),
            otherIncomeExpenseAdjustments: is_null($this->otherIncomeExpenseAdjustments)
                ? null
                : $this->otherIncomeExpenseAdjustments->map(fn (IncomeExpenseAdjustment $adjustment) => $adjustment->toAnnual($this->numberOfMonths)),
            ownersSalaryAdjustments: $this->toAnnual($this->ownersSalaryAdjustments),
            dividends: $this->toAnnual($this->dividends),
        );
    }

    public function aggregate(Period $period): static
    {
        if ($period->numberOfMonths !== '12') {
            $period = $period->annualise(true);
        }

        return new static(
            year: $period->year,
            dataType: $period->dataType === $this->dataType ? $this->dataType : DataType::Draft,
            numberOfMonths: $this->numberOfMonths,
            operatingRevenue: $this->operatingRevenue->add($period->operatingRevenue),
            costOfGoodsSold: $this->costOfGoodsSold->add($period->costOfGoodsSold),
            netProfitBeforeTax: $this->netProfitBeforeTax->add($period->netProfitBeforeTax),
            taxPaid: $this->taxPaid->add($period->taxPaid),
            interestPaid: $this->interestPaid->add($period->interestPaid),
            incomeExpenseAdjustments: ($this->incomeExpenseAdjustments ?? new DataCollection(IncomeExpenseAdjustment::class, []))
                ->merge($period->incomeExpenseAdjustments ?? new DataCollection(IncomeExpenseAdjustment::class, [])),
            otherIncomeExpenseAdjustments: ($this->otherIncomeExpenseAdjustments ?? new DataCollection(IncomeExpenseAdjustment::class, []))
                ->merge($period->otherIncomeExpenseAdjustments ?? new DataCollection(IncomeExpenseAdjustment::class, [])),
            depreciationAmount: $this->depreciationAmount->add($period->depreciationAmount),
            amortisationAmount: Money::make($this->amortisationAmount)->add(Money::make($period->amortisationAmount)),
            ownersSalaryAdjustments: $this->ownersSalaryAdjustments->add($period->ownersSalaryAdjustments),
            dividends: $this->dividends->add($period->dividends),
            balanceSheet: $this->balanceSheet?->aggregate($period->balanceSheet) ?: $period->balanceSheet,
            lending: $this->lending?->aggregate($period->lending) ?: $period->lending,
        );
    }

    /**
     * @param  Collection<array-key, FinancialScorecardImportData>  $data
     */
    public function applyImported(Collection $data): self
    {
        $fn = function (FinancialScorecardImportCategory $category) use ($data) {
            $values = $data
                ->filter(fn ($item) => $item->isYear($this->year) && $item->category === $category)
                ->map->value
                ->values();

            return $values->isEmpty() ? null : new Money()->add(...$values);
        };

        return new self(
            year: $this->year,
            dataType: $this->dataType,
            numberOfMonths: $this->numberOfMonths,
            operatingRevenue: $fn(FinancialScorecardImportCategory::OperatingRevenue) ?: $this->operatingRevenue,
            costOfGoodsSold: $fn(FinancialScorecardImportCategory::CostOfGoodsSold) ?: $this->costOfGoodsSold,
            taxPaid: $fn(FinancialScorecardImportCategory::TaxPaid) ?: $this->taxPaid,
            netProfitBeforeTax: $fn(FinancialScorecardImportCategory::NetProfitBeforeTax) ?: $this->netProfitBeforeTax,
            interestPaid: $fn(FinancialScorecardImportCategory::InterestPaid) ?: $this->interestPaid,
            depreciationAmount: $fn(FinancialScorecardImportCategory::DepreciationAndAmortisation) ?: $this->depreciationAmount,
            ownersSalaryAdjustments: $this->ownersSalaryAdjustments,
            dividends: $fn(FinancialScorecardImportCategory::Dividends) ?: $this->dividends,
            balanceSheet: new BalanceSheet(
                numberOfMonths: $this->balanceSheet?->numberOfMonths ?: $this->numberOfMonths,
                cash: $fn(FinancialScorecardImportCategory::Cash) ?: $this->balanceSheet?->cash ?: new Money(),
                accountsReceivable: $fn(FinancialScorecardImportCategory::AccountsReceivable) ?: $this->balanceSheet?->accountsReceivable ?: new Money(),
                inventory: $fn(FinancialScorecardImportCategory::Inventory) ?: $this->balanceSheet?->inventory ?: new Money(),
                fixedAssets: $fn(FinancialScorecardImportCategory::FixedAssets) ?: $this->balanceSheet?->fixedAssets ?: new Money(),
                totalAssets: $fn(FinancialScorecardImportCategory::TotalAssets) ?: $this->balanceSheet?->totalAssets ?: new Money(),
                totalCurrentAssets: $fn(FinancialScorecardImportCategory::TotalCurrentAssets) ?: $this->balanceSheet?->totalCurrentAssets ?: new Money(),
                accountsPayable: $fn(FinancialScorecardImportCategory::AccountsPayable) ?: $this->balanceSheet?->accountsPayable ?: new Money(),
                totalLiabilities: $fn(FinancialScorecardImportCategory::TotalLiabilities) ?: $this->balanceSheet?->totalLiabilities ?: new Money(),
                totalCurrentLiabilities: $fn(FinancialScorecardImportCategory::TotalCurrentLiabilities) ?: $this->balanceSheet?->totalCurrentLiabilities ?: new Money(),
            ),
            lending: new Lending(
                currentLoans: $fn(FinancialScorecardImportCategory::LoansCurrent) ?: $this->lending?->currentLoans ?: new Money(),
                nonCurrentLoans: $fn(FinancialScorecardImportCategory::LoansNonCurrent) ?: $this->lending?->nonCurrentLoans ?: new Money()
            ),
            annualisationCommentary: $this->annualisationCommentary,
            amortisationAmount: $this->amortisationAmount,
            incomeExpenseAdjustments: $this->incomeExpenseAdjustments,
            otherIncomeExpenseAdjustments: $this->otherIncomeExpenseAdjustments,
        );
    }

    public function withYearAndMonths(
        ?string $year,
        ?string $months,
        ?DataType $type,
    ): self {
        return new self(
            year: $year ?: $this->year,
            dataType: $type ?: $this->dataType,
            numberOfMonths: $months ?: $this->numberOfMonths,
            operatingRevenue: $this->operatingRevenue,
            costOfGoodsSold: $this->costOfGoodsSold,
            taxPaid: $this->taxPaid,
            netProfitBeforeTax: $this->netProfitBeforeTax,
            interestPaid: $this->interestPaid,
            depreciationAmount: $this->depreciationAmount,
            ownersSalaryAdjustments: $this->ownersSalaryAdjustments,
            dividends: $this->dividends,
            balanceSheet: $this->balanceSheet,
            lending: $this->lending,
            annualisationCommentary: $this->annualisationCommentary,
            amortisationAmount: $this->amortisationAmount,
            incomeExpenseAdjustments: $this->incomeExpenseAdjustments,
            otherIncomeExpenseAdjustments: $this->otherIncomeExpenseAdjustments,
        );
    }

    public function operatingExpenses(): Money
    {
        return $this->grossProfit->minus($this->ebitda);
    }

    public function isAnnualised(): bool
    {
        return $this->dataType === DataType::Annualised;
    }

    private function numberOfDays(): float
    {
        return match (true) {
            $this->dataType == DataType::Interim => $this->numberOfMonths * 30.41,
            default => 365
        };
    }

    private function ebitda(): Money
    {
        return $this->netProfitBeforeTax
            ->add($this->interestPaid)
            ->add($this->depreciationAmount)
            ->add(Money::make($this->amortisationAmount))
            ->add(Money::make($this->totalIncomeExpenseAdjustments));
    }

    private function netProfitAfterTax(): Money
    {
        return $this->netProfitBeforeTax->minus($this->taxPaid);
    }

    private function grossProfit(): Money
    {
        return $this->operatingRevenue->minus($this->costOfGoodsSold);
    }

    private function grossMargin(): float
    {
        if ($this->operatingRevenue->isZero()) {
            return 0;
        }

        return $this->grossProfit->toRational()
            ->dividedBy($this->operatingRevenue)
            ->multipliedBy(100)
            ->toMoney()
            ->toFloat();
    }

    private function toAnnual(Money $value): Money
    {
        return $value->toRational()->dividedBy($this->numberOfMonths)->multipliedBy(12)->toMoney();
    }

    private function alreadyAnnualised(): bool
    {
        return $this->isAnnualised() && $this->numberOfMonths === '12';
    }
}
