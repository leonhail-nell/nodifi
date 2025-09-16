<?php

declare(strict_types=1);

namespace App\Equifax\Enums;

use App\Enums\Concerns\TriesFromNull;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum CommercialAccountTypeCode: string
{
    use TriesFromNull;

    case BridgingFinance = 'BF';

    case BillOfSale = 'BS';

    case CashOnDelivery = 'CD';

    case Cheque = 'CH';

    case CreditCard = 'CP';

    case CommercialRental = 'CR';

    case Dealership = 'D';

    case DeferredPaymentDebitCard = 'DB';

    case FactoredAccount = 'F';

    case HirePurchase = 'HC';

    case Leasing = 'L';

    case LendingProposal = 'LP';

    case BankOverdraft = 'OD';

    case PremiumFinance = 'PF';

    case PPersonalLoan = 'PL';

    case RealEstateMortgage = 'RM';

    case SearchRequest = 'SR';

    case TradeFinance = 'TF';

    case TelecommunicationServices = 'TC';

    case Utilities = 'UA';

    case WholesaleFinance = 'WF';

    case SevenDayAccount = '7';

    case ThirtyDayAccount = '30';

    case SixtyDayAccount = '60';

    case NinetyDayAccount = '90';
}
