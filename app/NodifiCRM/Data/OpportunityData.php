<?php

declare(strict_types=1);

namespace App\NodifiCRM\Data;

use App\Data\Data;
use App\Models\Application\Application;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Support\SplitCalculator;

class OpportunityData extends Data
{
    public function __construct(
        public readonly ?string $Lender__c,
        public readonly ?string $Amount,
        public readonly ?float $NetAmountFinanced__c,
        public readonly ?string $StageName,
        public readonly ?string $SubStage__c,
        public readonly ?string $SettlementDate__c,
        public readonly ?int $LoanTerm__c,
        public readonly ?float $BalloonAmount__c,
        public readonly ?string $ApprovalDate__c,
        public readonly ?float $PartnerSplit__c,
    ) {}

    public static function fromApplication(Application $application): self
    {
        return new self(
            Lender__c: $application->loan?->actualLender?->name,
            Amount : $application->loan?->total_commissions->toDecimal(),
            NetAmountFinanced__c : $application->loan?->actual_total_amount_financed,
            StageName : (string) $application->status?->value,
            SubStage__c : (string) self::mapStageToSubStage($application->stage)?->value,
            SettlementDate__c: $application->settlement_date?->format('Y-m-d'),
            LoanTerm__c : $application->loan?->actual_term_months,
            BalloonAmount__c : $application->loan?->actual_balloon,
            ApprovalDate__c : $application->approval_date?->format('Y-m-d'),
            PartnerSplit__c : filled($application->loan)
                ? SplitCalculator::fromLoan($application->loan)->toFloat()
                : null,
        );
    }

    private static function mapStageToSubStage(?ApplicationStage $status): ?ApplicationStage
    {
        return match ($status) {
            ApplicationStage::won() => ApplicationStage::closedWon(),
            default => $status,
        };
    }
}
