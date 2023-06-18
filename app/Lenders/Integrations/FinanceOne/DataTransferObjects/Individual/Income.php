<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual;

use App\Lenders\Integrations\FinanceOne\Enum\Frequency;
use App\Lenders\Integrations\FinanceOne\Enum\IncomeType;
use App\Models\Application\Income as NodifiIncome;
use App\Nodifi\Enum\Values\Frequency as NodifiFrequency;
use App\Nodifi\Money\Money;
use Spatie\DataTransferObject\DataTransferObject;

final class Income extends DataTransferObject
{
    public IncomeType $type;

    public Money $value;

    public Frequency $frequency;

    public ?string $comment;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'type' => IncomeType::from($parameters['type']),
            'value' => Money::make($parameters['value']),
            'frequency' => Frequency::from($parameters['frequency']),
        ]));
    }

    public static function fromIncome(NodifiIncome $income): self
    {
        return new self([
            'type' => IncomeType::fromNodifi($income->income_kind),
            'value' => $income->isCentreLink() ? $income->benefit_amount : $income->net_monthly_amount,
            'frequency' => Frequency::fromNodifi($income->income_period ?: NodifiFrequency::monthly()->value),
            'comment' => $income->isOtherIncome() ? IncomeType::fromNodifi($income->income_kind)->value : null,
        ]);
    }

    public function toArray(): array
    {
        return array_merge(array_of_strings(parent::toArray(), except: [
            'value',
        ]), [
            'value' => $this->value->toDecimal(),
        ]);
    }
}
