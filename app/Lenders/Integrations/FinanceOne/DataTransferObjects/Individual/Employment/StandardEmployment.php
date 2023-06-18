<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Employment;

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Address;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Employment\StandardEmployment\PointOfContact;
use App\Lenders\Integrations\FinanceOne\Enum\Basis;
use App\Models\Application\Income;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Date;
use Spatie\DataTransferObject\DataTransferObject;

abstract class StandardEmployment extends DataTransferObject
{
    public int $duration;

    public Basis $basis;

    public string $occupation;

    public string $employerName;

    public ?PointOfContact $contact;

    public Address $address;

    public ?CarbonInterface $endDate;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'basis' => Basis::from($parameters['basis']),
            'endDate' => $parameters['endDate'] ? Date::parse($parameters['endDate']) : null,
        ]));
    }

    abstract public static function fromIncome(Income $income): self;

    public function toArray(): array
    {
        return array_merge(array_of_strings(parent::toArray(), except: [
            'duration',
            'endDate',
            'contact',
        ]), [
            'endDate' => $this->endDate?->format('Y-m-d'),
        ]);
    }
}
