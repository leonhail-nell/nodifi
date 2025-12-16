<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Data\Responses;

use App\Data\Data;
use App\Models\Application\Part;
use App\Models\Crm\Individual;
use RuntimeException;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class KeyContactRowData extends Data
{
    public function __construct(
        public string $id,
        public bool $isPrimary,
        public string $name,
        public string $phone,
        public string $email,
    ) {}

    public static function fromPart(Part $part): self
    {
        $child = $part->child;

        throw_unless(
            $child instanceof Individual,
            new RuntimeException('Invalid part.'),
        );

        return new self(
            id: $child->id,
            isPrimary: $part->priority === 1,
            name: $child->display_name,
            phone: $child->phone?->formatted() ?: '',
            email: $child->email ?: '',
        );
    }
}
