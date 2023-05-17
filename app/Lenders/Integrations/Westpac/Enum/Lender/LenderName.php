<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum\Lender;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;

enum LenderName: string implements HasLabel
{
    use Labellable;

    case ANZ = 'ANZ';

    case BankOfQueensland = 'BankOfQueensland';

    case BendigoAdelaideBank = 'BendigoAdelaideBank';

    case CapitalFinance = 'CapitalFinance';

    case CommonwealthBank = 'CommonwealthBank';

    case GE = 'GE';

    case MacquarieBank = 'MacquarieBank';

    case NationalAustraliaBank = 'NationalAustraliaBank';

    case StGeorgeBank = 'StGeorgeBank';

    case SuncorpBank = 'SuncorpBank';

    case Westpac = 'Westpac';

    case BankSA = 'BankSA';

    case BankOfMelbourne = 'BankOfMelbourne';

    case Other = 'Other';

    public function label(): string
    {
        return match ($this) {
            static::ANZ => 'ANZ (ESANDA)',
            static::BankOfQueensland => 'Bank of Queensland',
            static::BendigoAdelaideBank => 'Bendigo & Adelaide Bank',
            static::CapitalFinance => 'Capital Finance',
            static::CommonwealthBank => 'Commonwealth (CBFC)',
            static::GE => 'GE',
            static::MacquarieBank => 'Macquarie',
            static::NationalAustraliaBank => 'National Australia Bank',
            static::StGeorgeBank => 'St George',
            static::SuncorpBank => 'Suncorp',
            static::Westpac => 'Westpac',
            static::BankSA => 'Bank SA',
            static::BankOfMelbourne => 'Bank Of Melbourne',
            static::Other => 'Other',
            default => $this->value
        };
    }
}
