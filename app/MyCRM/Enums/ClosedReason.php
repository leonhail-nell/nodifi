<?php

declare(strict_types=1);

namespace App\MyCRM\Enums;

enum ClosedReason: string
{
    case ClientNotHappyWithRateRepayment = 'ClientNotHappyWithRateRepayment';

    case ClosedViaSmsReply = 'ClosedViaSmsReply';

    case ContactInfoNumberNotConnected = 'ContactInfoNumberNotConnected';

    case ContactInfoWrongNumber = 'ContactInfoWrongNumber';

    case CreditHistory3OrMorePayDayLoans = 'CreditHistory3OrMorePayDayLoans';

    case CreditHistoryBankrupt = 'CreditHistoryBankrupt';

    case CreditHistoryUnpaidDefaults = 'CreditHistoryUnpaidDefaults';

    case DepositRequirements = 'DepositRequirements';

    case DoesNotMeetMinimumLenderRequirements = 'DoesNotMeetMinimumLenderRequirements';

    case DuplicateCase = 'DuplicateCase';

    case FamilyEmergency = 'FamilyEmergency';

    case HomeLoanRedraw = 'HomeLoanRedraw';

    case LoanAmountPurpose = 'LoanAmountPurpose';

    case LostToBank = 'LostToBank';

    case LostToBroker = 'LostToBroker';

    case LostToCash = 'LostToCash';

    case LostToDealer = 'LostToDealer';

    case MinimumCommercialRequirements = 'MinimumCommercialRequirements';

    case NoResponseFromClient = 'NoResponseFromClient';

    case PoorBankStatementConduct = 'PoorBankStatementConduct';

    case PoorPaymentHistory = 'PoorPaymentHistory';

    case PoorReferencesEmployment = 'PoorReferencesEmployment';

    case PoorReferencesResidential = 'PoorReferencesResidential';

    case ResidencyStatus = 'ResidencyStatus';

    case ServicingCentrelinkNewStart = 'ServicingCentrelinkNewStart';

    case SupportDocumentsNotProvided = 'SupportDocumentsNotProvided';

    case UnderAge = 'UnderAge';

    case UndisclosedDebtsLiabilities = 'UndisclosedDebtsLiabilities';

    case Declined = 'Declined';

    case NotProceededWith = 'NotProceededWith';
}
