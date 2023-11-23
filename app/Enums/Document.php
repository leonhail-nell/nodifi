<?php

declare(strict_types=1);

namespace App\Enums;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum Document: string
{
    case BestInterestDutyDocument = 'Best Interest Duty Document';

    case CreditGuideAndQuote = 'Credit Quide and Quote';

    case PrivacyDisclosure = 'Privacy Disclosure';

    case CreditProposalDisclosureDocument = 'Credit Proposal Disclosure Document';

    case TaxInvoiceRequest = 'Tax Invoice Request';

    case BrokerageAndOriginationFeeInvoice = 'Brokerage And Origination Fee Invoice';
}
