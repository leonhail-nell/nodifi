<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum\AdditionalSecurity;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;

enum Financier: string implements HasLabel
{
    use Labellable;

    case ANZ = 'ANZ';

    case BankOfQueensland = 'BankOfQueensland';

    case BedigoAdelaideBank = 'BedigoAdelaideBank';

    case CBFC = 'CBFC';

    case CapitalFinance = 'CapitalFinance';

    case GE = 'GE';

    case Macquarie = 'Macquarie';

    case NationalAustraliaBank = 'NationalAustraliaBank';

    case StGeorge = 'StGeorge';

    case Suncorp = 'Suncorp';

    case Westpac = 'Westpac';

    case BankSA = 'BankSA';

    case BankOfMelbourne = 'BankOfMelbourne';

    case Other = 'Other';

    public function label(): string
    {
        return match ($this) {
            self::BankOfQueensland => 'Bank of Queensland',
            self::BedigoAdelaideBank => 'Bedigo & Adelaide Bank',
            self::CBFC => 'Commonwealth (CBFC)',
            self::CapitalFinance => 'Capital Finance',
            self::NationalAustraliaBank => 'National Australia Bank',
            self::StGeorge => 'St George',
            self::Westpac => 'Westpac Banking Corporation',
            self::BankOfMelbourne => 'Bank of Melbourne',
            default => $this->value
        };
    }
}
