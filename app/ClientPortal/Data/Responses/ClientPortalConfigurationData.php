<?php

declare(strict_types=1);

namespace App\ClientPortal\Data\Responses;

use App\Data\Data;
use App\Models\Application\Person;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class ClientPortalConfigurationData extends Data
{
    public function __construct(
        public bool $factFindEnabled,
    ) {}

    public static function fromPerson(Person $person): self
    {
        return new self(
            $person->fact_find_enabled,
        );
    }
}
