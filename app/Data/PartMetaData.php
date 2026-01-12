<?php

declare(strict_types=1);

namespace App\Data;

use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class PartMetaData extends Data
{
    public function __construct(
        public string $purpose = '',
        public string $consolidatedGroupName = '',
        /**
         * @var string[] $keyIndividualsTracks Individuals that should also
         *               be displayed when displaying this relationship.
         *               These are usually individuals with specific
         *               importance to the relationship.
         */
        public array $keyIndividuals = [],
    ) {}
}
