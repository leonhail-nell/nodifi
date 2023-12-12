<?php

declare(strict_types=1);

namespace App\Nodifi\BrokerBible\Parsers;

use App\Nodifi\BrokerBible\Parser;

class CommercialFacility extends Parser
{
    public function applicantType(): string
    {
        return 'Commercial';
    }

    public function loanType(): string
    {
        return 'Facility';
    }

    public function facetLoanType(): string
    {
        return 'Facility';
    }
}
