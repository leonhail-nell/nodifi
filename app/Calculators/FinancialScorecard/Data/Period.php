<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecard\Data;

use App\Calculators\FinancialScorecard\Enums\DataType;
use App\Data\Data;
use App\Nodifi\Money\Money;
use InvalidArgumentException;
use Spatie\LaravelData\Attributes\WithoutValidation;

class Period extends Data
{
    #[WithoutValidation]
    public Money $grossMargin;

    #[WithoutValidation]
    public Money $netProfitAfterTax;

    #[WithoutValidation]
    public Money $ebitdao;

    #[WithoutValidation]
    public float $numberOfDays;

    #[WithoutValidation]
    public Money $operatingExpenses;

    #[WithoutValidation]
    public CashRatio $cashRatio;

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
        $this->cashRatio = CashRatio::fromPeriod($this);

        if ($this->dataType !== DataType::Annualised) {
            $this->annualisationCommentary = null;
        }
    }

    public function annualise(): static
    {
        throw_unless(
            $this->dataType === DataType::Interim,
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

    private function toAnnual(Money $value): Money
    {
        return $value->toRational()->dividedBy($this->numberOfMonths)->multipliedBy(12)->toMoney();
    }
}
