<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\AdditionalApplicants;

use App\Lenders\Integrations\Pepper\DataTransferObjects\DataTransferObject;
use App\Lenders\Integrations\Pepper\Enum\Frequency;
use App\Lenders\Integrations\Pepper\Enum\LiabilityType;
use App\Lenders\Integrations\Pepper\Enum\Owner;
use App\Models\Application\Expense as NodifiExpense;
use App\Models\Application\Liability as NodifiLiability;
use App\Nodifi\Enum\Values\Frequency as NodifiFrequency;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\NormalisePaymentFrequency;
use Illuminate\Support\Str;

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
        return new self([
            'description' => $liability->liability_description,
            'expenseAmount' => $liability->expenses->bcsum(
                fn (NodifiExpense $expense) => NormalisePaymentFrequency::make(
                    NodifiFrequency::tryFrom($expense->payment_frequency),
                    $expense->payment_amount ?: 0,
                )->toMonthly()
            ),
            'expenseFrequency' => Frequency::fromNodifi($liability->expenses->first()?->payment_frequency),
            'financier' => $liability->financial_institution,
            'liabilityId' => Str::ulid()->toBase58(),
            'limit' => $liability->credit_limit,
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
