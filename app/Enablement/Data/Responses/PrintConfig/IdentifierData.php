<?php

declare(strict_types=1);

namespace App\Enablement\Data\Responses\PrintConfig;

use App\Data\Data;
use App\Models\Application\Business;
use App\Models\Application\Part;
use App\Models\Application\Person;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class IdentifierData extends Data
{
    public function __construct(
        public string $id,
        public string $title,
    ) {}

    public static function fromPart(Part $part): static
    {
        return new self(
            id: $part->id,
            title: $part->isApplicant()
                ? 'Primary Borrower'
                : ($part->metadata->purpose ?: $part->child?->display_name ?: 'Additional Entity'),
        );
    }

    public static function fromBusiness(Business $business): static
    {
        return new static(
            id: $business->id,
            title: $business->display_name,
        );
    }

    public static function fromPerson(Person $person): static
    {
        return new static(
            id: $person->id,
            title: $person->display_name,
        );
    }
}
