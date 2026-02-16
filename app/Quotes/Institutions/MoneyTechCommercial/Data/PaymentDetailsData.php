<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\MoneyTechCommercial\Data;

final readonly class PaymentDetailsData
{
    public function __construct(
        public float $baseRate,
        public float $customerRate,
        public int $termInMonths,
        public float $monthlyPayment,
        public float $commissionIncGst,
        public float $bankFees,
        public float $brokerFees,
        public float $naf,
        public float $balloon,
        public float $accountFee,
        public float $riskFee,
        public float $ppsrFee,
    ) {}
}
