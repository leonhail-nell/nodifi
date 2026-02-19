<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\Angle\Enums;

enum AgeTerm: string
{
    case AbnOverTwoYearsEotFifteen = 'ABN > 2 - EOT 15';

    case AbnOverTwoYearsEotTen = 'ABN > 2 - EOT 10';

    case AbnOverTwoYearsEotTwenty = 'ABN > 2 - EOT 20';

    case AbnOverTwoYearsEotTwentyFive = 'ABN > 2 years - EOT 25';

    case AbnOverTwoYearsNoGst = 'ABN > 2 years, < 1 year or no GST';

    case AbnUnderTwoYearsEotFifteen = 'ABN < 2 - EOT 15';

    case ADoublePlus = 'A++';

    case APlusRate = 'A+ Rate';
}
