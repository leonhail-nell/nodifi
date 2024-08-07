<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self applicationReceived()
 * @method static self applicationRegistered()
 * @method static self applicationSent()
 * @method static self applicationSettled()
 * @method static self cancelled()
 * @method static self conditionallyApproved()
 * @method static self declined()
 * @method static self indicativelyApproved()
 * @method static self loanDocumentsIssued()
 * @method static self loanDocumentsReceived()
 * @method static self preApproved()
 * @method static self readyForSettlement()
 * @method static self referredToAssessor()
 * @method static self revertedForRework()
 * @method static self revertedToCapture()
 * @method static self unconditionallyApproved()
 * @method static self withdrawn()
 * @method static bool isApplicationReceived(int|string $value = null)
 * @method static bool isApplicationRegistered(int|string $value = null)
 * @method static bool isApplicationSent(int|string $value = null)
 * @method static bool isApplicationSettled(int|string $value = null)
 * @method static bool isCancelled(int|string $value = null)
 * @method static bool isConditionallyApproved(int|string $value = null)
 * @method static bool isDeclined(int|string $value = null)
 * @method static bool isIndicativelyApproved(int|string $value = null)
 * @method static bool isLoanDocumentsIssued(int|string $value = null)
 * @method static bool isLoanDocumentsReceived(int|string $value = null)
 * @method static bool isPreApproved(int|string $value = null)
 * @method static bool isReadyForSettlement(int|string $value = null)
 * @method static bool isReferredToAssessor(int|string $value = null)
 * @method static bool isRevertedForRework(int|string $value = null)
 * @method static bool isRevertedToCapture(int|string $value = null)
 * @method static bool isUnconditionallyApproved(int|string $value = null)
 * @method static bool isWithdrawn(int|string $value = null)
 */
class StatusNameApplicationInstructions extends Enum
{
    protected static function values(): array
    {
        return [
            'applicationReceived' => 'Application Received',
            'applicationRegistered' => 'Application Registered',
            'applicationSent' => 'Application Sent',
            'applicationSettled' => 'Application Settled',
            'cancelled' => 'Cancelled',
            'conditionallyApproved' => 'Conditionally Approved',
            'declined' => 'Declined',
            'indicativelyApproved' => 'Indicatively Approved',
            'loanDocumentsIssued' => 'Loan Documents Issued',
            'loanDocumentsReceived' => 'Loan Documents Received',
            'preApproved' => 'PreApproved',
            'readyForSettlement' => 'Ready for Settlement',
            'referredToAssessor' => 'Referred to Assessor',
            'revertedForRework' => 'Reverted for Rework',
            'revertedToCapture' => 'Reverted to Capture',
            'unconditionallyApproved' => 'Unconditionally Approved',
            'withdrawn' => 'Withdrawn',
        ];
    }
}
