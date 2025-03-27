<?php

declare(strict_types=1);

namespace App\Salesforce\Data;

final readonly class CampaignData
{
    public function __construct(
        public string $name,
    ) {}

    public static function fromArray(array $parameters): static
    {
        return new self(
            name: $parameters['Campaign']['Name']
        );
    }
}
