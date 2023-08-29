<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum\FinancialAssetFinancedGood;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;
use App\Lenders\Integrations\Westpac\Contracts\SubFinancedGoodType as SubFinancedGoodTypeContract;

enum SubFinancedGoodType: string implements HasLabel, SubFinancedGoodTypeContract
{
    use Labellable;

    case Cash = 'Cash';

    case Investment = 'Investment';

    case ManagedFunds = 'ManagedFunds';

    case PensionAccount = 'PensionAccount';

    case Receiveables = 'Receiveables';

    case SharesAndDebentures = 'SharesAndDebentures';

    case Superannuation = 'Superannuation';

    case TermDeposit = 'TermDeposit';

    case TransactionAccount = 'TransactionAccount';

    case OtherFinancialAsset = 'OtherFinancialAsset';

    public function label(): string
    {
        return match ($this) {
            self::Cash => 'Cash',
            self::Investment => 'Investment',
            self::ManagedFunds => 'Managed Funds',
            self::PensionAccount => 'Pension Account',
            self::Receiveables => 'Receiveables',
            self::SharesAndDebentures => 'Shares and Debentures',
            self::Superannuation => 'Superannuation',
            self::TermDeposit => 'Term Deposit',
            self::TransactionAccount => 'Transaction Account',
            self::OtherFinancialAsset => 'Other',
            default => $this->value
        };
    }
}
