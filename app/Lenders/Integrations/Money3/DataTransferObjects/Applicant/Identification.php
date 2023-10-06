<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Money3\DataTransferObjects\Applicant;

use App\Lenders\Integrations\Money3\DataTransferObjects\DataTransferObject;
use App\Lenders\Integrations\Money3\Enum\IdentificationType;
use App\Lenders\Integrations\Money3\Enum\State;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\Country;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Date;

final class Identification extends DataTransferObject
{
    public ?Country $countryOfIssue;

    public ?CarbonInterface $dateOfIssue;

    public ?CarbonInterface $expiryDate;

    public string $identificationNumber;

    public IdentificationType $identificationType;

    public ?bool $isVerified;

    public ?string $note;

    public ?State $stateOfIssue;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'countryOfIssue' => Country::tryFrom($parameters['countryOfIssue'] ?? null),
            'dateOfIssue' => Date::parse($parameters['dateOfIssue'] ?? null),
            'expiryDate' => Date::parse($parameters['expiryDate']),
            'identificationType' => IdentificationType::from($parameters['identificationType']),
            'stateOfIssue' => State::tryFrom($parameters['stateOfIssue'] ?? null),
        ]));
    }

    public static function fromDriversLicense(Person $person): self
    {
        return new self([
            'identificationType' => IdentificationType::driversLicence(),
            'identificationNumber' => $person->drivers_licence_number,
            'stateOfIssue' => $person->drivers_licence_state,
            'expiryDate' => $person->drivers_licence_expiry,
        ]);
    }

    public static function fromPassport(Person $person): self
    {
        return new self([
            'identificationType' => IdentificationType::passport(),
            'identificationNumber' => $person->passport_number,
            'countryOfIssue' => $person->passport_country_of_issue,
            'expiryDate' => $person->passport_expiry,
        ]);
    }

    public static function fromMedicareCard(Person $person): self
    {
        return new self([
            'identificationType' => IdentificationType::medicareCard(),
            'identificationNumber' => $person->medicare_number,
            'expiryDate' => $person->medicare_expiry,
        ]);
    }

    public function toArray(): array
    {
        return array_merge(array_of_strings(parent::toArray(), except: [
            'dateOfIssue',
            'expiryDate',
            'isVerified',
        ]), [
            'dateOfIssue' => $this->dateOfIssue->format('Y-m-d'),
            'expiryDate' => $this->expiryDate->format('Y-m-d'),
        ]);
    }
}
