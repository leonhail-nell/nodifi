<?php

declare(strict_types=1);

namespace App\Enums\CommercialLending;

use App\Enums\Concerns\TriesFromNull;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum Product: string
{
    use TriesFromNull;

    case CommercialTermLoan = 'Commercial Term Loan';

    case Overdraft = 'Overdraft';

    case LOC = 'LOC';

    case TermLoanLeaseDoc = 'Term Loan - Lease Doc';

    case TermLoanSMSF = 'Term Loan - SMSF';

    case TermLoanNoDoc = 'Term Loan - No Doc';

    case TermLoanLowMidAltDoc = 'Term Loan - Low/Mid/Alt Doc';

    case LeaseDoc = 'Lease Doc';

    case SMSF = 'SMSF';

    case NoDoc = 'No Doc';

    case LowDoc = 'Low Doc';

    case InvoiceFinancing = 'Invoice Financing';

    case TradeFacilities = 'Trade Facilities';

    case CorporateCreditCard = 'Corporate Credit Card';

    case FXLimit = 'FX Limit';

    case Derivatives = 'Derivatives';

    case AssetFinance = 'Asset Finance';

    case MultiOptionalLimit = 'Multi-Optional Limit';

    case AssetFinanceMasterLimit = 'Asset Finance Master Limit';

    case MortgagePropertyLoans = 'Mortgage / Property Loans';

    case BillFacility = 'Bill Facility';

    case CommercialLendingFacility = 'Commercial Lending Facility';

    case Other = 'Other';
}
