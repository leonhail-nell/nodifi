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
            static::BankOfQueensland => 'Bank of Queensland',
            static::BedigoAdelaideBank => 'Bedigo & Adelaide Bank',
            static::CBFC => 'Commonwealth (CBFC)',
            static::CapitalFinance => 'Capital Finance',
            static::NationalAustraliaBank => 'National Australia Bank',
            static::StGeorge => 'St George',
            static::Westpac => 'Westpac Banking Corporation',
            static::BankOfMelbourne => 'Bank of Melbourne',
            default => $this->value
        };
    }
}
