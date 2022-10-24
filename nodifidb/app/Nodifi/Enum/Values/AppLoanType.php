<?php

namespace App\Nodifi\Enum\Values;

class AppLoanType extends Value
{
    public function toNectar(): ?string
    {
        return [
            'Commercial Asset' => 'Commercial - Asset',
            'Consumer Asset' => 'Consumer - Asset',
            'Business Funding' => 'Commercial - Business Funding',
            'Personal Loan' => 'Consumer - Personal Loan',
        ][$this->label] ?? $this->value;
    }
}
