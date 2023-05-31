<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\MoneyPlace\DataTransferObjects\Fields;

use App\DataTransferObjects\Lender\Contracts\BuildsFromAttributes;
use App\Lenders\Integrations\MoneyPlace\Enum\Industry;
use Spatie\DataTransferObject\DataTransferObject;

class Income extends DataTransferObject implements BuildsFromAttributes
{
    public ?bool $covidWfh;

    public ?bool $primaryPermanent;

    public ?bool $primaryHours;

    public ?Industry $previousIndustry;

    public ?Industry $primaryIndustry;

    public static function fromAttribute(array $lender, array $parameters): self
    {
        return new static([
            'covidWfh' => $lender['covidWfh'] ?? null,
            'primaryPermanent' => $lender['primaryPermanent'] ?? null,
            'primaryHours' => $lender['primaryHours'] ?? null,
            'previousIndustry' => Industry::tryFrom($lender['previousIndustry'] ?? null),
            'primaryIndustry' => Industry::tryFrom($lender['primaryIndustry'] ?? null),
        ]);
    }

    /**
     * This method should return only the lender-specific fields, and
     * not fields that are resolved from other fields on the model.
     */
    public function toArray(): array
    {
        return [
            'covid-wfh' => $this->covidWfh,
            'primary-permanent' => $this->primaryPermanent,
            'primary-hours' => $this->primaryHours,
            'previous-industry' => (string) $this->previousIndustry,
            'primary-industry' => (string) $this->primaryIndustry,
        ];
    }
}
