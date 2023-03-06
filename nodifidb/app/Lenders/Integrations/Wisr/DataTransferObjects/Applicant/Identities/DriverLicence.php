<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\DataTransferObjects\Applicant\Identities;

use App\Models\Application\Person;
use App\Nodifi\Enum\Values\Lookups\Wisr\State;
use Carbon\CarbonInterface;
use Spatie\DataTransferObject\DataTransferObject;

final class DriverLicence extends DataTransferObject
{
    public ?string $cardNumber;

    public CarbonInterface $expiryDate;

    public string $number;

    public State $state;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'state' => State::from($parameters['state']),
        ]));
    }

    public static function fromModel(Person $person): ?self
    {
        if (! $person->hasDriversLicence()) {
            return null;
        }

        return new static([
            'cardNumber' => $person->drivers_licence_card_number,
            'expiryDate' => $person->drivers_licence_expiry,
            'number' => $person->drivers_licence_number,
            'state' => State::fromNodifi($person->drivers_licence_state),
        ]);
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'expiryDate' => $this->expiryDate->format('d/m/Y'),
            'state' => (string) $this->state,
        ]);
    }
}
