<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Applicant;

use App\Lenders\Integrations\Pepper\DataTransferObjects\DataTransferObject;
use App\Lenders\Integrations\Pepper\Enum\State;
use App\Models\Application\Person;
use Carbon\CarbonInterface;

final class DriversLicence extends DataTransferObject
{
    public string $cardNumber;

    public CarbonInterface $expiry;

    public string $number;

    public ?State $state;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'state' => State::from($parameters['state']),
        ]));
    }

    public static function fromModel(Person $person): self
    {
        return new self([
            'number' => $person->drivers_licence_number,
            'state' => State::fromNodifi($person->drivers_licence_state),
            'expiry' => $person->drivers_licence_expiry,
            'cardNumber' => $person->drivers_licence_card_number,
        ]);
    }

    public function toArray(): array
    {
        return array_merge(array_of_strings(parent::toArray(), except: [
            'expiry',
        ]), [
            'expiry' => $this->expiry->toDateString(),
        ]);
    }
}
