<?php

declare(strict_types=1);

namespace App\Data\Applications;

use App\Crm\Deals\Data\Responses\NoteData;
use App\Data\Data;
use App\Data\LenderData;
use App\Enums\Applications\ListProduct;
use App\Enums\AuState;
use App\Enums\Leads\Purpose;
use App\Models\Application\Application;
use App\Nodifi\Money\Money;
use DateTimeImmutable;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class ApplicationRowData extends Data
{
    public function __construct(
        public string $id,
        public string $guid,
        public ?string $enquiryReference,
        public string $name,
        public ?UserData $owner,
        public ?LenderData $lender,
        public ?ListProduct $product,
        public string $statusStage,
        public ?string $status,
        public ?string $stage,
        public Money $requiredLoanAmount,
        public bool $isCoPilot,
        public ?DateTimeImmutable $createdAt,
        public ?DateTimeImmutable $updatedAt,
        public ?NoteData $latestNote,
        public ?int $numberOfAttempts,
        public Money $enquiryAmount,
        public ?Purpose $leadPurpose,
        public Money $totalCommissionExGst,
        public ?DateTimeImmutable $settlementDate,
        public ?AuState $state,
    ) {}

    public static function fromApplication(Application $application): self
    {
        $lead = $application->leads->first();
        $loan = $application->loan;

        return new self(
            id: $application->id,
            guid: $application->guid,
            enquiryReference: $application->enquiry_reference,
            name: $application->display_name,
            owner: UserData::tryFrom($application->owner),
            lender: LenderData::tryFrom($loan?->actualLender),
            product: ListProduct::fromApplication($application),
            statusStage: sprintf('%s • %s', $application->status?->label ?: '-', $application->stage?->label ?: '-'),
            status: $application->status?->label,
            stage: $application->stage?->label,
            requiredLoanAmount: Money::make($loan?->actual_required_loan_amount),
            isCoPilot: $application->isCoPilot(),
            createdAt: $application->created_at,
            updatedAt: $application->updated_at,
            latestNote: ($note = $application->brokerNotes->first())
                ? NoteData::fromBrokerNote($note)
                : null,
            numberOfAttempts: $lead?->contact_attempts,
            enquiryAmount: Money::make($lead?->purchase_1_purchase_price),
            leadPurpose: $lead?->purpose,
            totalCommissionExGst: $loan ? $loan->total_commissions->removeGst() : Money::make(null),
            settlementDate: $application->settlement_date,
            state: AuState::fromName(
                $application->primaryApplicant()?->current_address->state
                ?? $application->primaryBusiness()?->current_address->state
                ?? null,
            ),
        );
    }
}
