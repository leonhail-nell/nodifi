<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum\Lender;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;
use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Values\FinancialInstitution;
use Spatie\Enum\Enum;
use UnitEnum;

enum LenderName: string implements HasLabel, Nodifiable
{
    use Labellable;
    use MapsToLender;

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

    public static function lenderDefault(): UnitEnum|Enum|null
    {
        return static::Other;
    }

    public static function map(): array
    {
        return [
            FinancialInstitution::ANZ()->value => static::ANZ->value,
            FinancialInstitution::adelaidebank()->value => static::BendigoAdelaideBank->value,
            FinancialInstitution::bankOfMelbourne()->value => static::BankOfMelbourne->value,
            FinancialInstitution::bankOfQueensland()->value => static::BankOfQueensland->value,
            FinancialInstitution::bankOfSouthAustralia()->value => static::BankSA->value,
            FinancialInstitution::macquarie()->value => static::MacquarieBank->value,
            FinancialInstitution::NAB()->value => static::NationalAustraliaBank->value,
            FinancialInstitution::other()->value => static::Other->value,
            FinancialInstitution::stGeorge()->value => static::StGeorgeBank->value,
            FinancialInstitution::suncorpMetway()->value => static::SuncorpBank->value,
            FinancialInstitution::westpac()->value => static::Westpac->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return FinancialInstitution::class;
    }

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
