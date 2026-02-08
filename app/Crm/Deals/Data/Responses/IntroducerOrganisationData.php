<?php

declare(strict_types=1);

namespace App\Crm\Deals\Data\Responses;

use App\Data\Data;
use App\Models\Crm\Organisation;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class IntroducerOrganisationData extends Data
{
    public function __construct(
        public readonly string $id,
        public readonly string $name,
        public readonly ?string $abn,
    ) {}

    public static function fromOrganisation(Organisation $organisation): self
    {
        return new self(
            id: $organisation->id,
            name: $organisation->display_name,
            abn: $organisation->abn,
        );
    }
}
