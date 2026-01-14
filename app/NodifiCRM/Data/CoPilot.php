<?php

declare(strict_types=1);

namespace App\NodifiCRM\Data;

use App\Enums\Leads\Source;
use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use Carbon\Carbon;
use Illuminate\Contracts\Support\Arrayable;

final readonly class CoPilot implements Arrayable
{
    public function __construct(
        private ?string $name,
        private ?string $applicationId,
        private ?string $introducerAccount,
        private ?string $introducerContact,
        private ?float $preferredLoanAmount,
        private bool $financeForBusinessUse,
        private ?string $lender,
        private ?float $amount,
        private ?float $netAmountFinanced,
        private ?int $loanTerm,
        private ?float $balloonAmount,
        private ?string $brokerGroupId,
        private ?string $referralType,
        private ?string $closeDate,
        private ?string $recordTypeId,
        private Source $leadSource,
    ) {}

    public static function fromApplicationAndIntroducer(Application $application, ?string $introducerAccountId, ?string $introducerContactId): self
    {
        return new self(
            name: $application->name ?: 'Unknown',
            applicationId: $application->id,
            introducerAccount: $introducerAccountId,
            introducerContact: $introducerContactId,
            preferredLoanAmount: $application->loan?->actual_required_loan_amount,
            financeForBusinessUse: YesNo::tryFromNull($application->loan?->finance_for_business_purposes)?->toBoolean() ?: false,
            lender: $application->loan?->actualLender?->name,
            amount: $application->loan?->total_commissions?->toFloat(),
            netAmountFinanced: $application->loan?->actual_total_amount_financed,
            loanTerm: $application->loan?->actual_term_months,
            balloonAmount: $application->loan?->actual_balloon,
            brokerGroupId: $application->group_id,
            referralType: ($application->lead?->form?->isLoanOptions() ?? false) ? null : $application->referral_type->value,
            closeDate: $application->closed_date?->format('Y-m-d') ?? Carbon::now()->addDays(30)->format('Y-m-d'),
            recordTypeId: config('services.salesforce.instances.nodificrm.record_types.finance_opportunity'),
            leadSource: $application->lead?->form?->toLeadSource() ?? Source::Other,
        );
    }

    public function toArray(): array
    {
        return [
            'Name' => $this->name,
            'NodifiApplication__c' => $this->applicationId,
            'NodifiApplicationExternalID__c' => $this->applicationId,
            'Introducer__c' => $this->introducerContact,
            'IntroducerAccount__c' => $this->introducerAccount,
            'PreferredLoanAmount__c' => $this->preferredLoanAmount,
            'FinanceForBusinessUse__c' => YesNo::fromBooleanValue($this->financeForBusinessUse)?->value,
            'Lender__c' => $this->lender,
            'Amount' => $this->amount,
            'NetAmountFinanced__c' => $this->netAmountFinanced,
            'StageName' => ApplicationStatus::draft()->value,
            'SubStage__c' => ApplicationStage::active()->value,
            'LoanTerm__c' => $this->loanTerm,
            'BalloonAmount__c' => $this->balloonAmount,
            'BrokerGroupID__c' => $this->brokerGroupId,
            'ReferralType__c' => $this->referralType,
            'CloseDate' => $this->closeDate,
            'RecordTypeId' => $this->recordTypeId,
            'LeadSource' => $this->leadSource->value,
        ];
    }
}
