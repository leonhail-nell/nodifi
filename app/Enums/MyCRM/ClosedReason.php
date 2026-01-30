<?php

declare(strict_types=1);

namespace App\Enums\MyCRM;

use App\Enums\Applications as Nodifi;

enum ClosedReason: string
{
    case ClientNotHappyWithRateRepayment = 'Client not happy with Rate/Repayment';

    case ClosedViaSmsReply = 'Closed via SMS Reply';

    case ContactInfoNumberNotConnected = 'Contact Info - Number Not Connected';

    case ContactInfoWrongNumber = 'Contact Info - Wrong Number';

    case CreditHistory3OrMorePayDayLoans = 'Credit History - 3 or More Pay Day Loans';

    case CreditHistoryBankrupt = 'Credit History - Bankrupt';

    case CreditHistoryUnpaidDefaults = 'Credit History - Unpaid Defaults';

    case Declined = 'Declined';

    case DepositRequirements = 'Deposit Requirements';

    case DoesNotMeetMinimumLenderRequirements = 'Does not meet minimum lender requirements';

    case DuplicateCase = 'Duplicate Case';

    case FamilyEmergency = 'Family Emergency';

    case HomeLoanRedraw = 'Home Loan redraw';

    case LoanAmountPurpose = 'Loan Amount / Purpose';

    case LostToBank = 'Lost to Bank';

    case LostToBroker = 'Lost to Broker';

    case LostToCash = 'Lost to Cash';

    case LostToDealer = 'Lost to Dealer';

    case MinimumCommercialRequirements = 'Minimum commercial requirements';

    case NoResponseFromClient = 'No Response from Client';

    case NotProceededWith = 'Not Proceeded With';

    case PoorBankStatementConduct = 'Poor Bank Statement Conduct';

    case PoorPaymentHistory = 'Poor Payment History';

    case PoorReferencesEmployment = 'Poor References - Employment';

    case PoorReferencesResidential = 'Poor References - Residential';

    case ResidencyStatus = 'Residency Status';

    case ServicingCentrelinkNewStart = 'Servicing - Centrelink - NewStart';

    case SupportDocumentsNotProvided = 'Support Documents Not Provided';

    case UnderAge = 'Underage';

    case UndisclosedDebtsLiabilities = 'Undisclosed Debts/Liabilities';

    public static function tryFromNodifi(?Nodifi\ClosedReason $closedReason): ?self
    {
        return match ($closedReason) {
            Nodifi\ClosedReason::ClientNotHappyWithRateRepayment => self::ClientNotHappyWithRateRepayment,
            Nodifi\ClosedReason::ClosedViaSmsReply => self::ClosedViaSmsReply,
            Nodifi\ClosedReason::ContactInfoNumberNotConnected => self::ContactInfoNumberNotConnected,
            Nodifi\ClosedReason::ContactInfoWrongNumber => self::ContactInfoWrongNumber,
            Nodifi\ClosedReason::CreditHistory3OrMorePayDayLoans => self::CreditHistory3OrMorePayDayLoans,
            Nodifi\ClosedReason::CreditHistoryBankrupt => self::CreditHistoryBankrupt,
            Nodifi\ClosedReason::CreditHistoryUnpaidDefaults => self::CreditHistoryUnpaidDefaults,
            Nodifi\ClosedReason::DepositRequirements => self::DepositRequirements,
            Nodifi\ClosedReason::DoesNotMeetMinimumLenderRequirements => self::DoesNotMeetMinimumLenderRequirements,
            Nodifi\ClosedReason::DuplicateCase => self::DuplicateCase,
            Nodifi\ClosedReason::FamilyEmergency => self::FamilyEmergency,
            Nodifi\ClosedReason::HomeLoanRedraw => self::HomeLoanRedraw,
            Nodifi\ClosedReason::LoanAmountPurpose => self::LoanAmountPurpose,
            Nodifi\ClosedReason::LostToBank => self::LostToBank,
            Nodifi\ClosedReason::LostToBroker => self::LostToBroker,
            Nodifi\ClosedReason::LostToCash => self::LostToCash,
            Nodifi\ClosedReason::LostToDealer => self::LostToDealer,
            Nodifi\ClosedReason::MinimumCommercialRequirements => self::MinimumCommercialRequirements,
            Nodifi\ClosedReason::NoResponseFromClient => self::NoResponseFromClient,
            Nodifi\ClosedReason::PoorBankStatementConduct => self::PoorBankStatementConduct,
            Nodifi\ClosedReason::PoorPaymentHistory => self::PoorPaymentHistory,
            Nodifi\ClosedReason::PoorReferencesEmployment => self::PoorReferencesEmployment,
            Nodifi\ClosedReason::PoorReferencesResidential => self::PoorReferencesResidential,
            Nodifi\ClosedReason::ResidencyStatus => self::ResidencyStatus,
            Nodifi\ClosedReason::ServicingCentrelinkNewStart => self::ServicingCentrelinkNewStart,
            Nodifi\ClosedReason::SupportDocumentsNotProvided => self::SupportDocumentsNotProvided,
            Nodifi\ClosedReason::UnderAge => self::UnderAge,
            Nodifi\ClosedReason::UndisclosedDebtsLiabilities => self::UndisclosedDebtsLiabilities,
            null, Nodifi\ClosedReason::Qualified, Nodifi\ClosedReason::Settled => null,
        };
    }

