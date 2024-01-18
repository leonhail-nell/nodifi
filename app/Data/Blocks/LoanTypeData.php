<?php

declare(strict_types=1);

namespace App\Data\Blocks;

use App\Data\Data;
use App\Models\Application\Loan;
use App\Nodifi\Enum\Values\LoanType;

class LoanTypeData extends Data
{
    public function __construct(
        public LoanType $loanType,
    ) {
    }

    public static function fromLoan(Loan $loan): LoanTypeData
    {
        return new self(
            LoanType::tryFrom($loan->type),
        );
    }
}
