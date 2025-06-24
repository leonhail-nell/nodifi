<?php

declare(strict_types=1);

namespace App\NodifiCRM\Data;

use App\Models\Application\Application;
use App\Nodifi\Enum\Values\ApplicationStage;
use Illuminate\Contracts\Support\Arrayable;

final readonly class OpportunityData implements Arrayable
{
    private const NODIFICRM_STAGE_SETTLEMENT_REWORK_REQUIRED = 'Settlement Rework Required';

    private const NODIFICRM_STAGE_LENDER_SUBMISSION_FAILED = 'Lender Submission Failed';

    public function __construct(
        public ?string $lender,
        public ?float $amount,
        public ?float $amountFinanced,
        public ?string $status,
        public ?string $stage,
        public ?string $settledDate,
        public ?int $loanTerm,
        public ?float $balloon,
        public ?string $approvalDate,
        public ?float $partnerSplit,
    ) {}

    public static function fromApplication(Application $application): self
    {
        return new self(
            lender: $application->loan?->actualLender?->name,
            amount: $application->loan?->total_commissions->toFloat(),
            amountFinanced: $application->loan?->actual_total_amount_financed,
            status: (string) $application->status?->value,
            stage: self::mapStageToSubStage($application->stage),
            settledDate: $application->settlement_date?->format('Y-m-d'),
            loanTerm: $application->loan?->actual_term_months,
            balloon: $application->loan?->actual_balloon,
            approvalDate: $application->approval_date?->format('Y-m-d'),
            partnerSplit: $application->actual_partner_split,
        );
    }

    private static function mapStageToSubStage(?ApplicationStage $status): ?string
    {
        return match ($status) {
            ApplicationStage::won() => (string) ApplicationStage::closedWon()->value,
            ApplicationStage::committedReworkRequired() => self::NODIFICRM_STAGE_SETTLEMENT_REWORK_REQUIRED,
            ApplicationStage::submissionToTargetFailed() => self::NODIFICRM_STAGE_LENDER_SUBMISSION_FAILED,
            default => $status ? (string) $status->value : null,
        };
    }

    public function toArray(): array
    {
        return [
            'Lender__c' => $this->lender,
            'Amount' => $this->amount,
            'NetAmountFinanced__c' => $this->amountFinanced,
            'StageName' => $this->status,
            'SubStage__c' => $this->stage,
            'SettlementDate__c' => $this->settledDate,
            'LoanTerm__c' => $this->loanTerm,
            'BalloonAmount__c' => $this->balloon,
            'ApprovalDate__c' => $this->approvalDate,
            'PartnerSplit__c' => $this->partnerSplit,
        ];
    }
}
