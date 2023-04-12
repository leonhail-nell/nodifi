<?php

namespace App\SupportingDocuments\RequiredDocument\ProofOfIncome;

use App\Nodifi\Enum\Kinds\Income;
use App\SupportingDocuments\RequiredDocument\ProofOfIncome;

class RentalIncome extends ProofOfIncome
{
    public function isRequired(): bool
    {
        return $this->owner->incomes->contains('kind_id', Income::rentalIncome()->value);
    }

    public function key(): string
    {
        return 'proof_of_income.rental';
    }
}
