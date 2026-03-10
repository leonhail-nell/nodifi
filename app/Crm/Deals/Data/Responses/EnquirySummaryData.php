<?php

declare(strict_types=1);

namespace App\Crm\Deals\Data\Responses;

use App\Data\Data;
use App\Enums\Applications\ClosedReason;
use App\Enums\Leads;
use App\Enums\ProductType;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\PartTree\PartTree;
use Carbon\CarbonInterface;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptType;

#[TypeScript]
final class EnquirySummaryData extends Data
{
    public function __construct(
        public readonly ?ApplicationStatus $status,
        public readonly ?ClosedReason $closedReason,
        public readonly ?Leads\Purpose $leadPurpose,
        public readonly ?Money $enquiryAmount,
        public readonly ?ProductType $loanType,
        public readonly ?Leads\Source $originalLeadSource,
        public readonly ?Leads\BestTimeToContact $bestTimeToContact,
        public readonly int $numberOfAttempts,
        public readonly ?CarbonInterface $createdDate,
        public readonly ?CarbonInterface $closedDate,
        public readonly ?CarbonInterface $lastUpdatedDate,
        public readonly ?NoteData $latestNote,
        #[TypeScriptType('(\App\Crm\Deals\Data\Responses\PersonData|\App\Crm\Deals\Data\Responses\BusinessData)[]')]
        public readonly array $unlinkedApplicants,
        /** @var array<\App\Crm\Deals\Data\Responses\InvolvedPartyRowData> $involvedParties */
        public readonly array $involvedParties,
        /** @var array<\App\Crm\Deals\Data\Responses\RelatedContactRowData> $relatedContacts */
        public readonly array $relatedContacts,
    ) {}

    public static function fromApplication(Application $application): self
    {
        $lead = $application->lead;
        $latestNote = $application->brokerNotes()
            ->latest()
            ->withoutScratchpad()
            ->first();

        return new self(
            status: $application->status,
            closedReason: $application->closed_reason,
            leadPurpose: $lead?->purpose,
            enquiryAmount: $lead?->purchase_1_purchase_price ? Money::make($lead->purchase_1_purchase_price) : null,
            loanType: $lead?->loan_type ? ProductType::fromLead($lead) : null,
            originalLeadSource: $lead?->source,
            bestTimeToContact: $lead?->best_time_to_contact,
            numberOfAttempts: $lead?->contact_attempts ?: 0,
            createdDate: $lead?->created_at,
            closedDate: $application->closed_date,
            lastUpdatedDate: max($application->updated_at, $application->loanOrFail()->updated_at, $lead?->updated_at),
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
                ->all()
        );
    }
}
