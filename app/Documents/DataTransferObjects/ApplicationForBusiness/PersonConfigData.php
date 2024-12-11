<?php

declare(strict_types=1);

namespace App\Documents\DataTransferObjects\ApplicationForBusiness;

final readonly class PersonConfigData
{
    public function __construct(
        public string $id,
        public bool $creditDetails = true,
        public bool $addressHistory = true,
        public bool $income = true,
        public bool $assetsAndLiabilities = true,
        public bool $expenses = true,
    ) {}
}
