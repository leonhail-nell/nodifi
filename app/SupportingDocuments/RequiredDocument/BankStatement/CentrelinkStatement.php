<?php

namespace App\SupportingDocuments\RequiredDocument\BankStatement;

use App\SupportingDocuments\RequiredDocument\BankStatement;

class CentrelinkStatement extends BankStatement
{
    public function isRequired(): bool
    {
        return $this->owner->incomes->filter->isCentrelink()->isNotEmpty();
    }

    public function key(): string
    {
        return 'bank_statement.centrelink';
    }
}
