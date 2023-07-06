<?php

declare(strict_types=1);

namespace App\Documents\DataTransferObjects;

readonly class Loan
{
    public function __construct(
        public int $amountFinanced,
        public int $establishmentFee,
        public int $riskFee,
        public int $ppsrFee,
        public int $totalComission,
        public string $term,
        public ?int $originationFee = 0,
    ) {
    }

    public function creditAfterFees(): int
    {
        return $this->amountFinanced - $this->totalFees();
    }

    public function totalFees(): int
    {
        return $this->establishmentFee + $this->riskFee + $this->ppsrFee;
    }
}
