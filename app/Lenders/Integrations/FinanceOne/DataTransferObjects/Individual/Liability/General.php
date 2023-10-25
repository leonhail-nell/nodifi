<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Liability;

use App\Lenders\Integrations\FinanceOne\Enum\StandardLiability;
use App\Models\Application\Expense as NodifiExpense;
use App\Models\Application\Liability as NodifiLiability;
use App\Nodifi\Enum\Values\Frequency as NodifiFrequency;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\NormalisePaymentFrequency;
use Spatie\DataTransferObject\DataTransferObject;

final class General extends DataTransferObject
{
    public StandardLiability $type;

    public Money $balance;

    public string $owedTo;

    public Money $monthlyPayment;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'type' => StandardLiability::from($parameters['type']),
            'balance' => Money::make($parameters['balance']),
            'monthlyPayment' => Money::make($parameters['monthlyPayment']),
        ]));
    }

    public static function fromLiability(NodifiLiability $liability): self
    {
        return new self([
            'type' => StandardLiability::fromNodifi($liability->liability_kind),
            'balance' => $liability->amount_owing,
            'owedTo' => $liability->financial_institution ?: 'N/A',
            'monthlyPayment' => $liability->expenses->bcsum(
                fn (NodifiExpense $expense) => NormalisePaymentFrequency::make(
                    NodifiFrequency::tryFrom($expense->payment_frequency),
                    $expense->payment_amount ?: 0,
                )->toMonthly()
            ),
        ]);
    }

    public function toArray(): array
    {
        return array_merge(array_of_strings(parent::toArray(), except: [
            'balance',
            'monthlyPayment',
        ]), [
            'balance' => $this->balance->toDecimal(),
            'monthlyPayment' => $this->monthlyPayment->toDecimal(),
        ]);
    }
}
