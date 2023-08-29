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
        return self::Other;
    }

    public static function map(): array
    {
        return [
            FinancialInstitution::ANZ()->value => self::ANZ->value,
            FinancialInstitution::adelaidebank()->value => self::BendigoAdelaideBank->value,
            FinancialInstitution::bankOfMelbourne()->value => self::BankOfMelbourne->value,
            FinancialInstitution::bankOfQueensland()->value => self::BankOfQueensland->value,
            FinancialInstitution::bankOfSouthAustralia()->value => self::BankSA->value,
            FinancialInstitution::CBA()->value => self::CommonwealthBank->value,
            FinancialInstitution::macquarie()->value => self::MacquarieBank->value,
            FinancialInstitution::NAB()->value => self::NationalAustraliaBank->value,
            FinancialInstitution::other()->value => self::Other->value,
            FinancialInstitution::stGeorge()->value => self::StGeorgeBank->value,
            FinancialInstitution::suncorpMetway()->value => self::SuncorpBank->value,
            FinancialInstitution::westpac()->value => self::Westpac->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return FinancialInstitution::class;
    }

    public function label(): string
    {
        return match ($this) {
            self::ANZ => 'ANZ (ESANDA)',
            self::BankOfQueensland => 'Bank of Queensland',
            self::BendigoAdelaideBank => 'Bendigo & Adelaide Bank',
            self::CapitalFinance => 'Capital Finance',
            self::CommonwealthBank => 'Commonwealth (CBFC)',
            self::GE => 'GE',
            self::MacquarieBank => 'Macquarie',
            self::NationalAustraliaBank => 'National Australia Bank',
            self::StGeorgeBank => 'St George',
            self::SuncorpBank => 'Suncorp',
            self::Westpac => 'Westpac',
            self::BankSA => 'Bank SA',
            self::BankOfMelbourne => 'Bank Of Melbourne',
            self::Other => 'Other',
            default => $this->value
        };
    }
}
