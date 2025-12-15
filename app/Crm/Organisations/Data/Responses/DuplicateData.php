<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Data\Responses;

use App\Data\Data;
use App\Models\Crm\Organisation;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class DuplicateData extends Data
{
    public function __construct(
        public string $id,
        public string $name,
        public string $abn,
        public string $acn,
    ) {}

    public static function fromOrganisation(Organisation $organisation): self
    {
        return new self(
            id: $organisation->id,
            name: $organisation->display_name,
            abn: $organisation->abn ?: '',
            acn: $organisation->acn ?: '',
        );
    }
}
