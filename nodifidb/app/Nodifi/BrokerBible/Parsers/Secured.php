<?php

namespace App\Nodifi\BrokerBible\Parsers;

use App\Nodifi\BrokerBible\Parser;

abstract class Secured extends Parser
{
    public function loanType(): string
    {
        return 'Secured';
    }
}
