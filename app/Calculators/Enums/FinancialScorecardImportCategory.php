<?php

declare(strict_types=1);

namespace App\Calculators\Enums;

use App\Enums\Concerns\TriesFromNull;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript()]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum FinancialScorecardImportCategory: string
{
    use TriesFromNull;

    case AccountsPayable = 'Accounts Payable';

    case AccountsReceivable = 'Accounts Receivable';

    case Cash = 'Cash';

    case CostOfGoodsSold = 'Cost of Goods Sold';

    case DepreciationAndAmortisation = 'Depreciation & Amortisation';

    case Dividends = 'Dividends';

    case FixedAssets = 'Fixed Assets';

    case InterestPaid = 'Interest Paid';

    case Inventory = 'Inventory';

    case LoansCurrent = 'Loans - Current';

    case LoansNonCurrent = 'Loans - Non Current';

    case NetProfitBeforeTax = 'Net Profit Before Tax';

    case OperatingRevenue = 'Operating Revenue';

    case TaxPaid = 'Tax Paid';

    case TotalAssets = 'Total Assets';

    case TotalCurrentAssets = 'Total Current Assets';

    case TotalCurrentLiabilities = 'Total Current Liabilities';

    case TotalLiabilities = 'Total Liabilities';
}
