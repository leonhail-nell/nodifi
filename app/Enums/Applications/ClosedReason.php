<?php

declare(strict_types=1);

namespace App\Enums\Applications;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum ClosedReason: string
{
    case ClientNotHappyWithRateRepayment = 'Client not happy with Rate/Repayment';

    case ClosedViaSmsReply = 'Closed via SMS Reply';

    case ContactInfoNumberNotConnected = 'Contact Info - Number Not Connected';

    case ContactInfoWrongNumber = 'Contact Info - Wrong Number';

    case CreditHistory3OrMorePayDayLoans = 'Credit History - 3 or More Pay Day Loans';

    case CreditHistoryBankrupt = 'Credit History - Bankrupt';

    case CreditHistoryUnpaidDefaults = 'Credit History - Unpaid Defaults';

    case DepositRequirements = 'Deposit Requirements';

    case DoesNotMeetMinimumLenderRequirements = 'Does not meet minimum lender requirements';

    case DuplicateCase = 'Duplicate Case';

    case FamilyEmergency = 'Family Emergency';

    case HomeLoanRedraw = 'Home Loan redraw';

    case LoanAmountPurpose = 'Loan Amount/Purpose';

    case LostToBank = 'Lost to Bank';

    case LostToBroker = 'Lost to Broker';

    case LostToCash = 'Lost to Cash';

    case LostToDealer = 'Lost to Dealer';

    case MinimumCommercialRequirements = 'Minimum commercial requirements';

    case NoResponseFromClient = 'No Response from Client';

    case PoorBankStatementConduct = 'Poor Bank Statement Conduct';

    case PoorPaymentHistory = 'Poor Payment History';

    case PoorReferencesEmployment = 'Poor References - Employment';

    case PoorReferencesResidential = 'Poor References - Residential';

    case Qualified = 'Qualified';

    case ResidencyStatus = 'Residency Status';

    case ServicingCentrelinkNewStart = 'Servicing - Centrelink - Newstart';

    case Settled = 'Settled';

    case SupportDocumentsNotProvided = 'Support Documents Not Provided';

    case UnderAge = 'Under age';

    case UndisclosedDebtsLiabilities = 'Undisclosed Debts/Liabilities';
}
