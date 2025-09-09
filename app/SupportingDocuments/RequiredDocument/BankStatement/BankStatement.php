<?php

namespace App\SupportingDocuments\RequiredDocument\BankStatement;

use App\SupportingDocuments\RequiredDocument\BankStatement as BaseBankStatement;

class BankStatement extends BaseBankStatement
{
    public function isRequired(): bool
    {
        return $this->owner->application?->loan?->isUnsecured() ?: false;
    }

    public function key(): string
    {
        return 'bank_statement.unsecuredLoan';
    }
}
