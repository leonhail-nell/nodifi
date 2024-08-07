<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\DataTransferObjects;

use App\Models\Application\Income as ApplicationIncome;
use App\Nodifi\Enum\Values\Lookups\Wisr\Frequency;
use App\Nodifi\Money\Money;
use Spatie\DataTransferObject\DataTransferObject;

final class Income extends DataTransferObject
{
    public Money $incomeAmount;

    public Money $netAmount;

    public string $incomeDescription;

    public Frequency $incomeFrequency;

    public bool $isPartnerIncome;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'incomeAmount' => Money::make($parameters['incomeAmount']),
            'incomeFrequency' => Frequency::from($parameters['incomeFrequency']),
            'netAmount' => Money::make($parameters['netAmount']),
        ]));
    }

    public static function fromModel(ApplicationIncome $income): self
    {
        /** @var \App\Models\Application\Person */
        $person = $income->people->first();

        return new self([
            'incomeAmount' => $income->isCentrelink()
                ? $income->benefit_amount
                : $income->net_monthly_amount,
            'incomeDescription' => $income->income_kind->label,
            'incomeFrequency' => Frequency::monthly(),
            'isPartnerIncome' => $person->isNonBorrower(),
            'netAmount' => $income->net_monthly_amount,
        ]);
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'incomeAmount' => (float) $this->incomeAmount->toDecimal(),
            'incomeFrequency' => (string) $this->incomeFrequency,
            'netAmount' => (float) $this->netAmount->toDecimal(),
        ]);
    }
}
