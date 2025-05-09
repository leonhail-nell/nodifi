<?php

declare(strict_types=1);

namespace App\Documents\DataTransferObjects\BestInterestDuty;

final readonly class SelectedProduct
{
    public function __construct(
        public ?string $lenderName,
        public ?string $lenderClass,
        public ?string $loanTerm,
        public ?string $estimatedInterestRate,
        public ?string $requiredLoanAmount,
        public ?string $estimatedRepayment,
        public ?string $monthlyRepayment,
        public ?string $alternativeSummary = null,
    ) {}
}
