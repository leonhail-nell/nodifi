<?php

declare(strict_types=1);

namespace App\NodifiCRM\Data;

use App\Enablement\Enums\CoPilotStatus;
use App\Models\Application\Application;
use App\Nodifi\Enum\Values\ApplicationStatus;
use Illuminate\Contracts\Support\Arrayable;

final readonly class ReferredByData implements Arrayable
{
    public function __construct(
        public string $status,
        public string $enquiryNumber,
        public string $referralOwner,
        public string $referralHubName,
        public ?string $brokerGroupId,
        public ?string $lender,
        public ?float $amount,
        public ?float $amountFinanced,
        public ?string $settledDate,
        public ?int $loanTerm,
        public ?float $balloon,
        public ?string $approvalDate,
    ) {}

    public static function fromApplication(Application $application): self
    {
        $gam = $application->referredTo?->group?->groupAppManagers()->first();

        return new self(
            status: CoPilotStatus::fromApplicationStatus($application->status ?: ApplicationStatus::draft())->value,
            enquiryNumber: $application->getActiveAssisterSubmission()?->external_reference ?: '',
            referralOwner: $gam?->name ?: '',
            referralHubName: $application->referredTo?->name ?? 'LMGAF',
            brokerGroupId: $application->referredBy?->defaultGroup?->id ?: '',
            lender: $application->loan?->actualLender?->name,
            amount: $application->loan?->total_commissions->toFloat(),
            amountFinanced: $application->loan?->actual_total_amount_financed,
            settledDate: $application->settlement_date?->format('Y-m-d'),
            loanTerm: $application->loan?->actual_term_months,
            balloon: $application->loan?->actual_balloon,
            approvalDate: $application->approval_date?->format('Y-m-d'),
        );
    }

    public function toArray(): array
    {
        return [
            'CoPilotActive__c' => true,
            'ReferralHubOwner__c' => $this->referralOwner,
            'ReferralHubName__c' => $this->referralHubName,
            'BrokerGroupID__c' => $this->brokerGroupId,
            'StageName' => $this->status,
            'EnquiryNumber__c' => $this->enquiryNumber,
            'Lender__c' => $this->lender,
            'Amount' => $this->amount,
            'NetAmountFinanced__c' => $this->amountFinanced,
            'SettlementDate__c' => $this->settledDate,
            'LoanTerm__c' => $this->loanTerm,
            'BalloonAmount__c' => $this->balloon,
            'ApprovalDate__c' => $this->approvalDate,
        ];
    }
}
