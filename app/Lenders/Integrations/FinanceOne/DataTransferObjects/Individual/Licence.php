<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual;

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Licence\VehicleLicence;
use App\Models\Application\Person;
use Illuminate\Support\Collection;
use Spatie\DataTransferObject\DataTransferObject;

final class Licence extends DataTransferObject
{
    public bool $isLicenceProvided;

    public ?bool $hasSpecialRestrictions;

    public ?string $specialRestrictionsDetails;

    /** @var \App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Licence\VehicleLicence[] */
    public array $vehicleLicences;

    public array $marineLicences;

    public static function fromPerson(Person $person): self
    {
        return new self([
            'isLicenceProvided' => true,
            'hasSpecialRestrictions' => $person->lender->financeOne?->driversLicenceHasSpecialRestriction,
            'specialRestrictionsDetails' => $person->lender->financeOne?->driversLicenceSpecialRestrictionDetails,
            'vehicleLicences' => [
                VehicleLicence::fromPerson($person),
            ],
            'marineLicences' => [],
        ]);
    }

    public function toArray(): array
    {
        return collect(array_of_strings(parent::toArray(), except: [
            'isLicenceProvided',
            'hasSpecialRestrictions',
            'vehicleLicences',
            'marineLicences',
        ]))
            ->unless($this->hasSpecialRestrictions, fn (Collection $fields) => $fields->except('specialRestrictionsDetails'))
            ->toArray();
    }
}
