<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum\AdditionalSecurity;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;

enum SecurityType: string implements HasLabel
{
    use Labellable;

    case AllMoniesGuarantee = 'AllMoniesGuarantee';

    case GeneralSecurityAgreement = 'GeneralSecurityAgreement';

    case MortgageOverRealEstate = 'MortgageOverRealEstate';

    case TermDeposit = 'TermDeposit';

    case Other = 'Other';
}
