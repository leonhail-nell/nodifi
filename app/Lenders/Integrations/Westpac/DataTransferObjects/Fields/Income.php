<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects\Fields;

use App\DataTransferObjects\Lender\Contracts\BuildsFromAttributes;
use App\Lenders\Integrations\Westpac\Enum\Industry;
use Spatie\DataTransferObject\DataTransferObject;

class Income extends DataTransferObject implements BuildsFromAttributes
{
    public ?string $currentOccupation;

    public ?Industry $industry;

    public static function fromAttribute(mixed $lender, array $parameters): self
    {
        return new static([
            'currentOccupation' => $lender['currentOccupation'] ?? '',
            'industry' => Industry::tryFrom($lender['industry'] ?? ''),
        ]);
    }
}
