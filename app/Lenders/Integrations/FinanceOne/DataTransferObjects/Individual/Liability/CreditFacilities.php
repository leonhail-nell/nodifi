<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Liability;

use App\Lenders\Integrations\FinanceOne\Enum\CreditFacility;
use App\Models\Application\Liability as NodifiLiability;
use App\Nodifi\Money\Money;
use Spatie\DataTransferObject\DataTransferObject;

final class CreditFacilities extends DataTransferObject
{
    public CreditFacility $type;

    public Money $balance;

    public string $owedTo;

    public Money $creditLimit;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'type' => CreditFacility::from($parameters['type']),
            'balance' => Money::make($parameters['balance']),
            'creditLimit' => Money::make($parameters['creditLimit']),
        ]));
    }

    public static function fromLiability(NodifiLiability $liability): self
    {
        return new self([
            'type' => CreditFacility::fromNodifi($liability->liability_kind),
            'balance' => $liability->amount_owing,
            'owedTo' => $liability->financial_institution,
            'creditLimit' => $liability->credit_limit,
        ]);
    }

    public function toArray(): array
    {
        return array_merge(array_of_strings(parent::toArray(), except: [
            'balance',
            'creditLimit',
        ]), [
            'balance' => $this->balance->toDecimal(),
            'creditLimit' => $this->creditLimit->toDecimal(),
        ]);
    }
}
