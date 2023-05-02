<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Applicant\AdditionalIndividualApplicant;

use App\Lenders\Integrations\Pepper\Enum\ResidentialStatus;
use App\Models\Application\Occupancy;
use Spatie\DataTransferObject\DataTransferObject;

class CurrentAddress extends DataTransferObject
{
    public bool $mailingAsResidential;

    public ?ResidentialStatus $residentialStatus;

    public ?int $timeAtAddressInMonths;

    public function __construct(array $parameters = [])
    {
        parent::__construct([
            'mailingAsResidential' => boolval($parameters['mailingAsResidential'] ?? null),
            'residentialStatus' => ResidentialStatus::tryFrom($parameters['residentialStatus'] ?? null),
            'timeAtAddressInMonths' => (int) ($parameters['timeAtAddressInMonths'] ?? 0),
        ]);
    }

    public static function fromModel(Occupancy $occupancy): self
    {
        return new static([
            'mailingAsResidential' => $occupancy->lender_pepper_is_mailing_residential,
            'residentialStatus' => ResidentialStatus::fromNodifi($occupancy->residential_situation),
            'timeAtAddressInMonths' => $occupancy->start_date->diffInMonths($occupancy->end_date),
        ]);
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'residentialStatus' => (string) $this->residentialStatus,
        ]);
    }
}
