<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Residential;

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Address;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Residential\Address as BaseAddress;
use App\Lenders\Integrations\FinanceOne\Enum\ResidentialStatus;
use App\Models\Application\Occupancy;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Date;

final class Previous extends BaseAddress
{
    public CarbonInterface $endDate;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'endDate' => Date::parse($parameters['endDate']),
        ]));
    }

    public static function fromOccupancy(Occupancy $occupancy): self
    {
        return new self([
            'address' => Address::fromAddress($occupancy->address),
            'duration' => $occupancy->start_date->diffInMonths($occupancy->end_date),
            'status' => ResidentialStatus::fromNodifi($occupancy->residential_situation),
            'endDate' => $occupancy->end_date,
        ]);
    }

    public function toArray(): array
    {
        return array_merge(array_of_strings(parent::toArray(), except: [
            'endDate',
        ]), [
            'endDate' => $this->endDate->format('Y-m-d'),
        ]);
    }
}
