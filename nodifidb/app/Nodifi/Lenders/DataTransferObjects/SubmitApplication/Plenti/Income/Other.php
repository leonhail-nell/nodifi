<?php

declare(strict_types=1);

namespace App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\Plenti\Income;

use App\Models\Application\Income;
use App\Nodifi\Enum\Kinds\Income as KindsIncome;
use App\Nodifi\Enum\Values\Lookups\Plenti\IncomeType;
use App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\PlentiSubmitApplicationRequest;
use App\Nodifi\Lenders\Enum\Plenti\Frequency;
use App\Nodifi\Money\Money;
use Illuminate\Support\Arr;

class Other extends PlentiSubmitApplicationRequest
{
    public Money $amount;

    public Frequency $frequency;

    public IncomeType $type;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'amount' => Money::make(Arr::get($parameters, 'amount')),
            'frequency' => Frequency::from(Arr::get($parameters, 'frequency')),
            'type' => IncomeType::from(Arr::get($parameters, 'type')),
        ]));
    }

    public static function fromModel(Income $income): self
    {
        return new static([
            'amount' => $income->net_monthly_amount,
            'frequency' => 'Monthly',
            'type' => IncomeType::fromNodifi(
                KindsIncome::from($income->kind_id)->label
            ),
        ]);
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'amount' => (string) $this->amount->toInteger(),
            'frequency' => (string) $this->frequency,
            'type' => (string) $this->type,
        ]);
    }
}
