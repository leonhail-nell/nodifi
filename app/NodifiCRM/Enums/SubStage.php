<?php

declare(strict_types=1);

namespace App\NodifiCRM\Enums;

use App\Nodifi\Enum\Values\ApplicationStage;

enum SubStage: string
{
    case Active = 'Active';

    case AppDocsReceivedNotChecked = 'App Docs Received - Not Checked';

    case ApplicationFormsSent = 'Application Forms Sent';

    case ApplicationReview = 'Application Review';

    case ApprovedWithConditions = 'Approved with Conditions';

    case AttemptedContact = 'Attempted Contact';

    case ClosedLost = 'Closed Lost';

    case ClosedWon = 'Closed Won';

    case DeferredByLender = 'Deferred by Lender';

    case DocsReceivedNotChecked = 'Docs Received - Not Checked';

    case DocumentsSentToClient = 'Documents Sent to Client';

    case FinalApproval = 'Final Approval';

    case InsuranceOfferingSent = 'Insurance Offering Sent';

    case LenderSubmissionFailed = 'Lender Submission Failed';

    case LoanDocsRequested = 'Loan Docs Requested';

    case New = 'New';

    case OwnerAssigned = 'Owner Assigned';

    case PartDocsReceived = 'Part Docs Received';

    case ReadyForSubmission = 'Ready for Submission';

    case ReferredByLender = 'Referred by Lender';

    case ReferredOut = 'Referred Out';

    case ResubmittedForApproval = 'Resubmitted for Approval';

    case ResubmissionRequested = 'Resubmission Requested';

    case SentForSettlement = 'Sent for Settlement';

    case SettlementReworkRequired = 'Settlement Rework Required';

    case SubmittedToLender = 'Submitted to Lender';

    case SuspendedSettlement = 'Suspended Settlement';

    case TaxInvoiceRequested = 'Tax Invoice Requested';

    case WaitingOnDocs = 'Waiting on Docs';

    case WithSourcingAgent = 'With Sourcing Agent';

    public static function tryFromApplicationStage(?ApplicationStage $stage): ?self
    {
        return match ($stage) {
            ApplicationStage::active() => self::Active,
            ApplicationStage::waitingOnDocs() => self::WaitingOnDocs,
            ApplicationStage::appDocsReceivedNotChecked() => self::AppDocsReceivedNotChecked,
            ApplicationStage::applicationFormsSent() => self::ApplicationFormsSent,
            ApplicationStage::readyForSubmission(),
            ApplicationStage::submittingToTarget() => self::ReadyForSubmission,
            ApplicationStage::applicationReview() => self::ApplicationReview,
            ApplicationStage::submittedToLender() => self::SubmittedToLender,
            ApplicationStage::referredByLender() => self::ReferredByLender,
            ApplicationStage::deferredByLender() => self::DeferredByLender,
            ApplicationStage::approvedWithConditions() => self::ApprovedWithConditions,
            ApplicationStage::taxInvoiceRequested() => self::TaxInvoiceRequested,
            ApplicationStage::insuranceOfferingSent() => self::InsuranceOfferingSent,
            ApplicationStage::finalModificationsRFS() => self::ResubmissionRequested,
            ApplicationStage::finalModificationsWOAA() => self::ResubmittedForApproval,
            ApplicationStage::finalModificationsApproved() => self::FinalApproval,
            ApplicationStage::loanDocsRequested() => self::LoanDocsRequested,
            ApplicationStage::documentsSentToClient() => self::DocumentsSentToClient,
            ApplicationStage::partDocsReceived() => self::PartDocsReceived,
            ApplicationStage::docsReceivedNotChecked() => self::DocsReceivedNotChecked,
            ApplicationStage::sentForSettlement() => self::SentForSettlement,
            ApplicationStage::suspendedSettlement() => self::SuspendedSettlement,
            ApplicationStage::committedReworkRequired() => self::SettlementReworkRequired,
            ApplicationStage::closedLost(),
            ApplicationStage::lost() => self::ClosedLost,
            ApplicationStage::referredOut() => self::ReferredOut,
            ApplicationStage::closedWon(),
            ApplicationStage::won() => self::ClosedWon,
            ApplicationStage::submissionToTargetFailed() => self::LenderSubmissionFailed,
            ApplicationStage::new() => self::New,
            ApplicationStage::attemptedContact() => self::AttemptedContact,
            ApplicationStage::ownerAssigned() => self::OwnerAssigned,
            ApplicationStage::withSourcingAgent() => self::WithSourcingAgent,
            default => null,
        };
    }
}
