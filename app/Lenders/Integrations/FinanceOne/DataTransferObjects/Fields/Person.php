<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\DataTransferObjects\Fields;

use App\DataTransferObjects\Lender\Contracts\BuildsFromAttributes;
use App\Lenders\Integrations\FinanceOne\Enum\LicenceClass;
use App\Lenders\Integrations\FinanceOne\Enum\LicenceType;
use Spatie\DataTransferObject\DataTransferObject;

class Person extends DataTransferObject implements BuildsFromAttributes
{
    public ?bool $isExistingClient;

    public ?bool $driversLicenceHasSpecialRestriction;

    public ?string $driversLicenceSpecialRestrictionDetails;

    public ?LicenceClass $driversLicenceClass;

    public ?LicenceType $driversLicenceType;

    public ?bool $otherHasCircumstancesChanging;

    public ?string $otherChangeInformation;

    public ?string $creditHistory;

    public static function fromAttribute(mixed $lender, array $parameters): self
    {
        return new static([
            'driversLicenceClass' => LicenceClass::tryFrom($lender['driversLicenceClass'] ?? null),
            'driversLicenceType' => LicenceType::tryFrom($lender['driversLicenceType'] ?? null),
            'isExistingClient' => $lender['isExistingClient'] ?? null,
            'driversLicenceSpecialRestrictionDetails' => $lender['driversLicenceSpecialRestrictionDetails'] ?? null,
            'driversLicenceHasSpecialRestriction' => $lender['driversLicenceHasSpecialRestriction'] ?? null,
            'otherHasCircumstancesChanging' => $lender['otherHasCircumstancesChanging'] ?? null,
            'otherChangeInformation' => $lender['otherChangeInformation'] ?? null,
            'creditHistory' => $lender['creditHistory'] ?? null,
        ]);
    }

    /**
     * This method should return only the lender-specific fields, and
     * not fields that are resolved from other fields on the model.
     */
    public function toArray(): array
    {
        return [
            'driversLicenceClass' => (string) $this->driversLicenceClass,
            'driversLicenceType' => (string) $this->driversLicenceType,
            'isExistingClient' => $this->isExistingClient,
            'driversLicenceHasSpecialRestriction' => $this->driversLicenceHasSpecialRestriction,
            'driversLicenceSpecialRestrictionDetails' => $this->driversLicenceSpecialRestrictionDetails,
            'otherHasCircumstancesChanging' => $this->otherHasCircumstancesChanging,
            'otherChangeInformation' => $this->otherChangeInformation,
            'creditHistory' => $this->creditHistory,
        ];
    }
}
