<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\Fields;

use App\DataTransferObjects\Lender\Contracts\BuildsFromAttributes;
use App\Lenders\Integrations\Pepper\Enum\ApplicationType;
use Spatie\DataTransferObject\DataTransferObject;

class Loan extends DataTransferObject implements BuildsFromAttributes
{
    public ?ApplicationType $applicationType;

    public ?bool $submissionRequired;

    public static function fromAttribute(mixed $lender, array $parameters): self
    {
        return new static([
            'applicationType' => ApplicationType::tryFrom($lender['applicationType'] ?? null),
            'submissionRequired' => $lender['submissionRequired'] ?? null,
        ]);
    }

    /**
     * This method should return only the lender-specific fields, and
     * not fields that are resolved from other fields on the model.
     */
    public function toArray(): array
    {
        return [
            'applicationType' => (string) $this->applicationType,
            'submissionRequired' => $this->submissionRequired,
        ];
    }
}
