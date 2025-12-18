<?php

declare(strict_types=1);

namespace App\Crm\Deals\Data\Responses;

use App\Data\Data;
use App\Enums\Leads;
use App\Enums\ProductType;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Person;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\PartTree\PartTree;
use Carbon\CarbonInterface;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class EnquirySummaryData extends Data
{
    public function __construct(
        public readonly ?Leads\Purpose $leadPurpose,
        public readonly Money $enquiryAmount,
        public readonly ProductType $loanType,
        public readonly ?Leads\Source $originalLeadSource,
        public readonly ?Leads\BestTimeToContact $bestTimeToContact,
        public readonly int $numberOfAttempts,
        public readonly ?CarbonInterface $createdDate,
        public readonly ?CarbonInterface $closedDate,
        public readonly ?CarbonInterface $lastUpdatedDate,
        public readonly ?NoteData $latestNote,
        /** @var array<\App\Crm\Deals\Data\Responses\PersonData|\App\Crm\Deals\Data\Responses\BusinessData> $unlinkedApplicants */
        public readonly array $unlinkedApplicants,
        /** @var array<\App\Crm\Deals\Data\Responses\InvolvedPartyRowData> $involvedParties */
        public readonly array $involvedParties,
        /** @var array<\App\Crm\Deals\Data\Responses\RelatedContactRowData> $relatedContacts */
        public readonly array $relatedContacts,
    ) {}

    public static function fromApplication(Application $application): self
    {
        $lead = $application->lead;

        return new self(
            leadPurpose: $lead?->purpose,
            enquiryAmount: Money::make($lead?->purchase_1_purchase_price),
            loanType: ProductType::fromApplication($application),
            originalLeadSource: $lead?->source,
            bestTimeToContact: $lead?->best_time_to_contact,
            // TODO: Update this with real attempts once completed
            numberOfAttempts: 0,
            createdDate: $lead?->created_at,
            closedDate: $application->closed_date,
            lastUpdatedDate: max($application->updated_at, $application->loanOrFail()->updated_at, $lead?->updated_at),
            // TODO: Update this with real note data
            latestNote: new NoteData(
                heading: 'Test Note',
                body: 'Test Note Body',
                author: 'Test Author',
                createdAt: now()
            ),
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
                ->map(InvolvedPartyRowData::fromPersonOrBusiness(...))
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
