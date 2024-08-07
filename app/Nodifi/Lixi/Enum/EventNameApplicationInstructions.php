<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self additionalInformationFollowUp()
 * @method static self additionalInformationHasBeenRequested()
 * @method static self applicationReceived()
 * @method static self applicationRegistered()
 * @method static self applicationSent()
 * @method static self awaitingSupportingDocuments()
 * @method static self cancelled()
 * @method static self comment()
 * @method static self commissionPaid()
 * @method static self conditionallyApproved()
 * @method static self creditAssessmentCommenced()
 * @method static self creditCheckOrdered()
 * @method static self creditCheckReceived()
 * @method static self declined()
 * @method static self discharged()
 * @method static self duplicateSubmission()
 * @method static self employmentCheckCommenced()
 * @method static self employmentCheckCompleted()
 * @method static self employmentCheckDelayed()
 * @method static self errorOnSubmission()
 * @method static self LMIOrdered()
 * @method static self LMIResponseReceived()
 * @method static self loanDocumentsCertifiedForSettlement()
 * @method static self loanDocumentsErrorMessageReturned()
 * @method static self loanDocumentsFollowUp()
 * @method static self loanDocumentsIssued()
 * @method static self loanDocumentsPreparationCommenced()
 * @method static self loanDocumentsProduced()
 * @method static self loanDocumentsProducedAndReturnedToLender()
 * @method static self loanDocumentsQualityControlRejected()
 * @method static self loanDocumentsQualityControlSuccess()
 * @method static self loanDocumentsReIssued()
 * @method static self loanDocumentsReissueRequestSent()
 * @method static self loanDocumentsReceived()
 * @method static self loanDocumentsRequestReceived()
 * @method static self loanDocumentsRequestSent()
 * @method static self loanDocumentsReturnedEnquiry()
 * @method static self loanDocumentsAndRequirementsComplete()
 * @method static self loanDocumentsAndRequirementsIncomplete()
 * @method static self loanFundedByLender()
 * @method static self payoutFigureReceived()
 * @method static self payoutFigureRejected()
 * @method static self preApproved()
 * @method static self progressPaymentComplete()
 * @method static self progressPaymentMessage()
 * @method static self readyForProgressPayment()
 * @method static self readyForSettlement()
 * @method static self referredForCreditAssessment()
 * @method static self referredToBroker()
 * @method static self referredToMortgageInsurer()
 * @method static self revertedForRework()
 * @method static self revertedToCapture()
 * @method static self securityDocumentsSentToCustodian()
 * @method static self securityDocumentsSentToLender()
 * @method static self securityPacketReceived()
 * @method static self securityRegistered()
 * @method static self serviceCoordinatorAssigned()
 * @method static self settlementCancelled()
 * @method static self settlementCompleted()
 * @method static self settlementDateBooked()
 * @method static self settlementDateConfirmed()
 * @method static self settlementDateEstimated()
 * @method static self settlementDelayed()
 * @method static self settlementFundsReceived()
 * @method static self settlementRebooked()
 * @method static self solicitorInstructed()
 * @method static self solicitorInstructionReceived()
 * @method static self supportingDocumentsDeterminedToBeIncomplete()
 * @method static self supportingDocumentsHaveBeenVerified()
 * @method static self supportingDocumentsReceived()
 * @method static self titleSearchOrdered()
 * @method static self titleSearchReceived()
 * @method static self unconditionallyApproved()
 * @method static self valuationApproved()
 * @method static self valuationCancelled()
 * @method static self valuationNotRequired()
 * @method static self valuationOrdered()
 * @method static self valuationReceived()
 * @method static self variationInitialised()
 * @method static self withdrawn()
 * @method static bool isAdditionalInformationFollowUp(int|string $value = null)
 * @method static bool isAdditionalInformationHasBeenRequested(int|string $value = null)
 * @method static bool isApplicationReceived(int|string $value = null)
 * @method static bool isApplicationRegistered(int|string $value = null)
 * @method static bool isApplicationSent(int|string $value = null)
 * @method static bool isAwaitingSupportingDocuments(int|string $value = null)
 * @method static bool isCancelled(int|string $value = null)
 * @method static bool isComment(int|string $value = null)
 * @method static bool isCommissionPaid(int|string $value = null)
 * @method static bool isConditionallyApproved(int|string $value = null)
 * @method static bool isCreditAssessmentCommenced(int|string $value = null)
 * @method static bool isCreditCheckOrdered(int|string $value = null)
 * @method static bool isCreditCheckReceived(int|string $value = null)
 * @method static bool isDeclined(int|string $value = null)
 * @method static bool isDischarged(int|string $value = null)
 * @method static bool isDuplicateSubmission(int|string $value = null)
 * @method static bool isEmploymentCheckCommenced(int|string $value = null)
 * @method static bool isEmploymentCheckCompleted(int|string $value = null)
 * @method static bool isEmploymentCheckDelayed(int|string $value = null)
 * @method static bool isErrorOnSubmission(int|string $value = null)
 * @method static bool isLMIOrdered(int|string $value = null)
 * @method static bool isLMIResponseReceived(int|string $value = null)
 * @method static bool isLoanDocumentsCertifiedForSettlement(int|string $value = null)
 * @method static bool isLoanDocumentsErrorMessageReturned(int|string $value = null)
 * @method static bool isLoanDocumentsFollowUp(int|string $value = null)
 * @method static bool isLoanDocumentsIssued(int|string $value = null)
 * @method static bool isLoanDocumentsPreparationCommenced(int|string $value = null)
 * @method static bool isLoanDocumentsProduced(int|string $value = null)
 * @method static bool isLoanDocumentsProducedAndReturnedToLender(int|string $value = null)
 * @method static bool isLoanDocumentsQualityControlRejected(int|string $value = null)
 * @method static bool isLoanDocumentsQualityControlSuccess(int|string $value = null)
 * @method static bool isLoanDocumentsReIssued(int|string $value = null)
 * @method static bool isLoanDocumentsReissueRequestSent(int|string $value = null)
 * @method static bool isLoanDocumentsReceived(int|string $value = null)
 * @method static bool isLoanDocumentsRequestReceived(int|string $value = null)
 * @method static bool isLoanDocumentsRequestSent(int|string $value = null)
 * @method static bool isLoanDocumentsReturnedEnquiry(int|string $value = null)
 * @method static bool isLoanDocumentsAndRequirementsComplete(int|string $value = null)
 * @method static bool isLoanDocumentsAndRequirementsIncomplete(int|string $value = null)
 * @method static bool isLoanFundedByLender(int|string $value = null)
 * @method static bool isPayoutFigureReceived(int|string $value = null)
 * @method static bool isPayoutFigureRejected(int|string $value = null)
 * @method static bool isPreApproved(int|string $value = null)
 * @method static bool isProgressPaymentComplete(int|string $value = null)
 * @method static bool isProgressPaymentMessage(int|string $value = null)
 * @method static bool isReadyForProgressPayment(int|string $value = null)
 * @method static bool isReadyForSettlement(int|string $value = null)
 * @method static bool isReferredForCreditAssessment(int|string $value = null)
 * @method static bool isReferredToBroker(int|string $value = null)
 * @method static bool isReferredToMortgageInsurer(int|string $value = null)
 * @method static bool isRevertedForRework(int|string $value = null)
 * @method static bool isRevertedToCapture(int|string $value = null)
 * @method static bool isSecurityDocumentsSentToCustodian(int|string $value = null)
 * @method static bool isSecurityDocumentsSentToLender(int|string $value = null)
 * @method static bool isSecurityPacketReceived(int|string $value = null)
 * @method static bool isSecurityRegistered(int|string $value = null)
 * @method static bool isServiceCoordinatorAssigned(int|string $value = null)
 * @method static bool isSettlementCancelled(int|string $value = null)
 * @method static bool isSettlementCompleted(int|string $value = null)
 * @method static bool isSettlementDateBooked(int|string $value = null)
 * @method static bool isSettlementDateConfirmed(int|string $value = null)
 * @method static bool isSettlementDateEstimated(int|string $value = null)
 * @method static bool isSettlementDelayed(int|string $value = null)
 * @method static bool isSettlementFundsReceived(int|string $value = null)
 * @method static bool isSettlementRebooked(int|string $value = null)
 * @method static bool isSolicitorInstructed(int|string $value = null)
 * @method static bool isSolicitorInstructionReceived(int|string $value = null)
 * @method static bool isSupportingDocumentsDeterminedToBeIncomplete(int|string $value = null)
 * @method static bool isSupportingDocumentsHaveBeenVerified(int|string $value = null)
 * @method static bool isSupportingDocumentsReceived(int|string $value = null)
 * @method static bool isTitleSearchOrdered(int|string $value = null)
 * @method static bool isTitleSearchReceived(int|string $value = null)
 * @method static bool isUnconditionallyApproved(int|string $value = null)
 * @method static bool isValuationApproved(int|string $value = null)
 * @method static bool isValuationCancelled(int|string $value = null)
 * @method static bool isValuationNotRequired(int|string $value = null)
 * @method static bool isValuationOrdered(int|string $value = null)
 * @method static bool isValuationReceived(int|string $value = null)
 * @method static bool isVariationInitialised(int|string $value = null)
 * @method static bool isWithdrawn(int|string $value = null)
 */
