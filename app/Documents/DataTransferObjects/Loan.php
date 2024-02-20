<?php

declare(strict_types=1);

namespace App\Documents\DataTransferObjects;

use App\Concerns\Cloneable;
use App\Models\Application as Models;
use Illuminate\Support\Arr;

readonly class Loan
{
    use Cloneable;

    public function __construct(
        public int $amountFinanced,
        public int $establishmentFee,
        public int $riskFee,
        public int $ppsrFee,
        public int $totalComission,
        public int $term,
        public int $balloonAmount,
        public int $originationFee,
        public int $requestedBalloon,
        public int $requestedTerm,
        public string $requestedPaymentFrequency,
        public string $saleType,
        public int $budgetedPaymentAmount,
    ) {
    }

    public static function fromLoan(Models\Loan $loan)
    {
        return new static(
            amountFinanced: (int) $loan->quoted_naf,
            establishmentFee: (int) $loan->quoted_bank_fees,
            riskFee: (int) $loan->quoted_risk_fee,
            ppsrFee: (int) $loan->quoted_ppsr_fee,
            totalComission: (int) $loan->quoted_broker_commission_inc_gst + (int) $loan->quoted_broker_fee,
            term: $loan->quoted_term_months,
            balloonAmount: (int) $loan->quoted_balloon,
            originationFee: (int) $loan->quoted_broker_fee,
            requestedBalloon: (int) $loan->requested_balloon,
            requestedTerm: $loan->requested_term_months,
            requestedPaymentFrequency: $loan->requested_payment_frequency,
            saleType: $loan->sale_type,
            budgetedPaymentAmount: (int) $loan->budgeted_payment_amount
        );
    }

    public function creditAfterFees(): int
    {
        return $this->amountFinanced - $this->totalFees();
    }

    public function fingerprint(): string
    {
        return sha1(json_encode(Arr::except((array) $this, [
            'amountFinanced',
        ])));
    }

    public function totalFees(): int
    {
        return $this->establishmentFee + $this->riskFee + $this->ppsrFee;
    }
}
