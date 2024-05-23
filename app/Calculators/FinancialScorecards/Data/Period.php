<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecards\Data;

use App\Calculators\FinancialScorecards\Enums\DataType;
use App\Data\Data;
use App\Nodifi\Money\Money;
use Illuminate\Support\Facades\Date;
use InvalidArgumentException;
use Spatie\LaravelData\Attributes\WithoutValidation;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class Period extends Data
{
    #[WithoutValidation]
    public readonly Money $grossMargin;

    #[WithoutValidation]
    public readonly Money $netProfitAfterTax;

    #[WithoutValidation]
    public readonly Money $ebitdao;

    #[WithoutValidation]
    public readonly float $numberOfDays;

    #[WithoutValidation]
    public readonly Money $operatingExpenses;

    #[WithoutValidation]
    public readonly CashRatio $cashRatio;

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
        public Money $totalIncomeExpenseAdjustments,
        public Money $ownersSalaryAdjustments,
        public Money $dividends,
        public ?BalanceSheet $balanceSheet = null,
        public ?Lending $lending = null,
        public ?AnnualisationCommentary $annualisationCommentary = null,
    ) {
        $this->grossMargin = $this->grossMargin();
        $this->netProfitAfterTax = $this->netProfitAfterTax();
        $this->ebitdao = $this->ebitdao();
        $this->numberOfDays = $this->numberOfDays();
        $this->operatingExpenses = $this->operatingExpenses();
        $this->cashRatio = CashRatio::from($this);

        if ($this->dataType !== DataType::Annualised) {
            $this->annualisationCommentary = null;
        }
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
            totalIncomeExpenseAdjustments: $this->toAnnual($this->totalIncomeExpenseAdjustments),
            ownersSalaryAdjustments: $this->toAnnual($this->ownersSalaryAdjustments),
            dividends: $this->toAnnual($this->dividends),
        );
    }

    public static function blank(): static
    {
        return new static(
            year: (string) Date::today()->year,
            dataType: DataType::Draft,
            numberOfMonths: '12',
            operatingRevenue: Money::make(0),
            costOfGoodsSold: Money::make(0),
            netProfitBeforeTax: Money::make(0),
            taxPaid: Money::make(0),
            interestPaid: Money::make(0),
            depreciationAmount: Money::make(0),
            totalIncomeExpenseAdjustments: Money::make(0),
            ownersSalaryAdjustments: Money::make(0),
            dividends: Money::make(0),
            balanceSheet: BalanceSheet::blank(),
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
            depreciationAmount: $this->depreciationAmount->add($period->depreciationAmount),
            totalIncomeExpenseAdjustments: $this->totalIncomeExpenseAdjustments->add($period->totalIncomeExpenseAdjustments),
            ownersSalaryAdjustments: $this->ownersSalaryAdjustments->add($period->ownersSalaryAdjustments),
            dividends: $this->dividends->add($period->dividends),
            balanceSheet: $this->balanceSheet?->aggregate($period->balanceSheet) ?: $period->balanceSheet,
            lending: $this->lending?->aggregate($period->lending) ?: $period->lending,
        );
    }

    private function numberOfDays(): float
    {
        return match (true) {
            $this->dataType == DataType::Interim => $this->numberOfMonths * 30.41,
            default => 365
        };
    }

    private function ebitdao(): Money
    {
        return $this->netProfitBeforeTax
            ->add($this->interestPaid)
            ->add($this->depreciationAmount)
            ->add($this->totalIncomeExpenseAdjustments)
            ->add($this->ownersSalaryAdjustments);
    }

    private function netProfitAfterTax(): Money
    {
        return $this->netProfitBeforeTax->minus($this->taxPaid);
    }

    private function grossMargin(): Money
    {
        return $this->operatingRevenue->minus($this->costOfGoodsSold);
    }

    public function operatingExpenses(): Money
    {
        return $this->grossMargin->minus($this->ebitdao);
    }

    public function isAnnualised(): bool
    {
        return $this->dataType === DataType::Annualised;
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
