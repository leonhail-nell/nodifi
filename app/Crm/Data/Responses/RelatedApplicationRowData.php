<?php

declare(strict_types=1);

namespace App\Crm\Data\Responses;

use App\Crm\Deals\Enum\DealRole;
use App\Data\Data;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Person;
use App\Models\Crm\RelatedContact;
use App\Nodifi\Enum\Values\ApplicationStatus;
use Carbon\CarbonInterface;
use Spatie\LaravelData\Attributes\WithTransformer;
use Spatie\LaravelData\Transformers\DateTimeInterfaceTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class RelatedApplicationRowData extends Data
{
    public function __construct(
        public readonly string $id,
        public readonly string $applicationGuid,
        public readonly string $enquiryReference,
        /** @var string[] $roles */
        public readonly array $roles,
        public readonly ?string $applicant,
        public readonly ?string $description,
        public readonly ?ApplicationStatus $status,
        public readonly ?string $lender,
        #[WithTransformer(DateTimeInterfaceTransformer::class, format: DATE_ATOM)]
        public readonly ?CarbonInterface $lastUpdated,
    ) {}

    public static function fromPerson(Person $person): self
    {
        return new self(
            id: $person->application?->id ?: '',
            applicationGuid: $person->application?->guid ?: '',
            enquiryReference: $person->application?->enquiry_reference ?: '',
            roles: $person->parentParts->pluck('kind.name')->filter()->unique()->values()->toArray(),
            applicant: $person->application?->name,
            description: $person->application?->display_description,
            status: $person->application?->status,
            lender: $person->application?->loan?->lender_name,
            lastUpdated: $person->application?->updated_at,
        );
    }

    public static function fromBusiness(Business $business): self
    {
        return new self(
            id: $business->application?->id ?: '',
            applicationGuid: $business->application?->guid ?: '',
            enquiryReference: $business->application?->enquiry_reference ?: '',
            roles: $business->parentParts->pluck('kind.name')->filter()->unique()->values()->toArray(),
            applicant: $business->application?->name,
            description: $business->application?->display_description,
            status: $business->application?->status,
            lender: $business->application?->loan?->lender_name,
            lastUpdated: $business->application?->updated_at,
        );
    }

    public static function fromRelatedContact(RelatedContact $contact): self
    {
        return new self(
            id: $contact->application->id ?: '',
            applicationGuid: $contact->application->guid ?: '',
            enquiryReference: $contact->application->enquiry_reference ?: '',
            roles: $contact->roles->toArray(),
            applicant: $contact->application->name,
            description: $contact->application->display_description,
            status: $contact->application->status,
            lender: $contact->application->loan?->lender_name,
            lastUpdated: $contact->application->updated_at,
        );
    }

    public static function fromApplication(Application $application): self
    {
        return new self(
            id: $application->id,
            applicationGuid: $application->guid,
            enquiryReference: $application->enquiry_reference ?? '',
            roles: $application->people
                ->flatMap(fn (Person $person) => $person->parentParts->pluck('kind.name'))
                ->filter()
                ->unique()
                ->values()
                ->concat($application->relatedContacts
                    ->flatMap(fn (RelatedContact $contact) => $contact->roles->map(fn (DealRole $role) => $role->value
                    ))->unique()
                    ->values())
                ->unique()
                ->values()
                ->all(),
            applicant: $application->name,
            description: $application->display_description,
            status: $application->status,
            lender: $application->loan?->lender_name,
            lastUpdated: $application->updated_at,
        );
    }
}
