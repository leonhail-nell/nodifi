<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\Fields;

use App\Lenders\Integrations\Pepper\Enum\IndustryType;
use Spatie\DataTransferObject\DataTransferObject;

class Business extends DataTransferObject
{
    public ?IndustryType $industry;

    public static function fromArray(?array $business): self
    {
        return new static([
            'industry' => IndustryType::tryFrom($business['industry'] ?? null),
        ]);
    }

    public function toArray(): array
    {
        return array_of_strings(parent::toArray(), [
            'industry' => $this->industry,
        ]);
    }
}
