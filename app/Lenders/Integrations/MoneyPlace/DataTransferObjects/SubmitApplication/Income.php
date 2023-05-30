<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\MoneyPlace\DataTransferObjects\SubmitApplication;

use App\Http\Helpers\DataHelpers;
use App\Lenders\Integrations\MoneyPlace\Enum\Frequency;
use App\Lenders\Integrations\MoneyPlace\Enum\IncomeSource;
use App\Models\Application\Income as NodifiIncome;
use App\Nodifi\Money\Money;
use Spatie\DataTransferObject\DataTransferObject;

class Income extends DataTransferObject
{
    public Money $earn;

    public Frequency $earnFrequency;

    public IncomeSource $source;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'earnFrequency' => Frequency::from($parameters['earnFrequency']),
            'source' => IncomeSource::from($parameters['source']),
            'earn' => Money::make($parameters['earn']),
        ]));
    }

    public static function fromIncome(NodifiIncome $income): self
    {
        return new static([
            'source' => IncomeSource::fromNodifi($income->income_kind),
            'earn' => $income->net_monthly_amount,
            'earnFrequency' => $income->income_period,
        ]);
    }

    public function toArray(): array
    {
        return DataHelpers::arrayKeysToCase(
            array_merge(
                array_of_strings(parent::toArray(), except: [
                    'earn',
                ]),
                ['earn' => $this->earn->toInteger()]
            ), 'snake');
    }
}
