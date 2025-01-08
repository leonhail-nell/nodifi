<?php

declare(strict_types=1);

namespace App\Data\CommercialScenarios;

use App\Data\Data;
use App\Models\Application\CommercialScenarioSecurity;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class SecurityData extends Data
{
    public function __construct(
        public string $key,
        public string $description = '',
    ) {}

    public static function fromCommercialScenarioSecurity(CommercialScenarioSecurity $security): self
    {
        return new self(
            key: $security->key,
            description: $security->description,
        );
    }

    public function withKey(string $key): self
    {
        return new static(
            key: $key,
            description: $this->description
        );
    }
}
