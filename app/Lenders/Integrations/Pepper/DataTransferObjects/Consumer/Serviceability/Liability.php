<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Serviceability;

use App\Lenders\Integrations\Pepper\DataTransferObjects\DataTransferObject;
use App\Lenders\Integrations\Pepper\Enum\Frequency;
use App\Lenders\Integrations\Pepper\Enum\LiabilityType;
use App\Lenders\Integrations\Pepper\Enum\Owner;
use App\Models\Application\Liability as NodifiLiability;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\FinancialObjects\FinancialObject;

final class Liability extends DataTransferObject
{
    public string $description;

    public ?Money $expenseAmount;

    public Frequency $expenseFrequency;

    public ?string $financier;

    public string $liabilityId;

    public Money $limit;

    public Money $outstandingAmount;

    public LiabilityType $type;

    public ?Owner $owner;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'description' => (string) $parameters['description'],
            'expenseAmount' => Money::make($parameters['expenseAmount']),
            'expenseFrequency' => Frequency::from($parameters['expenseFrequency']),
            'liabilityId' => (string) $parameters['liabilityId'],
            'limit' => Money::make($parameters['limit']),
            'outstandingAmount' => Money::make($parameters['outstandingAmount']),
            'type' => LiabilityType::from($parameters['type']),
        ]));
    }

    public static function fromLiability(NodifiLiability $liability): self
    {
        $fo = FinancialObject::from($liability);

        return new self([
            'liabilityId' => $liability->external_identifier,
            'description' => $liability->description,
            'expenseAmount' => $fo
                ->expenses
                ->map->monthly_amount
                ->map->toFloat()
                ->sum(),
            'expenseFrequency' => Frequency::monthly(),
            'financier' => $liability->financial_institution_name,
            'limit' => $liability->amount_borrowed,
            'outstandingAmount' => $liability->amount_owing,
            'type' => LiabilityType::fromNodifi($liability->liability_kind),
            'owner' => Owner::fromModel($liability),
        ]);
    }

    public function toArray(): array
    {
        return array_merge(array_of_strings(parent::toArray(), except: [
            'expenseAmount',
            'limit',
            'outstandingAmount',
        ]), [
            'expenseAmount' => $this->expenseAmount->toFloat(),
            'limit' => $this->limit->toFloat(),
            'outstandingAmount' => $this->outstandingAmount->toFloat(),
        ]);
    }
}
