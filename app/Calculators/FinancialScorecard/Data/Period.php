<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecard\Data;

use App\Calculators\FinancialScorecard\Enums\DataType;
use App\Data\Data;
use App\Nodifi\Money\Money;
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
        public BalanceSheet $balanceSheet,
        public Lending $lending,
    ) {
        $this->grossMargin = $this->grossMargin();
        $this->netProfitAfterTax = $this->netProfitAfterTax();
        $this->ebitdao = $this->ebitdao();
        $this->numberOfDays = $this->numberOfDays();
        $this->operatingExpenses = $this->operatingExpenses();
        $this->cashRatio = CashRatio::fromPeriod($this);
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
}
