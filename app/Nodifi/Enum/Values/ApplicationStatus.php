<?php

namespace App\Nodifi\Enum\Values;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

/**
 * @method static self new()
 * @method static self draft()
 * @method static self review()
 * @method static self submitted()
 * @method static self approved()
 * @method static self committed()
 * @method static self closedLost()
 * @method static self closedWon()
 * @method static bool isNew(int|string $value = null)
 * @method static bool isDraft(int|string $value = null)
 * @method static bool isReview(int|string $value = null)
 * @method static bool isSubmitted(int|string $value = null)
 * @method static bool isApproved(int|string $value = null)
 * @method static bool isCommitted(int|string $value = null)
 * @method static bool isClosedLost(int|string $value = null)
 * @method static bool isClosedWon(int|string $value = null)
 */
#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
class ApplicationStatus extends Value
{
    public function applicableStages()
    {
        return match ($this) {
            ApplicationStatus::new() => [
                ApplicationStage::new(),
                ApplicationStage::attemptedContact(),
                ApplicationStage::ownerAssigned(),
            ],
            ApplicationStatus::draft() => [
                ApplicationStage::active(),
            ],
            ApplicationStatus::review() => [
                ApplicationStage::waitingOnDocs(),
                ApplicationStage::appDocsReceivedNotChecked(),
                ApplicationStage::readyForSubmission(),
                ApplicationStage::applicationFormsSent(),
                ApplicationStage::applicationReview(),
            ],
            ApplicationStatus::submitted() => [
                ApplicationStage::submittedToLender(),
                ApplicationStage::referredByLender(),
                ApplicationStage::deferredByLender(),
            ],
            ApplicationStatus::approved() => [
                ApplicationStage::approvedWithConditions(),
                ApplicationStage::taxInvoiceRequested(),
                ApplicationStage::insuranceOfferingSent(),
                ApplicationStage::finalModificationsRFS(),
                ApplicationStage::finalModificationsWOAA(),
                ApplicationStage::finalModificationsApproved(),
                ApplicationStage::withSourcingAgent(),
            ],
            ApplicationStatus::committed() => [
                ApplicationStage::loanDocsRequested(),
                ApplicationStage::documentsSentToClient(),
                ApplicationStage::partDocsReceived(),
                ApplicationStage::docsReceivedNotChecked(),
                ApplicationStage::sentForSettlement(),
                ApplicationStage::suspendedSettlement(),
                ApplicationStage::committedReworkRequired(),
            ],
            ApplicationStatus::closedLost() => [
                ApplicationStage::closedLost(),
                ApplicationStage::referredOut(),
            ],
            ApplicationStatus::closedWon() => [
                ApplicationStage::closedWon(),
            ],
            default => [],
        };
    }
}
