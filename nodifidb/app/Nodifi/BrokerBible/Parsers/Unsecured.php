<?php

namespace App\Nodifi\BrokerBible\Parsers;

use App\Nodifi\BrokerBible\Parser;

abstract class Unsecured extends Parser
{
    public function loanType(): string
    {
        return 'Unsecured';
    }
}
