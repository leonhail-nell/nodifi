<?php

declare(strict_types=1);

namespace App\Crm\Deals\Data\Responses;

use App\Data\Data;
use App\Data\LenderData;
use App\Enablement\Data\Responses\FixedPayment;
use App\Enums\Applications\ClosedReason;
use App\Enums\Applications\ProductType;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\PartTree\PartTree;
use Carbon\CarbonInterface;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptType;

#[TypeScript]
final class OpportunitySummaryData extends Data
{
    public function __construct(
        public readonly ?ApplicationStatus $status,
        public readonly ?ClosedReason $closedReason,
        public readonly ?ProductType $productType,
        public readonly ?CarbonInterface $estimatedSettlementDate,
        public readonly ?CarbonInterface $submittedDate,
        public readonly ?CarbonInterface $approvalDate,
        public readonly ?CarbonInterface $createdDate,
        public readonly ?CarbonInterface $closedDate,
        public readonly Money $totalCommission,
        public readonly ?LenderData $lender,
        public readonly Money $requiredAmount,
        public readonly Money $totalAmountFinanced,
        public readonly Money $regularRepayment,
        public readonly int $paymentTerm,
        public readonly ?int $paymentTermInMonths,
        public readonly ?Frequency $paymentFrequency,
        public readonly ?FixedPayment $balloon,
        public readonly ?NoteData $latestNote,
        #[TypeScriptType('(\App\Crm\Deals\Data\Responses\PersonData|\App\Crm\Deals\Data\Responses\BusinessData)[]')]
        public readonly array $unlinkedApplicants,
        /** @var array<\App\Crm\Deals\Data\Responses\InvolvedPartyRowData> $involvedParties */
        public readonly array $involvedParties,
        /** @var array<\App\Crm\Deals\Data\Responses\RelatedContactRowData> $relatedContacts */
        public readonly array $relatedContacts,
        public readonly ?string $approvalConditions,
        public readonly ?string $settlementConditions,
    ) {}

    public static function fromApplication(Application $application): self
    {
        $loan = $application->loanOrFail();
        $latestNote = $application->brokerNotes()
            ->latest()
            ->withoutScratchpad()
            ->first();

        return new self(
            status: $application->status,
            closedReason: $application->closed_reason,
            productType: $loan->product_type ?: ProductType::defaultForApplication($application),
            estimatedSettlementDate: $loan->estimated_settlement,
            submittedDate: collect([
                $application->submitted_to_assister_date,
                $application->submitted_to_lender_date,
            ])->filter()->min(),
            approvalDate: $application->approval_date,
            createdDate: $application->created_at,
            closedDate: $application->closed_date,
            totalCommission: Money::make($loan->total_commissions),
            lender: filled($loan->actualLender) ? LenderData::fromLender($loan->actualLender) : null,
            requiredAmount: Money::make($loan->actual_required_loan_amount),
            totalAmountFinanced: Money::make($loan->actual_total_amount_financed),
            regularRepayment: Money::make($loan->regular_repayment),
            paymentTerm: $loan->actual_term_payments,
            paymentTermInMonths: $loan->actual_term_months,
            paymentFrequency: Frequency::tryFromNull($loan->actual_payment_frequency) ?: Frequency::monthly(),
            balloon: FixedPayment::fromFixedPayment($loan->balloon),
            latestNote: $latestNote
                ? NoteData::fromBrokerNote($latestNote)
                : null,
            unlinkedApplicants: PartTree::make($application)
                ->entities()
                ->reject(fn (Person|Business $entity) => $entity->is_linked_to_crm)
                ->map(fn (Person|Business $entity) => $entity instanceof Person
                    ? PersonData::fromPerson($entity)
                    : BusinessData::fromBusiness($entity)
                )
                ->values()
                ->all(),
            involvedParties: PartTree::make($application)
                ->entities()
                ->map(fn (Person|Business $entity) => InvolvedPartyRowData::fromPersonOrBusiness($entity, $application))
                ->sortBy([
                    fn (InvolvedPartyRowData $a, InvolvedPartyRowData $b) => $a->sortPriority() <=> $b->sortPriority(),
                    ['name', 'asc'],
                ])
                ->values()
                ->all(),
            relatedContacts: $application
                ->relatedContacts
                ->map(RelatedContactRowData::fromRelatedContact(...))
                ->values()
                ->all(),
            approvalConditions: $application->approval_conditions,
            settlementConditions: $application->settlement_conditions,
        );
    }
}
