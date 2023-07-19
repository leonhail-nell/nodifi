<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\DataTransferObjects\Fields;

use App\DataTransferObjects\Lender\Contracts\BuildsFromAttributes;
use App\Lenders\Integrations\Macquarie\Enum\BeneficiaryType;
use App\Lenders\Integrations\Macquarie\Enum\LicenceType;
use App\Lenders\Integrations\Macquarie\Enum\YesNo;
use Spatie\DataTransferObject\DataTransferObject;

class Person extends DataTransferObject implements BuildsFromAttributes
{
    public ?YesNo $otherHasCircumstancesChanging;

    public ?LicenceType $driversLicenceType;

    public ?BeneficiaryType $beneficiaryType;

    public ?string $name;

    public static function fromAttribute(mixed $lender, array $parameters): self
    {
        return new static([
            'otherHasCircumstancesChanging' => YesNo::tryFrom($lender['otherHasCircumstancesChanging'] ?? null),
            'driversLicenceType' => LicenceType::tryFrom($lender['driversLicenceType'] ?? null),
            'beneficiaryType' => BeneficiaryType::tryFrom($lender['beneficiaryType'] ?? null),
            'name' => $lender['name'] ?? null,
        ]);
    }

    /**
     * This method should return only the lender-specific fields, and
     * not fields that are resolved from other fields on the model.
     */
    public function toArray(): array
    {
        return [
            'otherHasCircumstancesChanging' => (string) $this->otherHasCircumstancesChanging,
            'driversLicenceType' => (string) $this->driversLicenceType,
            'beneficiaryType' => (string) $this->beneficiaryType,
            'name' => (string) $this->name,
        ];
    }
}
