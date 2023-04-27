<?php

namespace App\SupportingDocuments\RequiredDocument\ProofOfIncome;

use App\Nodifi\Enum\Kinds\Income;
use App\SupportingDocuments\RequiredDocument\ProofOfIncome;

class PaygPayslip extends ProofOfIncome
{
    public function isRequired(): bool
    {
        return $this->owner->incomes->contains('kind_id', Income::PAYGEmployment()->value);
    }

    public function key(): string
    {
        return 'proof_of_income.payg';
    }

    public function type(): string
    {
        return 'PAYG Payslip';
    }
}
