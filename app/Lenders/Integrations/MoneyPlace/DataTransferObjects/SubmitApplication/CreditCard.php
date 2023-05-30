<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\MoneyPlace\DataTransferObjects\SubmitApplication;

use App\Http\Helpers\DataHelpers;
use App\Lenders\Integrations\MoneyPlace\Enum\CreditCardIssuer;
use App\Models\Application\Liability;
use App\Nodifi\Money\Money;
use Spatie\DataTransferObject\DataTransferObject;

class CreditCard extends DataTransferObject
{
    public Money $balance;

    public bool $close;

    public CreditCardIssuer $issuer;

    public Money $limit;

    public Money $newLimit;

    public bool $payout;

    public bool $reduce;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'issuer' => CreditCardIssuer::from($parameters['issuer']),
            'limit' => Money::make($parameters['limit']),
            'balance' => Money::make($parameters['balance']),
            'newLimit' => Money::make($parameters['newLimit']),
        ]));
    }

    public static function fromLiability(Liability $liability): self
    {
        return new static([
            'issuer' => CreditCardIssuer::fromNodifi($liability->financial_institution),
            'limit' => $liability->credit_limit,
            'balance' => $liability->amount_owing,
            'payout' => filter_var($liability->to_be_paid_out, FILTER_VALIDATE_BOOLEAN),
            'close' => true,
            'reduce' => true,
            'newLimit' => 123456,
        ]);
    }

    public function toArray(): array
    {
        return DataHelpers::arrayKeysToCase(
            array_merge(
                array_of_strings(parent::toArray(), only: [
                    'issuer',
                ]),
                [
                    'balance' => $this->balance->toInteger(),
                    'limit' => $this->limit->toInteger(),
                    'newLimit' => $this->newLimit->toInteger(),
                ]
            ), 'snake');
    }
}
