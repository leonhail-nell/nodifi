<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Enums\YesNo;
use App\Lenders\Integrations\Westpac\Enum;
use App\Models\Application\Person;
use Carbon\CarbonInterface;

final class DriversLicenceType extends DataTransferObject
{
    public ?YesNo $licenceHeld;

    public ?string $driversLicenceNumber;

    public ?Enum\State $state;

    public ?CarbonInterface $expiryDate;

    public static function fromPerson(Person $person): static
    {
        return new self([
            'driversLicenceNumber' => $person->drivers_licence_number,
            'expiryDate' => $person->drivers_licence_expiry,
            'state' => Enum\State::fromNodifi($person->drivers_licence_state),
        ]);
    }

    public function toArray(): array
    {
        return array_filter(array_of_strings(array_merge(parent::toArray(), [
            'ExpiryDate' => $this->expiryDate?->format('j/n/Y'),
        ])));
    }
}
