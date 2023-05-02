<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Serviceability;

use App\Lenders\Integrations\Pepper\DataTransferObjects\DataTransferObject;
use App\Lenders\Integrations\Pepper\Enum\Consumer\IncomeType;
use App\Lenders\Integrations\Pepper\Enum\Owner;
use App\Models\Application\Income as NodifiEnum;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Money\Money;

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

    public static function fromModel(NodifiEnum $income): self
    {
        $type = IncomeType::fromNodifi($income->income_kind);

        return new self([
            'incomeId' => $income->id,
            'type' => $type,
            'owner' => $income->people->first->isPrimaryApplicant()
                ? Owner::primary()
                : Owner::coBorrower(),
            'frequency' => Frequency::monthly(),
            'amount' => $income->net_monthly_amount,
            'description' => $type?->isOther()
                ? sprintf('%s %s', $income->additional_notes, $income->income_additional_comments)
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
