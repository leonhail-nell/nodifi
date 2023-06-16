<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Money3\DataTransferObjects\Applicant\Address;

use App\Lenders\Integrations\Money3\DataTransferObjects\DataTransferObject;
use App\Lenders\Integrations\Money3\Enum\ResidentialStatus;
use App\Models\Application\Occupancy;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Date;

final class AddressProperty extends DataTransferObject
{
    public ?CarbonInterface $addressStartDate;

    public ?string $note;

    public ?int $periodMonth;

    public ?int $periodYear;

    public ResidentialStatus $residentialStatus;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'addressStartDate' => Date::parse($parameters['addressStartDate']),
            'residentialStatus' => ResidentialStatus::from($parameters['residentialStatus']),
        ]));
    }

    public static function fromModel(Occupancy $occupancy): self
    {
        return new self([
            'residentialStatus' => ResidentialStatus::fromNodifi($occupancy->residential_situation),
            'addressStartDate' => $occupancy->start_date,
            'periodYear' => $occupancy->years,
            'periodMonth' => $occupancy->months,
        ]);
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'addressStartDate' => $this->addressStartDate->format('Y-m-d'),
            'residentialStatus' => (string) $this->residentialStatus,
        ]);
    }
}
