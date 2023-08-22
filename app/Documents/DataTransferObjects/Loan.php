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
        public ?int $originationFee = 0,
    ) {
    }

    public static function fromLoan(Models\Loan $loan)
    {
        return new static(
            amountFinanced: (int) $loan->actual_total_amount_financed,
            establishmentFee: (int) $loan->quoted_bank_fees,
            riskFee: (int) $loan->quoted_risk_fee,
            ppsrFee: (int) $loan->quoted_ppsr_fee,
            totalComission: (int) $loan->quoted_broker_commission_inc_gst,
            term: $loan->quoted_term_months,
            originationFee: (int) $loan->quoted_broker_fee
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