class EventNameApplicationInstructions extends Enum
{
    protected static function values(): array
    {
        return [
            'additionalInformationFollowUp' => 'Additional Information Follow Up',
            'additionalInformationHasBeenRequested' => 'Additional Information Has Been Requested',
            'applicationReceived' => 'Application Received',
            'applicationRegistered' => 'Application Registered',
            'applicationSent' => 'Application Sent',
            'awaitingSupportingDocuments' => 'Awaiting Supporting Documents',
            'cancelled' => 'Cancelled',
            'comment' => 'Comment',
            'commissionPaid' => 'Commission Paid',
            'conditionallyApproved' => 'Conditionally Approved',
            'creditAssessmentCommenced' => 'Credit Assessment Commenced',
            'creditCheckOrdered' => 'Credit Check Ordered',
            'creditCheckReceived' => 'Credit Check Received',
            'declined' => 'Declined',
            'discharged' => 'Discharged',
            'duplicateSubmission' => 'Duplicate Submission',
            'employmentCheckCommenced' => 'Employment Check Commenced',
            'employmentCheckCompleted' => 'Employment Check Completed',
            'employmentCheckDelayed' => 'Employment Check Delayed',
            'errorOnSubmission' => 'Error on Submission',
            'LMIOrdered' => 'LMI Ordered',
            'LMIResponseReceived' => 'LMI Response Received',
            'loanDocumentsCertifiedForSettlement' => 'Loan Documents Certified for Settlement',
            'loanDocumentsErrorMessageReturned' => 'Loan Documents Error Message Returned',
            'loanDocumentsFollowUp' => 'Loan Documents Follow Up',
            'loanDocumentsIssued' => 'Loan Documents Issued',
            'loanDocumentsPreparationCommenced' => 'Loan Documents Preparation Commenced',
            'loanDocumentsProduced' => 'Loan Documents Produced',
            'loanDocumentsProducedAndReturnedToLender' => 'Loan Documents Produced and Returned to Lender',
            'loanDocumentsQualityControlRejected' => 'Loan Documents Quality Control Rejected',
            'loanDocumentsQualityControlSuccess' => 'Loan Documents Quality Control Success',
            'loanDocumentsReIssued' => 'Loan Documents Re-Issued',
            'loanDocumentsReIssueRequestSent' => 'Loan Documents Re-issue Request Sent',
            'loanDocumentsReceived' => 'Loan Documents Received',
            'loanDocumentsRequestReceived' => 'Loan Documents Request Received',
            'loanDocumentsRequestSent' => 'Loan Documents Request Sent',
            'loanDocumentsReturnedEnquiry' => 'Loan Documents Returned Enquiry',
            'loanDocumentsAndRequirementsComplete' => 'Loan Documents and Requirements Complete',
            'loanDocumentsAndRequirementsIncomplete' => 'Loan Documents and Requirements Incomplete',
            'loanFundedByLender' => 'Loan Funded by Lender',
            'payoutFigureReceived' => 'Payout Figure Received',
            'payoutFigureRejected' => 'Payout Figure Rejected',
            'preApproved' => 'PreApproved',
            'progressPaymentComplete' => 'Progress Payment Complete',
            'progressPaymentMessage' => 'Progress Payment Message',
            'readyForProgressPayment' => 'Ready for Progress Payment',
            'readyForSettlement' => 'Ready for Settlement',
            'referredForCreditAssessment' => 'Referred for Credit Assessment',
            'referredToBroker' => 'Referred to Broker',
            'referredToMortgageInsurer' => 'Referred to Mortgage Insurer',
            'revertedForRework' => 'Reverted for Rework',
            'revertedToCapture' => 'Reverted to Capture',
            'securityDocumentsSentToCustodian' => 'Security Documents Sent to Custodian',
            'securityDocumentsSentToLender' => 'Security Documents Sent to Lender',
            'securityPacketReceived' => 'Security Packet Received',
            'securityRegistered' => 'Security Registered',
            'serviceCoordinatorAssigned' => 'Service Coordinator Assigned',
            'settlementCancelled' => 'Settlement Cancelled',
            'settlementCompleted' => 'Settlement Completed',
            'settlementDateBooked' => 'Settlement Date Booked',
            'settlementDateConfirmed' => 'Settlement Date Confirmed',
            'settlementDateEstimated' => 'Settlement Date Estimated',
            'settlementDelayed' => 'Settlement Delayed',
            'settlementFundsReceived' => 'Settlement Funds Received',
            'settlementRebooked' => 'Settlement Rebooked',
            'solicitorInstructed' => 'Solicitor Instructed',
            'solicitorInstructionReceived' => 'Solicitor Instruction Received',
            'supportingDocumentsDeterminedToBeIncomplete' => 'Supporting Documents Determined to Be Incomplete',
            'supportingDocumentsHaveBeenVerified' => 'Supporting Documents Have Been Verified',
            'supportingDocumentsReceived' => 'Supporting Documents Received',
            'titleSearchOrdered' => 'Title Search Ordered',
            'titleSearchReceived' => 'Title Search Received',
            'unconditionallyApproved' => 'Unconditionally Approved',
            'valuationApproved' => 'Valuation Approved',
            'valuationCancelled' => 'Valuation Cancelled',
            'valuationNotRequired' => 'Valuation Not Required',
            'valuationOrdered' => 'Valuation Ordered',
            'valuationReceived' => 'Valuation Received',
            'variationInitialised' => 'Variation Initialised',
            'withdrawn' => 'Withdrawn',
        ];
    }
}
