<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Licence;

use App\Lenders\Integrations\FinanceOne\Enum\LicenceClass;
use App\Lenders\Integrations\FinanceOne\Enum\State;
use App\Models\Application\Person as NodifiPerson;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Date;
use Spatie\DataTransferObject\DataTransferObject;

final class MarineLicence extends DataTransferObject
{
    public string $number;

    public State $state;

    public CarbonInterface $expirationDate;

    public LicenceClass $licenceClass;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'state' => State::from($parameters['state']),
            'expirationDate' => Date::parse($parameters['expirationDate']),
            'licenceClass' => LicenceClass::from($parameters['licenceClass']),
        ]));
    }

    public static function fromPerson(NodifiPerson $person): self
    {
        return new self([
            'number' => $person->drivers_licence_number,
            'state' => State::fromNodifi($person->drivers_licence_state),
            'expirationDate' => $person->drivers_licence_expiry,
            'licenceClass' => $person->lender->financeOne?->driversLicenceClass,
        ]);
    }

    public function toArray(): array
    {
        return array_merge(array_of_strings(parent::toArray(), except: [
            'expirationDate',
        ]), [
            'expirationDate' => $this->expirationDate->format('d/m/Y'),
        ]);
    }
}
