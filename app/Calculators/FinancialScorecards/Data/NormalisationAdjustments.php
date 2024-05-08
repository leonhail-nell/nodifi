<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecards\Data;

use App\Data\Data;
use App\Nodifi\Money\Money;

class NormalisationAdjustments extends Data
{
    public Money $netProfitAfterTax;

    public Money $ebitdao;

    public function __construct(
        public Money $taxPaid,
        public Money $netProfitBeforeTax,
        public Money $interestPaid,
        public Money $depreciationAmount,
        public Money $totalIncomeExpenseAdjustments,
        public Money $ownersSalaryAdjustments,
        public Money $dividends,
    ) {
        $this->netProfitAfterTax = $netProfitBeforeTax->minus($taxPaid);
        $this->ebitdao = $this->netProfitAfterTax
            ->add($interestPaid)
            ->add($depreciationAmount)
            ->add($totalIncomeExpenseAdjustments)
            ->add($ownersSalaryAdjustments);
    }
}
