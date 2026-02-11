<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Data\Responses;

use App\Data\Data;
use App\Enablement\Support\LoanDetails;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\ApplicationStatus;
use Carbon\CarbonInterface;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class RelatedRowApplicationData extends Data
{
    public function __construct(
        public readonly string $id,
        public readonly string $applicationGuid,
        /** @var \App\Nodifi\Enum\Kinds\Part[] $roles */
        public readonly array $roles,
        public readonly ?string $applicant,
        public readonly ?string $description,
        public readonly ?ApplicationStatus $status,
        public readonly ?string $lender,
        public readonly ?CarbonInterface $lastUpdated,
    ) {}

    public static function fromPerson(Person $person): self
    {
        return new self(
            id: $person->application?->id ?: '',
            applicationGuid: $person->application?->guid ?: '',
            roles: $person->parentParts->pluck('kind_id')->unique()->toArray(),
            applicant: $person->application?->name,
            description: vsprintf('%s %s', [
                LoanDetails::fromApplication($person->applicationOrFail())->amountRequired()->toDollars(allowWholeNumber: true),
                $person->applicationOrFail()->loanOrFail()->description,
            ]),
            status: $person->application?->status,
            lender: $person->application?->loan?->lender_name,
            lastUpdated: $person->application?->updated_at,
        );
    }
}
