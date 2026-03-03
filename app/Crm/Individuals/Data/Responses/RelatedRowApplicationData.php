<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Data\Responses;

use App\Data\Data;
use App\Enablement\Support\LoanDetails;
use App\Models\Application\Person;
use App\Models\Crm\RelatedContact;
use App\Nodifi\Enum\Values\ApplicationStatus;
use Carbon\CarbonInterface;
use Spatie\LaravelData\Attributes\WithTransformer;
use Spatie\LaravelData\Transformers\DateTimeInterfaceTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class RelatedRowApplicationData extends Data
{
    public function __construct(
        public readonly string $id,
        public readonly string $applicationGuid,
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
            roles: $person->parentParts->pluck('kind.name')->filter()->unique()->values()->toArray(),
            applicant: $person->application?->name,
            description: $person->application->description ?? vsprintf('%s %s', [
                LoanDetails::fromApplication($person->applicationOrFail())->amountRequired()->toDollars(allowWholeNumber: true),
                $person->applicationOrFail()->loanOrFail()->description,
            ]),
            status: $person->application?->status,
            lender: $person->application?->loan?->lender_name,
            lastUpdated: $person->application?->updated_at,
        );
    }

    public static function fromRelatedContact(RelatedContact $contact): self
    {
        return new self(
            id: $contact->application->id ?: '',
            applicationGuid: $contact->application->guid ?: '',
            roles: $contact->roles->toArray(),
            applicant: $contact->application->name,
            description: $contact->application->loan?->description,
            status: $contact->application->status,
            lender: $contact->application->loan?->lender_name,
            lastUpdated: $contact->application->updated_at,
        );
    }
}
