<?php

declare(strict_types=1);

namespace App\Documents\DataTransferObjects\ApplicationForBusiness;

final readonly class StructureConfigData
{
    public function __construct(
        public string $id,
    ) {}
}
