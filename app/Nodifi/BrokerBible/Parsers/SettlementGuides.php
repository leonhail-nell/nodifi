<?php

declare(strict_types=1);

namespace App\Nodifi\BrokerBible\Parsers;

use App\Nodifi\BrokerBible\Parser;

class SettlementGuides extends Parser
{
    public function loanType(): string
    {
        return '';
    }

    public function applicantType(): string
    {
        return '';
    }

    public function source(): string
    {
        return 'Settlement Guides';
    }
}
