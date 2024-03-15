<?php

declare(strict_types=1);

namespace App\Equifax\Enums;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum AccountTypeCode: string
{
    case CommBridgingFinance = 'BF';

    case CommBillOfSale = 'BS';

    case CommCashOnDelivery = 'CD';

    case CommCheque = 'CH';

    case CommCreditCard = 'CP';

    case CommCommercialRental = 'CR';

    case CommDealership = 'D';

    case CommDeferredPaymentDebitCard = 'DB';

    case CommFactoredAccount = 'F';

    case CommHirePurchase = 'HC';

    case CommLeasing = 'L';

    case CommLendingProposal = 'LP';

    case CommBankOverdraft = 'OD';

    case CommPremiumFinance = 'PF';

    case CommPersonalLoan = 'PL';

    case CommRealEstateMortgage = 'RM';

    case CommSearchRequest = 'SR';

    case CommTradeFinance = 'TF';

    case CommTelecommunication = 'TC';

    case CommUtilities = 'UA';

    case CommWholesaleFinance = 'WF';

    case CommSevenDayAccount = '7';

    case CommThirtyDayAccount = '30';

    case CommSixtyDayAccount = '60';

    case CommNinetyDayAccount = '90';

    case CommConAutoLoan = 'AL';

    case CommConBuyNowPayLaterTransaction = 'BT';

    case ConContinuingCreditContract = 'CC';

    case ConChargeCard = 'CA';

    case ConPersonalLoanRevolving = 'PR';

    case ConEquipmentRental = 'RE';

    case ConAllOtherAccountTypes = 'AO';
}
