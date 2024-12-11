<?php

declare(strict_types=1);

namespace App\Documents\DataTransferObjects\ApplicationForBusiness;

final readonly class BusinessConfigData
{
    public function __construct(
        public string $id,
        public bool $income = true,
        public bool $assetsAndLiabilities = true,
    ) {}
}
