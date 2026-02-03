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
         * @var string[] $parentKeyIndividuals Individuals that should also be displayed
         *               with this Part when traversing the Part upwards (i.e. child to parent).
         */
        public array $parentKeyIndividuals = [],
        /**
         * @var string[] $childKeyIndividuals Individuals that should also be displayed
         *               with this Part when traversing the Part downwards (i.e. parent to child).
         */
        public array $childKeyIndividuals = [],
    ) {}
}