    public function toNodifi(): ?Nodifi\ClosedReason
    {
        return match ($this) {
            self::ClientNotHappyWithRateRepayment => Nodifi\ClosedReason::ClientNotHappyWithRateRepayment,
            self::ClosedViaSmsReply => Nodifi\ClosedReason::ClosedViaSmsReply,
            self::ContactInfoNumberNotConnected => Nodifi\ClosedReason::ContactInfoNumberNotConnected,
            self::ContactInfoWrongNumber => Nodifi\ClosedReason::ContactInfoWrongNumber,
            self::CreditHistory3OrMorePayDayLoans => Nodifi\ClosedReason::CreditHistory3OrMorePayDayLoans,
            self::CreditHistoryBankrupt => Nodifi\ClosedReason::CreditHistoryBankrupt,
            self::CreditHistoryUnpaidDefaults => Nodifi\ClosedReason::CreditHistoryUnpaidDefaults,
            self::DepositRequirements => Nodifi\ClosedReason::DepositRequirements,
            self::DoesNotMeetMinimumLenderRequirements => Nodifi\ClosedReason::DoesNotMeetMinimumLenderRequirements,
            self::DuplicateCase => Nodifi\ClosedReason::DuplicateCase,
            self::FamilyEmergency => Nodifi\ClosedReason::FamilyEmergency,
            self::HomeLoanRedraw => Nodifi\ClosedReason::HomeLoanRedraw,
            self::LoanAmountPurpose => Nodifi\ClosedReason::LoanAmountPurpose,
            self::LostToBank => Nodifi\ClosedReason::LostToBank,
            self::LostToBroker => Nodifi\ClosedReason::LostToBroker,
            self::LostToCash => Nodifi\ClosedReason::LostToCash,
            self::LostToDealer => Nodifi\ClosedReason::LostToDealer,
            self::MinimumCommercialRequirements => Nodifi\ClosedReason::MinimumCommercialRequirements,
            self::NoResponseFromClient => Nodifi\ClosedReason::NoResponseFromClient,
            self::PoorBankStatementConduct => Nodifi\ClosedReason::PoorBankStatementConduct,
            self::PoorPaymentHistory => Nodifi\ClosedReason::PoorPaymentHistory,
            self::PoorReferencesEmployment => Nodifi\ClosedReason::PoorReferencesEmployment,
            self::PoorReferencesResidential => Nodifi\ClosedReason::PoorReferencesResidential,
            self::ResidencyStatus => Nodifi\ClosedReason::ResidencyStatus,
            self::ServicingCentrelinkNewStart => Nodifi\ClosedReason::ServicingCentrelinkNewStart,
            self::SupportDocumentsNotProvided => Nodifi\ClosedReason::SupportDocumentsNotProvided,
            self::UnderAge => Nodifi\ClosedReason::UnderAge,
            self::UndisclosedDebtsLiabilities => Nodifi\ClosedReason::UndisclosedDebtsLiabilities,
            self::Declined, self::NotProceededWith => null,
        };
    }
}
