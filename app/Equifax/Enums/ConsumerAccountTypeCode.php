<?php

declare(strict_types=1);

namespace App\Equifax\Enums;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum ConsumerAccountTypeCode: string
{
    case AutoLoan = 'AL';

    case BuyNowPayLaterFacility = 'BF';

    case BuyNowPayLaterTransaction = 'BT';

    case ContinuingCreditContract = 'CC';

    case ChargeCard = 'CA';

    case Overdraft = 'OD';

    case PersonalLoanFixedTerm = 'PF';

    case PersonalLoanRevolving = 'PR';

    case EquipmentHireOrRental = 'RE';

    case RealPropertyMortgage = 'RM';

    case TelecommunicationsServices = 'TC';

    case Utilities = 'UA';
}
