<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum\Liability;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;
use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Kinds\Liability;

enum LiabilityType: string implements HasLabel, Nodifiable
{
    use Labellable;
    use MapsToLender;

    case HomeLoan = 'HomeLoan';

    case InvestmentLoan = 'InvestmentLoan';

    case EFLoans = 'EFLoans';

    case PersonalLoan = 'PersonalLoan';

    case NovatedLease = 'NovatedLease';

    case CreditCards = 'CreditCards';

    case Overdraft = 'Overdraft';

    case BusinessLoan = 'BusinessLoan';

    case TaxDebt = 'TaxDebt';

    case Other = 'Other';

    public static function map(): array
    {
        return [
            Liability::mortgageOwnerOccupied()->value => self::HomeLoan->value,
            Liability::mortgageInvestment()->value => self::InvestmentLoan->value,
            Liability::creditCard()->value => self::CreditCards->value,
            Liability::fuelCard()->value => self::Other->value,
            Liability::lineOfCreditUnsecured()->value => self::Other->value,
            Liability::overdraft()->value => self::Overdraft->value,
            Liability::storeCard()->value => self::Other->value,
            Liability::carLoan()->value => self::Other->value,
            Liability::novatedLease()->value => self::NovatedLease->value,
            Liability::otherAssetLoan()->value => self::Other->value,
            Liability::interestFreeNonCard()->value => self::Other->value,
            Liability::loanAsGuarantor()->value => self::Other->value,
            Liability::otherLoan()->value => self::Other->value,
            Liability::payDayLoan()->value => self::Other->value,
            Liability::unsecuredPersonalLoan()->value => self::PersonalLoan->value,
            Liability::HECSHELP()->value => self::Other->value,
            Liability::otherLiability()->value => self::Other->value,
            Liability::outstandingTaxation()->value => self::Other->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return Liability::class;
    }

    public function label(): string
    {
        return match ($this) {
            self::HomeLoan => 'Home Loan',
            self::InvestmentLoan => 'Investment Loan',
            self::EFLoans => 'EF Loan',
            self::PersonalLoan => 'Personal Loan',
            self::NovatedLease => 'Novated Lease',
            self::CreditCards => 'Credit Card',
            self::Overdraft => 'Overdraft',
            self::BusinessLoan => 'Business Loan',
            self::TaxDebt => 'Tax Debt',
            self::Other => 'Other',
            default => $this->value
        };
    }
}
