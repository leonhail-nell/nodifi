<?php

namespace App\Nodifi\BrokerBible\Parsers;

use App\Nodifi\BrokerBible\Parser;

abstract class OtherIncome extends Parser
{
    public function loanType(): string
    {
        return '';
    }

    public function facetLoanType(): string
    {
        return 'Other Income';
    }
}
