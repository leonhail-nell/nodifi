<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Serviceability;

use App\Lenders\Integrations\Pepper\DataTransferObjects\DataTransferObject;
use App\Lenders\Integrations\Pepper\Enum\Consumer\IncomeType;
use App\Lenders\Integrations\Pepper\Enum\Frequency;
use App\Lenders\Integrations\Pepper\Enum\Owner;
use App\Models\Application as Models;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\FinancialObjects\IncomeSplit;

final class Income extends DataTransferObject
{
    public string $incomeId;

    public IncomeType $type;

    public Owner $owner;

    public Frequency $frequency;

    public ?string $description;

    public Money $amount;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'incomeId' => (string) $parameters['incomeId'],
            'amount' => Money::make($parameters['amount']),
            'type' => IncomeType::from($parameters['type']),
        ]));
    }

    public static function fromModel(Models\Income $income): self
    {
        $type = IncomeType::fromNodifi($income->income_kind);

        $split = IncomeSplit::make($income);

        return new self([
            'incomeId' => $income->external_identifier,
            'type' => $type,
            'owner' => match (true) {
                $split->isSplit() && $income->people->contains->isNonPrimaryApplicant() => Owner::Joint,
                $income->people->contains->isNonPrimaryApplicant() => Owner::CoBorrower,
                default => Owner::Primary,
            },
            'frequency' => Frequency::monthly(),
            'amount' => $split->isSplit() && $income->people->contains->isNonBorrower()
                ? $split->primarySplitMonthlyAmount()
                : $income->total_monthly_amount,
            'description' => $type?->isOther()
                ? ($income->additional_notes ?: 'Other income.')
                : null,
        ]);
    }

    public function toArray(): array
    {
        return array_merge(array_of_strings(parent::toArray(), except: [
            'amount',
        ]), [
            'amount' => $this->amount->toFloat(),
        ]);
    }
}
